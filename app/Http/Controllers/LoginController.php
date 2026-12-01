<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class LoginController extends Controller
{
    /**
     * Tampilan form login web.
     */
    public function index()
    {
        if (Auth::check()) {
            return redirect()->route('admin.home');
        }

        return view('login');
    }

    /**
     * Proses autentikasi login web.
     */
    public function actionLogin(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            /** @var \App\Models\User $user */
            $user = Auth::user();
            $user->tokens()->delete(); // Hapus token lama jika ada
            $token = $user->createToken('auth_token')->plainTextToken; // Buat token baru
            session(['api_token' => $token]); // Simpan token di session

            if ($request->expectsJson()) {
                return response()->json([
                    'message'      => 'Login berhasil.',
                    'access_token' => $token,
                    'token_type'   => 'Bearer',
                    'user'         => [
                        'id'      => $user->id,
                        'name'    => $user->name,
                        'email'   => $user->email,
                        'phone'   => $user->phone,
                        'address' => $user->address,
                        'role'    => $user->role,
                    ],
                ]);
            }

            return redirect()->intended(route('admin.home'));
        }

        return redirect()->route('login')
            ->with('error', 'Email atau password salah')
            ->withInput($request->only('email'));
    }

    /**
     * Proses logout web.
     */
    public function logout(Request $request)
    {
        if (Auth::check()) {
            /** @var \App\Models\User $user */
            $user = Auth::user();
            $user->tokens()->delete();
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    /**
     * Registrasi user baru via REST API.
     */
    public function registerApi(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'phone'    => 'nullable|string|max:20',
            'address'  => 'nullable|string',
            'role'     => 'nullable|string|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
                'phone'    => $request->phone,
                'address'  => $request->address,
                'role'     => $request->role ?? 'mahasiswa',
            ]);

            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'success'      => true,
                'message'      => 'User registered berhasil',
                'access_token' => $token,
                'token_type'   => 'Bearer',
                'data'         => $user,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mendaftar user baru',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Alias method register() untuk kompatibilitas.
     */
    public function register(Request $request)
    {
        return $this->registerApi($request);
    }

    /**
     * Login dan generate access token Sanctum via REST API.
     */
    public function loginApi(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi login gagal',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Email atau password salah',
            ], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success'      => true,
            'message'      => 'Login berhasil',
            'access_token' => $token,
            'token_type'   => 'Bearer',
            'user'         => $user,
        ], 200);
    }

    /**
     * Logout dan revoking personal access token pengguna saat ini via REST API.
     */
    public function logoutApi(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil',
        ], 200);
    }
}
