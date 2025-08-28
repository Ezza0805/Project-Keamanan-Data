<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class RegisterController extends Controller
{
    public function showForm()
    {
        return view('register');
    }

    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'fullname' => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
        ]);

        // Hash password menggunakan SHA-512
        $hashedPassword = hash('sha512', $request->password);

        $config = [
            "private_key_bits" => 2048,
            "private_key_type" => OPENSSL_KEYTYPE_RSA,
            'config' => "C:/xampp/php/extras/ssl/openssl.cnf"
        ];

        // Generate keypair
        $res = openssl_pkey_new($config);

        // Export private key langsung format PKCS1 (RSA PRIVATE KEY)
        $privateKey = null;
        $exportSuccess = openssl_pkey_export($res, $privateKey, null, [
            'config' => "C:/xampp/php/extras/ssl/openssl.cnf"
        ]);

        if (!$exportSuccess) {
            dd('Gagal ekspor private key: ', openssl_error_string());
        }

        // Ambil public key
        $publicKeyDetails = openssl_pkey_get_details($res);
        $publicKey = $publicKeyDetails['key'];

        // Simpan ke database
        User::create([
            'name'        => $request->fullname,
            'email'       => $request->email,
            'password'    => $hashedPassword,
            'private_key' => $privateKey,  // langsung PKCS1 RSA PRIVATE KEY
            'public_key'  => $publicKey,
        ]);

        return response()->json(['message' => 'Registrasi berhasil!', 'redirect' => url('/Login-daftar')]);
    }
}