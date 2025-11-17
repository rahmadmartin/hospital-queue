<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Patient;
use App\Services\BpjsVerificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    protected $bpjsService;

    public function __construct(BpjsVerificationService $bpjsService)
    {
        $this->bpjsService = $bpjsService;
    }

    // Show Login Form
    public function showLogin()
    {
        return view('auth.login');
    }

    // Process Login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('dashboard')->with('success', 'Login berhasil!');
        }

        return back()->withErrors(['email' => 'Email atau password salah'])->onlyInput('email');
    }

    // Show Register Form
    public function showRegister()
    {
        return view('auth.register');
    }

    // Verify BPJS (AJAX)
    public function verifyBpjs(Request $request)
    {
        $request->validate([
            'nik' => 'required|string|min:16|max:16'
        ]);

        $result = $this->bpjsService->verifyPeserta($request->nik);
        return response()->json($result);
    }

    // Process Registration
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'phone' => 'required|string|max:20',
            'password' => 'required|min:6|confirmed',
            'nik' => 'required|string|size:16|unique:patients',
            'date_of_birth' => 'required|date',
            'address' => 'required|string',
            'bpjs_number' => 'nullable|string|max:20'
        ]);

        try {
            // Create user
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'password' => Hash::make($validated['password'])
            ]);

            // Verify BPJS if provided
            $bpjsStatus = 'tidak_terdaftar';
            $bpjsClass = null;
            $faskes = null;
            $verifiedAt = null;

            if ($validated['bpjs_number']) {
                $bpjsResult = $this->bpjsService->verifyPeserta($validated['nik']);
                if ($bpjsResult['status'] === 'success') {
                    $bpjsStatus = $bpjsResult['data']['status_kepesertaan'];
                    $bpjsClass = $bpjsResult['data']['kelas'];
                    $faskes = $bpjsResult['data']['faskes_rujukan'];
                    $verifiedAt = now();
                }
            }

            // Create patient
            Patient::create([
                'user_id' => $user->id,
                'nik' => $validated['nik'],
                'bpjs_number' => $validated['bpjs_number'],
                'date_of_birth' => $validated['date_of_birth'],
                'address' => $validated['address'],
                'bpjs_status' => $bpjsStatus,
                'bpjs_class' => $bpjsClass,
                'faskes_rujukan' => $faskes,
                'bpjs_verified_at' => $verifiedAt
            ]);

            // Auto login
            Auth::login($user);

            return redirect()->route('dashboard')->with('success', 'Registrasi berhasil! Selamat datang.');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Logout berhasil');
    }
}
