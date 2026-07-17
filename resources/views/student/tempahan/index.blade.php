@extends('layouts.app')

@section('title', 'Tempahan')
@section('page-title', 'Tempahan Baju')
@section('page-subtitle', 'Buat dan semak tempahan anda.')

@section('content')
    <section class="student-hero">
        <div>
            <h2>Tempahan Baju</h2>
            <p>Pilih item yang tersedia dan semak status tempahan anda di sini.</p>
        </div>
        <div class="student-actions">
            <a class="link-button secondary" href="{{ route('auth.dashboard') }}">Dashboard</a>
            <a class="link-button secondary" href="{{ route('student.profile') }}">Profil</a>
        </div>
    </section>

    @if ($errors->any())
        <div class="alert" style="border-color:#FCA5A5;background:#FEF2F2;color:#991b1b">{{ $errors->first() }}</div>
    @endif

    <div class="student-layout">
        <section class="panel panel-pad">
            <h2 style="margin:0 0 14px">Tempahan Baru</h2>
            <form method="POST" action="{{ route('student.tempahan.store') }}">
                @csrf
                <label for="item_id">Item</label>
                <select id="item_id" name="item_id" required>
                    <option value="">Pilih item</option>
                    @foreach ($items as $item)
                        <option value="{{ $item->item_id }}" data-price="{{ $item->harga }}" data-stock="{{ $item->quantity }}" @selected(old('item_id') == $item->item_id)>
                            {{ $item->nama_item }} - RM {{ number_format((float) $item->harga, 2) }} ({{ $item->quantity }} stok)
                        </option>
                    @endforeach
                </select>

                <label for="quantity">Kuantiti</label>
                <input id="quantity" name="quantity" type="number" min="1" value="{{ old('quantity', 1) }}" required>

                <div class="order-summary" id="order-summary">
                    Pilih item untuk lihat anggaran jumlah.
                </div>

                <button class="button" type="submit" style="margin-top:18px;width:100%">Hantar Tempahan</button>
            </form>
        </section>

        <section class="panel" style="overflow:hidden">
            <div class="panel-pad">
                <h2 style="margin:0">Senarai Tempahan</h2>
            </div>
            <table>
                <thead><tr><th>ID</th><th>Item</th><th>Kuantiti</th><th>Status</th><th>Tarikh</th></tr></thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td>#{{ $order->tempahan_id }}</td>
                            <td>{{ $order->item }}</td>
                            <td>{{ $order->quantity }}</td>
                            <td><span class="badge success">{{ ucfirst($order->status) }}</span></td>
                            <td>{{ $order->created_at ? \Illuminate\Support\Carbon::parse($order->created_at)->format('d/m/Y') : '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5"><div class="empty-state">Tiada tempahan lagi. Pilih item dan hantar tempahan pertama anda.</div></td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="panel-pad">{{ $orders->links() }}</div>
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const itemSelect = document.getElementById('item_id');
            const quantityInput = document.getElementById('quantity');
            const summary = document.getElementById('order-summary');

            function updateOrderSummary() {
                if (!itemSelect || !quantityInput || !summary) {
                    return;
                }

                const selected = itemSelect.options[itemSelect.selectedIndex];
                const price = Number(selected.dataset.price || 0);
                const stock = Number(selected.dataset.stock || 0);
                const quantity = Math.max(1, Number(quantityInput.value || 1));

                if (!selected.value) {
                    summary.textContent = 'Pilih item untuk lihat anggaran jumlah.';
                    quantityInput.removeAttribute('max');
                    return;
                }

                quantityInput.max = stock;
                const total = price * quantity;
                summary.textContent = `Stok tersedia: ${stock}. Anggaran jumlah: RM ${total.toFixed(2)}.`;
            }

            itemSelect?.addEventListener('change', updateOrderSummary);
            quantityInput?.addEventListener('input', updateOrderSummary);
            updateOrderSummary();
        });
    </script>
@endpush
