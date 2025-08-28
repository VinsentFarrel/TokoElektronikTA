<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Auth\Events\Registered;
use Illuminate\Validation\Rule;

class RegisterController extends Controller
{
    use RegistersUsers;

    /**
     * Kemana redirect setelah register.
     *
     * @var string
     */
    protected $redirectTo = '/product'; // Ubah jika perlu redirect ke dashboard admin, dsb.

    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (auth()->check() && auth()->user()->role === 'admin') {
                return $next($request);
            }

            $this->middleware('guest')->only(['showRegistrationForm', 'register']);
            return $next($request);
        });
    }

    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'no_hp'    => ['required', 'string', 'max:20'],
        ]);
    }

    protected function create(array $data)
    {
        $role = 'pelanggan';

        if (auth()->check() && auth()->user()->role === 'admin' && isset($data['role'])) {
            $role = $data['role'];
        }

        return User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'no_hp'    => $data['no_hp'],
            'role'     => $role,
        ]);
    }

    public function register(Request $request)
    {
        $this->validator($request->all())->validate();

        event(new Registered($user = $this->create($request->all())));

        return redirect($this->redirectPath())->with('success', 'User berhasil didaftarkan!');
    }
}
