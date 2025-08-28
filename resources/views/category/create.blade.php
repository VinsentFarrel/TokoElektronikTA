@extends('layout.conquer2')

@section('content')
<body>
<div class="container mt-4">
    <h2>Tambah Kategori Baru</h2>
    <form method="POST" action="{{ route('category.store') }}">
        @csrf
        <div class="form-group">
            <label for="CategoryName">Nama Kategori</label>
            <input type="text" class="form-control" id="CategoryName" name="name_category"
                   placeholder="Enter Name of Category" value="{{ old('name_category') }}">
            <small class="form-text text-muted">Please write down the name of the category here.</small>
        </div>
        <button type="submit" class="btn btn-success">Submit</button>
        <a href="{{ route('category.index') }}" class="btn btn-warning">Cancel</a>
    </form>
</div>
</body>
@endsection
