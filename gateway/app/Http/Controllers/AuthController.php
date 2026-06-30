<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $response = Http::post(
            'http://127.0.0.1:8001/api/login',
            [
                'email' => $request->email,
                'password' => $request->password
            ]
        );

        if ($response->successful()) {

            $data = $response->json();

            session([
            'token' => $data['token'],
            'role' => $data['role']
            ]);

            return redirect('/menu');
        }

        return back()->with(
            'error',
            $response->json()['message'] ?? 'Login gagal'
        );
    }

    public function register(Request $request)
    {
        $response = Http::post(
            'http://127.0.0.1:8001/api/register',
            [
                'name' => $request->name,
                'email' => $request->email,
                'password' => $request->password
            ]
        );

        if ($response->successful()) {
            return redirect('/')
                ->with('success', 'Register berhasil');
        }

        return back()->with('error', $response->body());
    }
    public function logout()
{
    session()->flush();

    return redirect('/');
}
}