@extends('layout.conquer2')

@section('content')
<div class="container">
    <h3 class="mt-4">Profil Pengguna</h3>
    
    <div class="card mt-3">
        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th>Nama</th>
                    <td>{{ Auth::user()->name }}</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>{{ Auth::user()->email }}</td>
                </tr>
                <tr>
                    <th>No HP</th>
                    <td>{{ Auth::user()->no_hp }}</td>
                </tr>
                <tr>
                    <th>Role</th>
                    <td>{{ Auth::user()->role }}</td>
                </tr>
            </table>
        </div>
    </div>
</div>
@endsection
