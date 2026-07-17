<?php

namespace App\Services;

use App\Models\Ahli;
use App\Models\AhliImport;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use SimpleXMLElement;
use ZipArchive;

class AhliImportService
{
    /**
     * @return array<int, string>
     */
    private const REQUIRED_COLUMNS = ['nama', 'no_matrik', 'semester'];

    public function import(UploadedFile $file): AhliImportResult
    {
        $filename = $file->getClientOriginalName();

        try {
            $rows = $this->rowsFromFile($file);
        } catch (RuntimeException $exception) {
            return $this->storeResult($filename, 0, [[
                'row' => null,
                'no_matrik' => null,
                'message' => $exception->getMessage(),
            ]]);
        }

        return DB::transaction(function () use ($filename, $rows): AhliImportResult {
            $imported = 0;
            $errors = [];
            $seenNoMatrik = [];

            foreach ($rows as $index => $row) {
                $line = $index + 2;
                $nama = trim((string) ($row['nama'] ?? ''));
                $noMatrik = trim((string) ($row['no_matrik'] ?? ''));
                $semester = $this->normalizeSemester((string) ($row['semester'] ?? ''));

                $message = $this->validateRow($nama, $noMatrik, $semester, $seenNoMatrik);

                if ($message !== null) {
                    $errors[] = [
                        'row' => $line,
                        'no_matrik' => $noMatrik ?: null,
                        'message' => $message,
                    ];

                    continue;
                }

                $seenNoMatrik[$noMatrik] = true;

                Ahli::query()->create([
                    'nama' => $nama,
                    'no_matrik' => $noMatrik,
                    'semester' => $semester,
                    'tarikh_daftar' => now()->toDateString(),
                    'status_aktif' => true,
                ]);

                $imported++;
            }

            return $this->storeResult($filename, $imported, $errors);
        });
    }

    private function validateRow(string $nama, string $noMatrik, string $semester, array $seenNoMatrik): ?string
    {
        if ($nama === '') {
            return 'Nama cannot be empty.';
        }

        if ($noMatrik === '') {
            return 'No Matrik cannot be empty.';
        }

        if ($semester === '' || ! preg_match('/^Sem [1-9][0-9]*$/', $semester)) {
            return 'Semester must use valid format, e.g. Sem 1 or Sem 2.';
        }

        if (isset($seenNoMatrik[$noMatrik])) {
            return 'Duplicate No Matrik in import file; skipped.';
        }

        if (Ahli::query()->where('no_matrik', $noMatrik)->exists()) {
            return 'Duplicate No Matrik already exists; skipped.';
        }

        return null;
    }

    private function normalizeSemester(string $semester): string
    {
        $semester = trim(preg_replace('/\s+/', ' ', $semester) ?? '');

        if (preg_match('/^sem\s+([1-9][0-9]*)$/i', $semester, $matches)) {
            return 'Sem '.$matches[1];
        }

        return $semester;
    }

    /**
     * @return array<int, array<string, string>>
     */
    private function rowsFromFile(UploadedFile $file): array
    {
        $extension = strtolower($file->getClientOriginalExtension());

        return match ($extension) {
            'csv', 'txt' => $this->rowsFromCsv($file->getRealPath()),
            'xlsx' => $this->rowsFromXlsx($file->getRealPath()),
            default => throw new RuntimeException('File format must be CSV or Excel (.xlsx).'),
        };
    }

    /**
     * @return array<int, array<string, string>>
     */
    private function rowsFromCsv(string $path): array
    {
        $handle = fopen($path, 'rb');

        if ($handle === false) {
            throw new RuntimeException('Unable to read uploaded file.');
        }

        $headers = null;
        $rows = [];

        while (($values = fgetcsv($handle)) !== false) {
            if ($headers === null) {
                $headers = $this->normalizeHeaders($values);
                $this->assertRequiredHeaders($headers);

                continue;
            }

            if ($this->isEmptyRow($values)) {
                continue;
            }

            $rows[] = $this->combineRow($headers, $values);
        }

        fclose($handle);

        if ($headers === null) {
            throw new RuntimeException('Uploaded file is empty.');
        }

        return $rows;
    }

