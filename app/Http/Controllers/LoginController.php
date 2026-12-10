<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function index()
    {
        return view('skm.login');
    }

    public function check(Request $request)
    {
        $validated = $request->validate([
            'nop' => ['required', 'string', 'max:30'],
        ], [
            'nop.required' => 'Silakan masukkan Nomor Objek Pajak.',
            'nop.max' => 'Nomor Objek Pajak terlalu panjang.',
        ]);

        // TODO: Verifikasi NOP melalui database resmi Bapenda.

        return back()
            ->withErrors([
                'nop' => 'Verifikasi NOP belum terhubung ke database Bapenda.',
            ])
            ->withInput($validated);
    }
}
