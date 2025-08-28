@extends('layout.conquer2')

@section('content')
<body>
<div class="container mt-4">
    <h2>Tambah Brand Baru</h2>
    <form method="POST" action="{{ route('brand.store') }}">
        @csrf
        <div class="form-group">
            <label for="BrandName">Nama Brand</label>
            <input type="text" class="form-control" id="BrandName" name="name_brand"
                   placeholder="Enter Name of Brand" value="{{ old('name_brand') }}">
            <small class="form-text text-muted">Please write down the name of the brand here.</small>
        </div>
        <button type="submit" class="btn btn-success">Submit</button>
        <a href="{{ route('brand.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
</body>
@endsection
