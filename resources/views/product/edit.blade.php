@extends('layout.conquer2')

@section('content')
<body>
<div class="container mt-4">
    <h2>Edit Produk</h2>
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    <form method="POST" action="{{ route('product.update', $product->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="ProductName">Nama Produk</label>
            <input type="text" class="form-control" id="ProductName" name="name_product"
                   placeholder="Enter Name of Product" value="{{ $product->name }}">
            <small class="form-text text-muted">Please write down the name of the product here.</small>
        </div>

        <div class="form-group">
            <label for="ProductBrand">Brand</label>
            <select name="brand_product" class="form-control">
                @foreach($brand as $b)
                    <option value="{{ $b->id }}" {{ $product->brands_id == $b->id ? 'selected' : '' }}>
                        {{ $b->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="categories">Kategori</label>
            <select name="categories_product" id="categories" class="form-control">
                @foreach ($category as $c)
                    <option value="{{ $c->id }}"
                        @if(optional($product->category)->id == $c->id) selected @endif>
                        {{ $c->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="supplier">Supplier</label>
            <select name="supplier_product" id="supplier" class="form-control">
                @foreach ($supplier as $s)
                    <option value="{{ $s->id }}"
                        @if(optional($product->supplier)->id == $s->id) selected @endif>
                        {{ $s->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="ProductDescription">Deskripsi</label>
            <input type="text" class="form-control" id="ProductDescription" name="description_product"
                   placeholder="Enter Description" value="{{ $product->description }}">
            <small class="form-text text-muted">Please write down the description of the product here.</small>
        </div>

        <div class="form-group">
            <label for="ProductStock">Stok</label>
            <input type="number" class="form-control" id="ProductStock" name="stock_product"
                   placeholder="Enter Stock" value="{{ $product->stock }}" readonly>
        </div>

        <div class="form-group">
            <label for="ProductPrice">Harga Normal</label>
            <input type="number" class="form-control" id="NormalPrice" name="price_product"
                 placeholder="Enter Product Price" value="{{ $product->normal_price }}">
            <small class="form-text text-muted">Please write down the normal price of the product here.</small>
        </div>

        <div class="form-group">
            <label for="ProductPrice">Diskon</label>
            <input type="number" class="form-control" id="DiscountPercentage" name="discount_percentage"
                placeholder="Enter Discount Percentage" value="{{ $product->discount_percentage }}">
            <small class="form-text text-muted">Please write down the discount percentage of the product here.</small>
        </div>

        <div class="form-group">
            <label for="SellingPrice">Harga Jual (Setelah Diskon)</label>
            <input type="number" class="form-control" id="SellingPrice" name="selling_price"
                placeholder="Harga jual otomatis" value="{{ $product->selling_price }}" readonly>
        </div>

        <div class="form-group">
            <label for="ProductPrice">Harga Supplier</label>
            <input type="number" class="form-control" id="SupplierPrice" name="supplier_price"
                   placeholder="Enter Product Price" value="{{ $product->supplier_price }}">
            <small class="form-text text-muted">Please write down the supplier price of the product here.</small>
        </div>

        <div class="form-group">
            <label>Gambar Saat Ini:</label>
            <div class="row">
                @if($product->imageProduct && $product->imageProduct->first())
                    <img src="{{ asset('storage/' . $product->imageProduct->first()->file_image) }}" class="card-img-top" alt="{{ $product->name }}">
                @else
                    <p class="text-center mt-3 mb-0"><em>Tidak ada gambar saat ini.</em></p>
                @endif
            </div>
        </div>

        <div class="form-group">
            <label for="ProductImages">Ganti</label>
            <input type="file" class="form-control" name="product_images[]" multiple>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('product.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
</body>
@endsection

<script>
    const priceInput = document.getElementById('NormalPrice');
    const discountInput = document.getElementById('DiscountPercentage');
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

    // Panggil saat load
    updateSellingPrice();
</script>

