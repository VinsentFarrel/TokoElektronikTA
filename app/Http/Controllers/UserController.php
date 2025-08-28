<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $karyawans = User::where('role', 'karyawan')->get();
        return view('user.datakaryawan', compact('karyawans'));
    }

    public function profile()
    {
        return view('user.profile');
    }
}
