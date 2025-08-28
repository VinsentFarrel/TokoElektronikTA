@extends('layout.conquer2')

@section('content')
    <style>
        .form-inline .form-control {
            width: auto;
            margin-right: 10px;
        }
    </style>
</head>
<body>
<div class="container mt-4">
    <h2>Buat Nota Pembelian</h2>
    <a href="{{ route('purchaseinvoice.index') }}" class="btn btn-secondary mb-3">← Kembali</a>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('purchaseinvoice.store') }}">
        @csrf

        <select id="supplier" name="supplier_id" class="form-control" required>
            <option value="">-- Pilih Supplier --</option>
            @foreach ($suppliers as $supplier)
                <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
            @endforeach
        </select>

        <h5 class="mt-4">Produk yang Dibeli</h5>
        <div id="product-list">
            <div class="form-inline mb-2 product-row">
                <select name="products[0][id]" class="form-control product-select" required>
                    <option value="">-- Pilih Produk --</option>
                </select>
                <input type="number" name="products[0][quantity]" placeholder="Qty" class="form-control" required min="1">
                <input type="number" name="products[0][price]" placeholder="Harga/unit" class="form-control" required min="0">
                <button type="button" class="btn btn-danger btn-sm remove-btn">X</button>
            </div>
        </div>

        <button type="button" class="btn btn-secondary btn-sm" id="add-product">+ Tambah Produk</button>
        <br><br>

        <button type="submit" class="btn btn-primary">Simpan Nota</button>
    </form>
</div>

<script>
let index = 1;

// Fetch products when supplier changes
document.getElementById('supplier').addEventListener('change', function () {
    const supplierId = this.value;

    if (!supplierId) return;

    fetch(`/supplier/${supplierId}/products`)
        .then(res => res.json())
        .then(products => {
            // Update all product-select dropdowns
            document.querySelectorAll('.product-select').forEach(select => {
                const selectedValue = select.value; // simpan value yang dipilih sebelumnya

                select.innerHTML = '<option value="">-- Pilih Produk --</option>';
                products.forEach(product => {
                    const option = document.createElement('option');
                    option.value = product.id;
                    option.text = product.name;
                    if (product.id == selectedValue) {
                        option.selected = true; // kembalikan pilihan sebelumnya
                    }
                    select.appendChild(option);
                });
                select.disabled = false;
            });
        });
});

// Tambah produk
document.getElementById('add-product').addEventListener('click', function () {
    const container = document.createElement('div');
    container.className = 'form-inline mb-2 product-row';
    container.innerHTML = `
        <select name="products[${index}][id]" class="form-control product-select" required disabled>
            <option value="">-- Pilih Produk --</option>
        </select>
        <input type="number" name="products[${index}][quantity]" placeholder="Qty" class="form-control" required min="1">
        <input type="number" name="products[${index}][price]" placeholder="Harga/unit" class="form-control" required min="0">
        <button type="button" class="btn btn-danger btn-sm remove-btn">X</button>
    `;
    document.getElementById('product-list').appendChild(container);
    index++;

    // Trigger change again to populate options
    document.getElementById('supplier').dispatchEvent(new Event('change'));
});

// Hapus produk
document.addEventListener('click', function (e) {
    if (e.target.classList.contains('remove-btn')) {
        e.target.parentElement.remove();
    }
});
</script>

</body>
@endsection
