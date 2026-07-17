<?php

namespace App\Http\Controllers;

use App\Models\AdminUser;
use App\Models\Ahli;
use App\Models\AhliImport;
use App\Models\Pekerja;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', 'in:ahli,staff,admin'],
            'identifier' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $user = match ($validated['role']) {
            'ahli' => Ahli::query()
                ->where('no_matrik', $validated['identifier'])
                ->where('status_aktif', true)
                ->first(),
            'staff' => Pekerja::query()
                ->where('nric', $validated['identifier'])
                ->where('status_aktif', true)
                ->first(),
            'admin' => AdminUser::query()
                ->where('nric', $validated['identifier'])
                ->where('status_aktif', true)
                ->first(),
        };

        if (! $user || ! Hash::check($validated['password'], (string) $user->password_hash)) {
            return back()
                ->withErrors(['identifier' => 'Login tidak sah. Sila semak maklumat anda.'])
                ->withInput($request->except('password'));
        }

        $request->session()->regenerate();
        $request->session()->put('auth_role', $validated['role']);
        $request->session()->put('auth_id', $user->getKey());

        return redirect()->route('auth.dashboard');
    }

    public function dashboard(Request $request): View|RedirectResponse
    {
        $role = $request->session()->get('auth_role');
        $id = $request->session()->get('auth_id');

        if (! $role || ! $id) {
            return redirect()->route('login');
        }

        $user = match ($role) {
            'ahli' => Ahli::query()->with('saham')->find($id),
            'staff' => Pekerja::query()->find($id),
            'admin' => AdminUser::query()->find($id),
            default => null,
        };

        if (! $user) {
            $request->session()->flush();

            return redirect()->route('login');
        }

        if ($role === 'admin') {
            $stats = $this->adminStats();
            $chartData = $this->adminChartData();

            return view('dashboard.admin', compact('role', 'user', 'stats', 'chartData'));
        }

        if ($role === 'staff') {
            return view('dashboard.staff', compact('role', 'user'));
        }

        return view('dashboard.student', compact('role', 'user'));
    }

    public function dashboardChartData(Request $request): JsonResponse
    {
        if ($request->session()->get('auth_role') !== 'admin') {
            abort(403);
        }

        return response()->json([
            'stats' => $this->adminStats(),
            'chart' => $this->adminChartData(),
            'generated_at' => now()->toDateTimeString(),
        ]);
    }

    public function studentProfile(Request $request): View|RedirectResponse
    {
        if ($request->session()->get('auth_role') !== 'ahli') {
            return redirect()->route('login');
        }

        $role = 'ahli';
        $user = Ahli::query()
            ->with('saham')
            ->find($request->session()->get('auth_id'));

        if (! $user) {
            return redirect()->route('login');
        }

        return view('student.profile', compact('role', 'user'));
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->flush();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function adminStats(): array
    {
        return [
            'students' => Ahli::query()->count(),
            'staff' => Pekerja::query()->count(),
            'failed_imports' => (int) (AhliImport::query()->latest()->value('failed_count') ?? 0),
        ];
    }

    private function adminChartData(): array
    {
        $salesDateColumn = $this->tableColumn('jualan', ['tarikh', 'tarikh_jualan', 'created_at']);
        $ordersDateColumn = $this->tableColumn('tempahan', ['created_at', 'tarikh_tempahan']);
        $endDate = $this->latestChartDate($salesDateColumn, $ordersDateColumn);
        $dates = collect(range(6, 0))
            ->map(fn (int $daysAgo) => $endDate->subDays($daysAgo));

        $sales = $salesDateColumn
            ? DB::table('jualan')
                ->selectRaw("DATE({$salesDateColumn}) as chart_date, COALESCE(SUM(jumlah), 0) as total")
                ->whereDate($salesDateColumn, '>=', $dates->first()->toDateString())
                ->groupBy('chart_date')
                ->pluck('total', 'chart_date')
            : collect();

        $orders = $ordersDateColumn
            ? DB::table('tempahan')
                ->selectRaw("DATE({$ordersDateColumn}) as chart_date, COUNT(*) as total")
                ->whereDate($ordersDateColumn, '>=', $dates->first()->toDateString())
                ->groupBy('chart_date')
                ->pluck('total', 'chart_date')
            : collect();

        $imports = Schema::hasTable('ahli_imports')
            ? DB::table('ahli_imports')
                ->selectRaw('DATE(created_at) as chart_date, COALESCE(SUM(imported_count), 0) as total')
                ->whereDate('created_at', '>=', $dates->first()->toDateString())
                ->groupBy('chart_date')
                ->pluck('total', 'chart_date')
            : collect();

        return [
            'labels' => $dates->map(fn (CarbonImmutable $date) => $date->format('d M'))->values(),
            'sales' => $dates->map(fn (CarbonImmutable $date) => round((float) ($sales[$date->toDateString()] ?? 0), 2))->values(),
            'orders' => $dates->map(fn (CarbonImmutable $date) => (int) ($orders[$date->toDateString()] ?? 0))->values(),
            'imports' => $dates->map(fn (CarbonImmutable $date) => (int) ($imports[$date->toDateString()] ?? 0))->values(),
            'range' => [
                'from' => $dates->first()->toDateString(),
                'to' => $dates->last()->toDateString(),
            ],
        ];
    }

    private function latestChartDate(?string $salesDateColumn, ?string $ordersDateColumn): CarbonImmutable
    {
        $latestDates = collect();

        if ($salesDateColumn) {
            $latestDates->push(DB::table('jualan')->max(DB::raw("DATE({$salesDateColumn})")));
        }

        if ($ordersDateColumn) {
            $latestDates->push(DB::table('tempahan')->max(DB::raw("DATE({$ordersDateColumn})")));
        }

        if (Schema::hasTable('ahli_imports')) {
            $latestDates->push(DB::table('ahli_imports')->max(DB::raw('DATE(created_at)')));
        }

        $latest = $latestDates
            ->filter()
            ->map(fn (string $date) => CarbonImmutable::parse($date))
            ->sortDesc()
            ->first();

        return $latest ?? CarbonImmutable::today();
    }

    private function tableColumn(string $table, array $columns): ?string
    {
        if (! Schema::hasTable($table)) {
            return null;
        }

        foreach ($columns as $column) {
            if (Schema::hasColumn($table, $column)) {
                return $column;
            }
        }

        return null;
    }
}
