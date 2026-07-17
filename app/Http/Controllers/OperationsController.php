<?php

namespace App\Http\Controllers;

use App\Models\AdminUser;
use App\Models\Ahli;
use App\Models\Jualan;
use App\Models\Pekerja;
use App\Models\Pembayaran;
use App\Models\Saham;
use App\Models\Stok;
use App\Models\Tempahan;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class OperationsController extends Controller
{
    public function studentOrders(Request $request): View|RedirectResponse
    {
        if ($request->session()->get('auth_role') !== 'ahli') {
            return redirect()->route('login');
        }

        $user = Ahli::query()->find($request->session()->get('auth_id'));

        if (! $user) {
            return redirect()->route('login');
        }

        return view('student.tempahan.index', [
            'role' => 'ahli',
            'user' => $user,
            'items' => $this->stockQuery()->where($this->stockQuantityColumn(), '>', 0)->orderBy('nama_item')->get(),
            'orders' => $this->ordersQuery()->where('no_matrik', $user->no_matrik)->paginate(15),
        ]);
    }

    public function storeStudentOrder(Request $request): RedirectResponse
    {
        if ($request->session()->get('auth_role') !== 'ahli') {
            return redirect()->route('login');
        }

        $user = Ahli::query()->findOrFail($request->session()->get('auth_id'));
        $validated = $request->validate([
            'item_id' => ['required', 'integer'],
            'quantity' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        $stockKey = $this->stockKeyColumn();
        $stockQty = $this->stockQuantityColumn();
        $item = DB::table('stok')->where($stockKey, $validated['item_id'])->first();

        abort_if(! $item, 404);

        if ($item->{$stockQty} < $validated['quantity']) {
            return back()->withErrors(['quantity' => 'Kuantiti melebihi stok semasa.'])->withInput();
        }

        DB::transaction(function () use ($user, $item, $validated, $stockKey): void {
            if ($this->hasColumn('tempahan', 'no_matrik')) {
                DB::table('tempahan')->insert([
                    'no_matrik' => $user->no_matrik,
                    'item_id' => $item->{$stockKey},
                    'item' => $item->nama_item,
                    'quantity' => $validated['quantity'],
                    'status' => 'baru',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                return;
            }

            $tempahanId = DB::table('tempahan')->insertGetId([
                'id_ahli' => $user->id_ahli,
                'tarikh_tempahan' => now()->toDateString(),
                'status' => 'Pending',
                'jumlah_total' => ((float) ($item->harga_jual ?? $item->harga ?? 0)) * (int) $validated['quantity'],
            ]);

            if (Schema::hasTable('item_tempahan')) {
                DB::table('item_tempahan')->insert([
                    'id_tempahan' => $tempahanId,
                    'id_item' => $item->{$stockKey},
                    'kuantiti' => $validated['quantity'],
                    'harga_seunit' => $item->harga_jual ?? $item->harga ?? 0,
                    'subtotal' => ((float) ($item->harga_jual ?? $item->harga ?? 0)) * (int) $validated['quantity'],
                ]);
            }
        });

        return redirect()->route('student.tempahan.index')->with('status', 'Tempahan berjaya dihantar.');
    }

    public function tempahan(Request $request): View|RedirectResponse
    {
        $auth = $this->requireRole($request, ['admin', 'staff']);

        if ($auth instanceof RedirectResponse) {
            return $auth;
        }

        return view('staff.tempahan.index', [
            ...$auth,
            'orders' => $this->ordersQuery()->paginate(20),
            'statuses' => ['baru', 'diproses', 'siap', 'diambil', 'batal'],
        ]);
    }

    public function updateTempahan(Request $request, int $id): RedirectResponse
    {
        $auth = $this->requireRole($request, ['admin', 'staff']);

        if ($auth instanceof RedirectResponse) {
            return $auth;
        }

        $validated = $request->validate([
            'status' => ['required', 'in:baru,diproses,siap,diambil,batal'],
        ]);

        DB::table('tempahan')->where($this->orderKeyColumn(), $id)->update($validated);

        return redirect()->route('staff.tempahan.index')->with('status', 'Status tempahan berjaya dikemaskini.');
    }

    public function destroyTempahan(Request $request, int $id): RedirectResponse
    {
        $auth = $this->requireRole($request, ['admin', 'staff']);

        if ($auth instanceof RedirectResponse) {
            return $auth;
        }

        try {
            DB::table('tempahan')->where($this->orderKeyColumn(), $id)->delete();
        } catch (QueryException) {
            return back()->withErrors(['delete' => 'Tempahan tidak boleh dipadam kerana masih mempunyai data berkaitan.']);
        }

        return redirect()->route('staff.tempahan.index')->with('status', 'Tempahan berjaya dipadam.');
    }

    public function stok(Request $request): View|RedirectResponse
    {
        $auth = $this->requireRole($request, ['admin', 'staff']);

        if ($auth instanceof RedirectResponse) {
            return $auth;
        }

        return view('staff.stok.index', [
            ...$auth,
            'items' => $this->stockQuery()->orderBy('nama_item')->paginate(20),
        ]);
    }

    public function storeStok(Request $request): RedirectResponse
    {
        $auth = $this->requireRole($request, ['admin', 'staff']);

        if ($auth instanceof RedirectResponse) {
            return $auth;
        }

        $validated = $request->validate([
            'nama_item' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'integer', 'min:0'],
            'harga' => ['required', 'numeric', 'min:0'],
        ]);

        DB::table('stok')->insert([
            'nama_item' => $validated['nama_item'],
            $this->stockQuantityColumn() => $validated['quantity'],
            $this->stockPriceColumn() => $validated['harga'],
            ...($this->hasColumn('stok', 'tarikh_kemaskini') ? ['tarikh_kemaskini' => now()->toDateString()] : []),
            ...($this->hasColumn('stok', 'created_at') ? ['created_at' => now(), 'updated_at' => now()] : []),
        ]);

        return redirect()->route('staff.stok.index')->with('status', 'Item stok berjaya ditambah.');
    }

    public function updateStok(Request $request, int $id): RedirectResponse
    {
        $auth = $this->requireRole($request, ['admin', 'staff']);

        if ($auth instanceof RedirectResponse) {
            return $auth;
        }

        $validated = $request->validate([
            'nama_item' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'integer', 'min:0'],
            'harga' => ['required', 'numeric', 'min:0'],
        ]);

        DB::table('stok')->where($this->stockKeyColumn(), $id)->update([
            'nama_item' => $validated['nama_item'],
            $this->stockQuantityColumn() => $validated['quantity'],
            $this->stockPriceColumn() => $validated['harga'],
            ...($this->hasColumn('stok', 'tarikh_kemaskini') ? ['tarikh_kemaskini' => now()->toDateString()] : []),
            ...($this->hasColumn('stok', 'updated_at') ? ['updated_at' => now()] : []),
        ]);

        return redirect()->route('staff.stok.index')->with('status', 'Item stok berjaya dikemaskini.');
    }

    public function destroyStok(Request $request, int $id): RedirectResponse
    {
        $auth = $this->requireRole($request, ['admin', 'staff']);

        if ($auth instanceof RedirectResponse) {
            return $auth;
        }

        try {
            DB::table('stok')->where($this->stockKeyColumn(), $id)->delete();
        } catch (QueryException) {
            return back()->withErrors(['delete' => 'Stok tidak boleh dipadam kerana masih mempunyai rekod jualan atau tempahan.']);
        }

        return redirect()->route('staff.stok.index')->with('status', 'Item stok berjaya dipadam.');
    }

    public function jualan(Request $request): View|RedirectResponse
    {
        $auth = $this->requireRole($request, ['admin', 'staff']);

        if ($auth instanceof RedirectResponse) {
            return $auth;
        }

        return view('staff.jualan.index', [
            ...$auth,
            'items' => $this->stockQuery()->orderBy('nama_item')->get(),
            'sales' => $this->salesQuery()->paginate(20),
        ]);
    }

    public function storeJualan(Request $request): RedirectResponse
    {
        $auth = $this->requireRole($request, ['admin', 'staff']);

        if ($auth instanceof RedirectResponse) {
            return $auth;
        }

        $validated = $request->validate([
            'item_id' => ['required', 'integer'],
            'quantity' => ['required', 'integer', 'min:1'],
            'tarikh' => ['required', 'date'],
        ]);

        $stockKey = $this->stockKeyColumn();
        $stockQty = $this->stockQuantityColumn();
        $stockPrice = $this->stockPriceColumn();

        DB::transaction(function () use ($validated): void {
            $stockKey = $this->stockKeyColumn();
            $stockQty = $this->stockQuantityColumn();
            $stockPrice = $this->stockPriceColumn();
            $item = DB::table('stok')->where($stockKey, $validated['item_id'])->lockForUpdate()->first();

            abort_if(! $item, 404);

            if ($item->{$stockQty} < $validated['quantity']) {
                abort(422, 'Kuantiti jualan melebihi stok semasa.');
            }

            $jumlah = (float) $item->{$stockPrice} * (int) $validated['quantity'];

            DB::table('jualan')->insert([
                $this->salesStockColumn() => $item->{$stockKey},
                $this->salesQuantityColumn() => $validated['quantity'],
                ...($this->hasColumn('jualan', 'harga_seunit') ? ['harga_seunit' => $item->{$stockPrice}] : []),
                'jumlah' => $jumlah,
                $this->salesDateColumn() => $validated['tarikh'],
                ...($this->hasColumn('jualan', 'created_at') ? ['created_at' => now(), 'updated_at' => now()] : []),
            ]);

            DB::table('stok')->where($stockKey, $item->{$stockKey})->decrement($stockQty, $validated['quantity']);
        });

        return redirect()->route('staff.jualan.index')->with('status', 'Jualan berjaya direkod.');
    }

    public function vendors(Request $request): View|RedirectResponse
    {
        $auth = $this->requireRole($request, ['admin']);

        if ($auth instanceof RedirectResponse) {
            return $auth;
        }

        return view('admin.vendors.index', [
            ...$auth,
            'vendors' => $this->vendorsQuery()->paginate(20),
        ]);
    }

    public function storeVendor(Request $request): RedirectResponse
    {
        $auth = $this->requireRole($request, ['admin']);

        if ($auth instanceof RedirectResponse) {
            return $auth;
        }

        $validated = $request->validate([
            'nama_vendor' => ['required', 'string', 'max:255'],
            'no_akaun' => ['required', 'string', 'max:255'],
            'bank' => ['required', 'string', 'max:255'],
        ]);

        DB::table('vendor')->insert([
            'nama_vendor' => $validated['nama_vendor'],
            'no_akaun' => $validated['no_akaun'],
            'bank' => $validated['bank'],
            ...($this->hasColumn('vendor', 'created_at') ? ['created_at' => now(), 'updated_at' => now()] : []),
        ]);

        return redirect()->route('admin.vendors.index')->with('status', 'Vendor berjaya ditambah.');
    }

    public function updateVendor(Request $request, int $id): RedirectResponse
    {
        $auth = $this->requireRole($request, ['admin']);

        if ($auth instanceof RedirectResponse) {
            return $auth;
        }

        $validated = $request->validate([
            'nama_vendor' => ['required', 'string', 'max:255'],
            'no_akaun' => ['required', 'string', 'max:255'],
            'bank' => ['required', 'string', 'max:255'],
        ]);

        DB::table('vendor')->where($this->vendorKeyColumn(), $id)->update([
            'nama_vendor' => $validated['nama_vendor'],
            'no_akaun' => $validated['no_akaun'],
            'bank' => $validated['bank'],
            ...($this->hasColumn('vendor', 'updated_at') ? ['updated_at' => now()] : []),
        ]);

        return redirect()->route('admin.vendors.index')->with('status', 'Vendor berjaya dikemaskini.');
    }

    public function destroyVendor(Request $request, int $id): RedirectResponse
    {
        $auth = $this->requireRole($request, ['admin']);

        if ($auth instanceof RedirectResponse) {
            return $auth;
        }

        try {
            DB::table('vendor')->where($this->vendorKeyColumn(), $id)->delete();
        } catch (QueryException) {
            return back()->withErrors(['delete' => 'Vendor tidak boleh dipadam kerana masih mempunyai rekod bayaran.']);
        }

        return redirect()->route('admin.vendors.index')->with('status', 'Vendor berjaya dipadam.');
    }

    public function payments(Request $request): View|RedirectResponse
    {
        $auth = $this->requireRole($request, ['admin']);

        if ($auth instanceof RedirectResponse) {
            return $auth;
        }

        return view('admin.pembayaran.index', [
            ...$auth,
            'vendors' => $this->vendorsQuery()->get(),
            'payments' => $this->paymentsQuery()->paginate(20),
        ]);
    }

    public function storePayment(Request $request): RedirectResponse
    {
        $auth = $this->requireRole($request, ['admin']);

        if ($auth instanceof RedirectResponse) {
            return $auth;
        }

        $validated = $request->validate([
            'vendor_id' => ['required', 'integer'],
            'jumlah_jualan' => ['required', 'numeric', 'min:0'],
            'komisen' => ['required', 'numeric', 'min:0'],
        ]);

        $table = $this->paymentTable();
        $bayaranAkhir = max(0, (float) $validated['jumlah_jualan'] - (float) $validated['komisen']);
        DB::table($table)->insert([
            $this->paymentVendorColumn() => $validated['vendor_id'],
            'jumlah_jualan' => $validated['jumlah_jualan'],
            $this->paymentCommissionColumn() => $validated['komisen'],
            $this->paymentFinalColumn() => $bayaranAkhir,
            ...($this->hasColumn($table, 'tarikh_bayar') ? ['tarikh_bayar' => now()->toDateString()] : []),
            ...($this->hasColumn($table, 'status') ? ['status' => 'Selesai'] : []),
            ...($this->hasColumn($table, 'created_at') ? ['created_at' => now(), 'updated_at' => now()] : []),
        ]);

        return redirect()->route('admin.pembayaran.index')->with('status', 'Pembayaran vendor berjaya direkod.');
    }

    public function saham(Request $request): View|RedirectResponse
    {
        $auth = $this->requireRole($request, ['admin']);

        if ($auth instanceof RedirectResponse) {
            return $auth;
        }

        return view('admin.saham.index', [
            ...$auth,
            'records' => Saham::query()->with('ahli')->latest('tarikh_kemaskini')->paginate(20),
            'students' => Ahli::query()->doesntHave('saham')->orderBy('nama')->get(),
        ]);
    }

    public function storeSaham(Request $request): RedirectResponse
    {
        $auth = $this->requireRole($request, ['admin']);

        if ($auth instanceof RedirectResponse) {
            return $auth;
        }

        $validated = $request->validate([
            'id_ahli' => ['required', 'exists:ahli,id_ahli', 'unique:saham,id_ahli'],
            'syer' => ['required', 'numeric', 'min:0'],
            'yuran' => ['required', 'numeric', 'min:0'],
            'dividen_terkumpul' => ['nullable', 'numeric', 'min:0'],
        ]);

        $validated['tarikh_kemaskini'] = now()->toDateString();
        Saham::query()->create($validated);

        return redirect()->route('admin.saham.index')->with('status', 'Rekod saham berjaya ditambah.');
    }

    public function updateSaham(Request $request, Saham $saham): RedirectResponse
    {
        $auth = $this->requireRole($request, ['admin']);

        if ($auth instanceof RedirectResponse) {
            return $auth;
        }

        $validated = $request->validate([
            'syer' => ['required', 'numeric', 'min:0'],
            'yuran' => ['required', 'numeric', 'min:0'],
            'dividen_terkumpul' => ['required', 'numeric', 'min:0'],
        ]);

        $validated['tarikh_kemaskini'] = now()->toDateString();
        $saham->update($validated);

        return redirect()->route('admin.saham.index')->with('status', 'Rekod saham berjaya dikemaskini.');
    }

    public function destroySaham(Request $request, Saham $saham): RedirectResponse
    {
        $auth = $this->requireRole($request, ['admin']);

        if ($auth instanceof RedirectResponse) {
            return $auth;
        }

        $saham->delete();

        return redirect()->route('admin.saham.index')->with('status', 'Rekod saham berjaya dipadam.');
    }

    public function reports(Request $request): View|RedirectResponse
    {
        $auth = $this->requireRole($request, ['admin']);

        if ($auth instanceof RedirectResponse) {
            return $auth;
        }

        return view('admin.reports.index', [
            ...$auth,
            'stats' => [
                'students' => Ahli::query()->count(),
                'staff' => Pekerja::query()->count(),
                'stock_value' => DB::table('stok')->selectRaw("COALESCE(SUM({$this->stockQuantityColumn()} * {$this->stockPriceColumn()}), 0) as total")->value('total'),
                'sales_total' => DB::table('jualan')->sum('jumlah'),
                'orders_pending' => DB::table('tempahan')->whereIn('status', ['baru', 'diproses', 'Pending'])->count(),
                'vendor_payments' => Schema::hasTable($this->paymentTable()) ? DB::table($this->paymentTable())->sum($this->paymentFinalColumn()) : 0,
                'shares_total' => Saham::query()->sum('syer'),
                'dividends_total' => Saham::query()->sum('dividen_terkumpul'),
            ],
            'recentSales' => $this->salesQuery()->limit(8)->get(),
        ]);
    }

    public function rules(Request $request): View|RedirectResponse
    {
        $auth = $this->requireRole($request, ['admin', 'staff']);

        if ($auth instanceof RedirectResponse) {
            return $auth;
        }

        return view('shared.rules.index', $auth);
    }

    private function stockQuery(): \Illuminate\Database\Query\Builder
    {
        return DB::table('stok')->select([
            "{$this->stockKeyColumn()} as item_id",
            'nama_item',
            "{$this->stockQuantityColumn()} as quantity",
            "{$this->stockPriceColumn()} as harga",
        ]);
    }

    private function ordersQuery(): \Illuminate\Database\Query\Builder
    {
        if ($this->hasColumn('tempahan', 'no_matrik')) {
            return DB::table('tempahan')
                ->leftJoin('ahli', 'tempahan.no_matrik', '=', 'ahli.no_matrik')
                ->select([
                    'tempahan.tempahan_id',
                    'tempahan.no_matrik',
                    'ahli.nama',
                    'tempahan.item',
                    'tempahan.quantity',
                    'tempahan.status',
                    'tempahan.created_at',
                ])
                ->orderByDesc('tempahan.tempahan_id');
        }

        return DB::table('tempahan')
            ->leftJoin('ahli', 'tempahan.id_ahli', '=', 'ahli.id_ahli')
            ->leftJoin('item_tempahan', 'tempahan.id_tempahan', '=', 'item_tempahan.id_tempahan')
            ->leftJoin('stok', 'item_tempahan.id_item', '=', 'stok.id_stok')
            ->select([
                'tempahan.id_tempahan as tempahan_id',
                'ahli.no_matrik',
                'ahli.nama',
                DB::raw('COALESCE(stok.nama_item, "-") as item'),
                DB::raw('COALESCE(item_tempahan.kuantiti, 1) as quantity'),
                'tempahan.status',
                DB::raw('tempahan.tarikh_tempahan as created_at'),
            ])
            ->orderByDesc('tempahan.id_tempahan');
    }

    private function salesQuery(): \Illuminate\Database\Query\Builder
    {
        return DB::table('jualan')
            ->leftJoin('stok', "jualan.{$this->salesStockColumn()}", '=', "stok.{$this->stockKeyColumn()}")
            ->select([
                "{$this->salesDateColumn()} as tarikh",
                'stok.nama_item',
                "{$this->salesQuantityColumn()} as quantity",
                'jualan.jumlah',
            ])
            ->orderByDesc($this->salesDateColumn());
    }

    private function vendorsQuery(): \Illuminate\Database\Query\Builder
    {
        $vendorKey = $this->vendorKeyColumn();
        $paymentTable = $this->paymentTable();
        $paymentVendor = $this->paymentVendorColumn();

        $query = DB::table('vendor')
            ->select([
                "{$vendorKey} as vendor_id",
                'nama_vendor',
                'no_akaun',
                'bank',
            ])
            ->orderBy('nama_vendor');

        if (Schema::hasTable($paymentTable)) {
            $query->selectSub(
                DB::table($paymentTable)
                    ->selectRaw('COUNT(*)')
                    ->whereColumn("{$paymentTable}.{$paymentVendor}", "vendor.{$vendorKey}"),
                'pembayaran_count'
            );
        } else {
            $query->selectRaw('0 as pembayaran_count');
        }

        return $query;
    }

    private function paymentsQuery(): \Illuminate\Database\Query\Builder
    {
        $table = $this->paymentTable();

        if (! Schema::hasTable($table)) {
            return DB::table('vendor')->whereRaw('1 = 0')->selectRaw('NULL as nama_vendor, 0 as jumlah_jualan, 0 as komisen, 0 as bayaran_akhir, NULL as created_at');
        }

        return DB::table($table)
            ->leftJoin('vendor', "{$table}.{$this->paymentVendorColumn()}", '=', "vendor.{$this->vendorKeyColumn()}")
            ->select([
                'vendor.nama_vendor',
                "{$table}.jumlah_jualan",
                "{$table}.{$this->paymentCommissionColumn()} as komisen",
                "{$table}.{$this->paymentFinalColumn()} as bayaran_akhir",
                DB::raw($this->hasColumn($table, 'created_at') ? "{$table}.created_at" : "{$table}.tarikh_bayar as created_at"),
            ])
            ->orderByDesc($this->hasColumn($table, 'created_at') ? "{$table}.created_at" : "{$table}.tarikh_bayar");
    }

    private function stockKeyColumn(): string
    {
        return $this->hasColumn('stok', 'item_id') ? 'item_id' : 'id_stok';
    }

    private function stockQuantityColumn(): string
    {
        return $this->hasColumn('stok', 'quantity') ? 'quantity' : 'kuantiti_semasa';
    }

    private function stockPriceColumn(): string
    {
        return $this->hasColumn('stok', 'harga') ? 'harga' : 'harga_jual';
    }

    private function orderKeyColumn(): string
    {
        return $this->hasColumn('tempahan', 'tempahan_id') ? 'tempahan_id' : 'id_tempahan';
    }

    private function salesStockColumn(): string
    {
        return $this->hasColumn('jualan', 'item_id') ? 'item_id' : 'id_stok';
    }

    private function salesQuantityColumn(): string
    {
        return $this->hasColumn('jualan', 'quantity') ? 'quantity' : 'kuantiti';
    }

    private function salesDateColumn(): string
    {
        return $this->hasColumn('jualan', 'tarikh') ? 'tarikh' : 'tarikh_jualan';
    }

    private function vendorKeyColumn(): string
    {
        return $this->hasColumn('vendor', 'vendor_id') ? 'vendor_id' : 'id_vendor';
    }

    private function paymentTable(): string
    {
        return Schema::hasTable('pembayaran') ? 'pembayaran' : 'pembayaran_vendor';
    }

    private function paymentVendorColumn(): string
    {
        return $this->hasColumn($this->paymentTable(), 'vendor_id') ? 'vendor_id' : 'id_vendor';
    }

    private function paymentCommissionColumn(): string
    {
        return $this->hasColumn($this->paymentTable(), 'komisen') ? 'komisen' : 'komisen_dipotong';
    }

    private function paymentFinalColumn(): string
    {
        return $this->hasColumn($this->paymentTable(), 'bayaran_akhir') ? 'bayaran_akhir' : 'jumlah_bayaran';
    }

    private function hasColumn(string $table, string $column): bool
    {
        return Schema::hasTable($table) && Schema::hasColumn($table, $column);
    }

    /**
     * @return array{role:string,user:AdminUser|Pekerja}|RedirectResponse
     */
    private function requireRole(Request $request, array $allowed): array|RedirectResponse
    {
        $role = $request->session()->get('auth_role');

        if (! in_array($role, $allowed, true)) {
            return redirect()->route('login');
        }

        $user = match ($role) {
            'admin' => AdminUser::query()->find($request->session()->get('auth_id')),
            'staff' => Pekerja::query()->find($request->session()->get('auth_id')),
            default => null,
        };

        if (! $user) {
            return redirect()->route('login');
        }

        return compact('role', 'user');
    }
}
