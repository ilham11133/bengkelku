@extends('inventory.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Buat Transaksi Restock PO</h4>
        <a href="{{ route('inventory.purchases.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('inventory.purchases.store') }}" method="POST">
        @csrf

        <div class="card mb-3">
            <div class="card-body row g-3">
                <div class="col-md-4">
                    <label class="form-label">Nomor PO</label>
                    <input type="text" name="po_number" class="form-control" value="{{ old('po_number', $suggestedPoNumber ?? 'PO-' . now()->format('Ymd-His')) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tanggal Pembelian</label>
                    <input type="date" name="purchase_date" class="form-control" value="{{ old('purchase_date', now()->toDateString()) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Supplier</label>
                    <select name="supplier_id" class="form-select" required>
                        <option value="">-- Pilih Supplier --</option>
                        @foreach ($suppliers as $supplier)
                            <option value="{{ $supplier->id }}" @selected(old('supplier_id') == $supplier->id)>
                                {{ $supplier->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Catatan (opsional)</label>
                    <textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea>
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Item Sparepart</span>
                <button type="button" id="add-row" class="btn btn-sm btn-outline-primary">+ Tambah Baris</button>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered" id="items-table">
                    <thead>
                        <tr>
                            <th>Sparepart</th>
                            <th style="width: 140px;">Qty</th>
                            <th style="width: 200px;">Harga Satuan</th>
                            <th style="width: 90px;">Hapus</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $oldItems = old('items', [['sparepart_id' => '', 'qty' => 1, 'unit_price' => 0]]); @endphp
                        @foreach ($oldItems as $index => $item)
                            <tr>
                                <td>
                                    <select name="items[{{ $index }}][sparepart_id]" class="form-select part-select" required>
                                        <option value="">-- Pilih Sparepart --</option>
                                        @foreach ($spareparts as $part)
                                            @php $defaultPrice = $part->buy_price ?? $part->price ?? 0; @endphp
                                            <option value="{{ $part->id }}" data-price="{{ $defaultPrice }}" @selected(($item['sparepart_id'] ?? '') == $part->id)>
                                                {{ $part->name }} (Stok: {{ $part->stock }})
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <input type="number" name="items[{{ $index }}][qty]" class="form-control" min="1" value="{{ $item['qty'] ?? 1 }}" required>
                                </td>
                                <td>
                                    <input type="number" name="items[{{ $index }}][unit_price]" class="form-control unit-price-input" min="0" step="0.01" value="{{ $item['unit_price'] ?? 0 }}" required>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-danger remove-row">X</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <button type="submit" class="btn btn-success">Simpan PO & Tambah Stok</button>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const tbody = document.querySelector('#items-table tbody');
    const addBtn = document.getElementById('add-row');
    let rowIndex = tbody.querySelectorAll('tr').length;

    const spareparts = {{ Js::from($sparepartOptions ?? []) }};

    function buildPartOptions() {
        let html = '<option value="">-- Pilih Sparepart --</option>';
        for (const p of spareparts) {
            html += `<option value="${p.id}" data-price="${p.price}">${p.name} (Stok: ${p.stock})</option>`;
        }
        return html;
    }

    addBtn.addEventListener('click', function () {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>
                <select name="items[${rowIndex}][sparepart_id]" class="form-select part-select" required>
                    ${buildPartOptions()}
                </select>
            </td>
            <td><input type="number" name="items[${rowIndex}][qty]" class="form-control" min="1" value="1" required></td>
            <td><input type="number" name="items[${rowIndex}][unit_price]" class="form-control unit-price-input" min="0" step="0.01" value="0" required></td>
            <td><button type="button" class="btn btn-sm btn-danger remove-row">X</button></td>
        `;
        tbody.appendChild(tr);
        rowIndex++;
    });

    tbody.addEventListener('change', function (e) {
        if (e.target.classList.contains('part-select')) {
            const selected = e.target.options[e.target.selectedIndex];
            const price = selected?.dataset?.price;
            const row = e.target.closest('tr');
            const priceInput = row?.querySelector('.unit-price-input');
            if (priceInput && price !== undefined && (Number(priceInput.value) === 0 || priceInput.dataset.autofilled === '1')) {
                priceInput.value = price;
                priceInput.dataset.autofilled = '1';
            }
        }
    });

    tbody.addEventListener('input', function (e) {
        if (e.target.classList.contains('unit-price-input')) {
            e.target.dataset.autofilled = '0';
        }
    });

    tbody.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-row')) {
            if (tbody.querySelectorAll('tr').length > 1) {
                e.target.closest('tr').remove();
            }
        }
    });
});
</script>
@endsection