    /**
     * @return array<int, array<string, string>>
     */
    private function rowsFromXlsx(string $path): array
    {
        if (! class_exists(ZipArchive::class)) {
            throw new RuntimeException('Excel import requires the PHP zip extension.');
        }

        $zip = new ZipArchive;

        if ($zip->open($path) !== true) {
            throw new RuntimeException('Unable to read Excel file.');
        }

        $sharedStrings = $this->readSharedStrings($zip);
        $sheet = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();

        if ($sheet === false) {
            throw new RuntimeException('Excel file must contain a first worksheet.');
        }

        $values = $this->readWorksheetValues($sheet, $sharedStrings);

        if ($values === []) {
            throw new RuntimeException('Uploaded file is empty.');
        }

        $headers = $this->normalizeHeaders(array_shift($values));
        $this->assertRequiredHeaders($headers);

        $rows = [];

        foreach ($values as $row) {
            if ($this->isEmptyRow($row)) {
                continue;
            }

            $rows[] = $this->combineRow($headers, $row);
        }

        return $rows;
    }

    /**
     * @return array<int, string>
     */
    private function readSharedStrings(ZipArchive $zip): array
    {
        $xml = $zip->getFromName('xl/sharedStrings.xml');

        if ($xml === false) {
            return [];
        }

        $strings = [];
        $document = simplexml_load_string($xml);

        if (! $document instanceof SimpleXMLElement) {
            return [];
        }

        foreach ($document->si as $string) {
            $strings[] = trim((string) $string->t);
        }

        return $strings;
    }

    /**
     * @param  array<int, string>  $sharedStrings
     * @return array<int, array<int, string>>
     */
    private function readWorksheetValues(string $xml, array $sharedStrings): array
    {
        $document = simplexml_load_string($xml);

        if (! $document instanceof SimpleXMLElement) {
            throw new RuntimeException('Unable to parse Excel worksheet.');
        }

        $rows = [];

        foreach ($document->sheetData->row as $row) {
            $values = [];

            foreach ($row->c as $cell) {
                $reference = (string) $cell['r'];
                $columnIndex = $this->columnIndex($reference);
                $type = (string) $cell['t'];
                $value = (string) $cell->v;

                if ($type === 's') {
                    $value = $sharedStrings[(int) $value] ?? '';
                } elseif ($type === 'inlineStr') {
                    $value = (string) $cell->is->t;
                }

                $values[$columnIndex] = trim($value);
            }

            if ($values !== []) {
                ksort($values);
                $rows[] = $this->fillMissingColumns($values);
            }
        }

        return $rows;
    }

    private function columnIndex(string $reference): int
    {
        preg_match('/^[A-Z]+/i', $reference, $matches);
        $letters = strtoupper($matches[0] ?? 'A');
        $index = 0;

        foreach (str_split($letters) as $letter) {
            $index = ($index * 26) + (ord($letter) - 64);
        }

        return $index - 1;
    }

    /**
     * @param  array<int, string>  $values
     * @return array<int, string>
     */
    private function fillMissingColumns(array $values): array
    {
        $filled = [];
        $lastIndex = max(array_keys($values));

        for ($index = 0; $index <= $lastIndex; $index++) {
            $filled[] = $values[$index] ?? '';
        }

        return $filled;
    }

    /**
     * @param  array<int, string>  $headers
     * @return array<int, string>
     */
    private function normalizeHeaders(array $headers): array
    {
        return array_map(function (string $header): string {
            $header = strtolower(trim($header, " \t\n\r\0\x0B\xEF\xBB\xBF"));
            $header = preg_replace('/[^a-z0-9]+/', '_', $header) ?? $header;

            return trim($header, '_');
        }, $headers);
    }

    /**
     * @param  array<int, string>  $headers
     */
    private function assertRequiredHeaders(array $headers): void
    {
        $missing = array_diff(self::REQUIRED_COLUMNS, $headers);

        if ($missing !== []) {
            throw new RuntimeException('Missing required columns: '.implode(', ', $missing).'.');
        }
    }

    /**
     * @param  array<int, string>  $headers
     * @param  array<int, string>  $values
     * @return array<string, string>
     */
    private function combineRow(array $headers, array $values): array
    {
        $row = [];

        foreach ($headers as $index => $header) {
            $row[$header] = trim((string) ($values[$index] ?? ''));
        }

        return $row;
    }

    /**
     * @param  array<int, string>  $values
     */
    private function isEmptyRow(array $values): bool
    {
        return collect($values)->every(fn ($value): bool => trim((string) $value) === '');
    }

    /**
     * @param  array<int, array{row: int|null, no_matrik: string|null, message: string}>  $errors
     */
    private function storeResult(string $filename, int $imported, array $errors): AhliImportResult
    {
        $log = AhliImport::query()->create([
            'filename' => $filename,
            'imported_count' => $imported,
            'failed_count' => count($errors),
            'errors' => $errors,
        ]);

        return new AhliImportResult($imported, count($errors), $log);
    }
}
