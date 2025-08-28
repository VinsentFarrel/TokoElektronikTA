@extends('layout.conquer2')

@section('title', 'Daftar Karyawan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0"><i class="fa fa-users"></i> Daftar Karyawan</h3>
    <div class="text-end">
        <a href="{{ route('register') }}" 
           class="btn btn-success btn-lg rounded-circle shadow-sm" 
           title="Register Karyawan"
           style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
            <i class="fa fa-plus fa-lg"></i>
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Email</th>
                <th>No HP</th>
                <th>Role</th>
                <th>Created At</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($karyawans as $karyawan)
                <tr>
                    <td>{{ $karyawan->id }}</td>
                    <td>{{ $karyawan->name }}</td>
                    <td>{{ $karyawan->email }}</td>
                    <td>{{ $karyawan->no_hp }}</td>
                    <td>{{ $karyawan->role }}</td>
                    <td>{{ $karyawan->created_at->format('d M Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data karyawan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection