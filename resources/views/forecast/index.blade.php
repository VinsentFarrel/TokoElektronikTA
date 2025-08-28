@extends('layout.conquer2')

@section('content')
<div class="container">
    <h4>History Forecast</h4>

    @if(session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <a href="{{ route('forecast.calculate') }}" class="btn btn-primary mb-3">
        + Calculate Forecast
    </a>

    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>Produk</th>
                <th>Bulan Forecast</th>
                <th>Hasil (Qty)</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($forecasts as $f)
                <tr>
                    <td>{{ $f->product->name ?? '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($f->forecast_date)->format('F Y') }}</td>
                    <td>{{ $f->forecast_value }}</td>
                    <td>
                        <a href="{{ route('forecast.view', $f->id) }}" class="btn btn-info btn-sm">Lihat</a>

                        <form action="{{ route('forecast.destroy', $f->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
