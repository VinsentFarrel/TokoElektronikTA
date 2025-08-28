@extends('layout.conquer2')

@section('content')
<body>
<div class="container mt-4">
    <h2>Tambah Produk Baru</h2>
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    <form method="POST" action="{{ route('product.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label for="ProductName">Nama Produk</label>
            <input type="text" class="form-control" id="ProductName" name="name_product"
                   placeholder="Enter Name of Product" value="{{ old('name_product') }}">
            <small class="form-text text-muted">Please write down the name of the product here.</small>
        </div>

        <div class="form-group">
            <label for="ProductBrand">Brand</label>
            <select name="brand_product" class="form-control">
                <option value="">-- Select Brand --</option>
                @foreach($brand as $b)
                    <option value="{{ $b->id }}"
                        {{ old('brands_product') == $b->id ? 'selected' : '' }}>
                        {{ $b->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="categories">Kategori</label>
            <select name="categories_product" id="categories" class="form-control">
                <option value="">-- Select Category --</option>
                @foreach ($category as $c)
                    <option value="{{ $c->id }}"
                        {{ old('categories_product') == $c->id ? 'selected' : '' }}>
                        {{ $c->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="categories">Supplier</label>
            <select name="suppliers_product" id="categories" class="form-control">
                <option value="">-- Select Supplier --</option>
                @foreach ($supplier as $s)
                    <option value="{{ $s->id }}"
                        {{ old('suppliers_product') == $s->id ? 'selected' : '' }}>
                        {{ $s->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="ProductDescription">Deskripsi</label>
            <input type="text" class="form-control" id="ProductDescription" name="description_product"
                   placeholder="Enter Description" value="{{ old('description_product') }}">
            <small class="form-text text-muted">Please write down the description of the product here.</small>
        </div>

        <div class="form-group">
            <label for="ProductStock">Stok</label>
            <input type="number" class="form-control" id="ProductStock" name="stock_product"
                   placeholder="Enter Stock" value="{{ old('stock_product') }}">
            <small class="form-text text-muted">Please write down the amount of stock here.</small>
        </div>

        <div class="form-group">
            <label for="ProductPrice">Harga Normal</label>
            <input type="number" class="form-control" id="NormalPrice" name="price_product"
                placeholder="Enter Product Price" value="{{ old('price_product') }}">
            <small class="form-text text-muted">Please write down the normal price of the product here.</small>
        </div>

        <div class="form-group">
            <label for="ProductPrice">Diskon</label>
            <input type="number" class="form-control" id="Discount" name="discount_percentage"
                placeholder="Enter Product Discount" value="{{ old('discount_percentage') }}">
            <small class="form-text text-muted">Please write down the discount percentage of the product here.</small>
        </div>

        <div class="form-group">
            <label for="SellingPrice">Harga Jual (Setelah Diskon)</label>
            <input type="number" class="form-control" id="SellingPrice" name="selling_price"
                placeholder="Harga jual otomatis" value="{{ old('selling_price') }}" readonly>
        </div>

        <div class="form-group">
            <label for="ProductPrice">Harga Supplier</label>
            <input type="number" class="form-control" id="SupplierPrice" name="supplier_price"
                   placeholder="Enter Product Price" value="{{ old('supplier_price') }}">
            <small class="form-text text-muted">Please write down the supplier price of the product here.</small>
        </div>

        <div id="imagePreview" class="row mt-3 mb-3"></div>

        <div class="form-group">
            <label>Upload Gambar Produk</label>
            <div id="imageInputContainer">
                <input type="file" class="form-control-file mb-2" name="product_images[]" accept="image/*" id="productImageInput">
            </div>
            <div id="imagePreview" class="row mt-3"></div>
        </div>

        <button type="submit" class="btn btn-success">Submit</button>
        <a href="{{ route('product.index') }}" class="btn btn-warning">Cancel</a>
    </form>
</div>
</body>
@endsection

<script>
    const priceInput = document.getElementById('NormalPrice');
    const discountInput = document.getElementById('Discount');
    const sellingInput = document.getElementById('SellingPrice');

    function updateSellingPrice() {
        const price = parseFloat(priceInput.value) || 0;
        const discount = parseFloat(discountInput.value) || 0;
        const discountAmount = price * discount / 100;
        const finalPrice = Math.max(0, price - discountAmount);
        sellingInput.value = finalPrice.toFixed(2);
    }

    priceInput.addEventListener('input', updateSellingPrice);
    discountInput.addEventListener('input', updateSellingPrice);

    // Preview gambar
    const imagePreview = document.getElementById('imagePreview');

    function previewImage(file) {
        if (!file.type.startsWith('image/')) return;
        const reader = new FileReader();
        reader.onload = function (e) {
            const col = document.createElement('div');
            col.classList.add('col-md-3', 'mb-3');

            const img = document.createElement('img');
            img.src = e.target.result;
            img.classList.add('img-thumbnail');
            img.style.width = '100%';

            col.appendChild(img);
            imagePreview.appendChild(col);
        };
        reader.readAsDataURL(file);
    }

    // Untuk input pertama
    document.getElementById('productImageInput').addEventListener('change', function () {
        Array.from(this.files).forEach(file => previewImage(file));
    });

    // Untuk input tambahan
    document.getElementById('addImageInput').addEventListener('click', function () {
        const container = document.getElementById('imageInputContainer');
        const input = document.createElement('input');
        input.type = 'file';
        input.name = 'product_images[]';
        input.classList.add('form-control-file', 'mb-2');
        input.accept = 'image/*';

        input.addEventListener('change', function () {
            Array.from(this.files).forEach(file => previewImage(file));
        });

        container.appendChild(input);
    });
</script>