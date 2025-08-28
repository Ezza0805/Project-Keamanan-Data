<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use illuminate\Support\Facades\Storage;

class RSAcontroller extends Controller
{
    protected $privateKey;
    protected $publicKey;

    public function __construct()
    {
        $this->privateKey = Storage::get('keys/private.pem'); //get('keys/private.pem')
        $this->publicKey = Storage::get('keys/publik.pem'); //get('keys/publik.pem')
    }

    public function encrypt(Request $request)
    {
        $data = $request->input('data');
        openssl_public_encrypt($data, $encrypted, $this->publicKey);
        $encoded = base64_encode($encrypted);

        return response()->json(['encrypted' => $encoded]);
    }

    public function decrypt(Request $request)
    {
        $encrpyted = base64_decode($request->input('encrypted'));
        openssl_private_decrypt($encrpyted, $decrypted, $this->privateKey);

        return response()->json(['decrypted'=> $decrypted]);
    }
}
