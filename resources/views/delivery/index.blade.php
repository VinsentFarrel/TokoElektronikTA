@extends('layout.conquer2')

@section('content')
<div class="container mt-4">
    @if(Auth::user()->role == 'admin')
        <a href="{{ route('delivery.create') }}" class="btn btn-success mb-3">+ Tambah Delivery</a>
    @endif
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tanggal</th>
                <th>Jenis Nota</th>
                <th>Nota</th>
                <th>Kurir</th>
                <th>Tracking</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($delivery as $d)
            <tr>
                <td>{{$d->id}}</td>
                <td>{{ $d->delivery_date }}</td>
                <td>{{ ucfirst($d->delivery_type) }}</td>
                <td>
                    @if($d->delivery_type == 'purchase')
                        @foreach ($d->purchaseInvoice as $p)
                            #{{ $p->id }}
                        @endforeach
                    @else
                        @foreach ($d->salesInvoice as $s)
                            #{{ $s->id }}
                        @endforeach
                    @endif
                </td>
                <td>{{ $d->courier_name }}</td>
                <td>{{ $d->tracking_number }}</td>
                <td>
                    @if(Auth::user()->role != 'pelanggan')
                        <form method="POST" action="{{ route('delivery.update', $d->id) }}">
                            @csrf @method('PUT')
                            <select name="delivery_status" onchange="this.form.submit()" class="form-control">
                                <option value="pending" {{ $d->delivery_status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="in_transit" {{ $d->delivery_status == 'in_transit' ? 'selected' : '' }}>In Transit</option>
                                <option value="delivered" {{ $d->delivery_status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                            </select>
                        </form>
                    @else
                        {{ ucfirst(str_replace('_', ' ', $d->delivery_status)) }}
                    @endif
                </td>
                @if(Auth::user()->role == 'admin')
                    <td>
                        <a href="{{ route('delivery.edit', $d->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('delivery.destroy', $d->id) }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus delivery ini?')">Hapus</button>
                        </form>
                    </td>
                @endif
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
