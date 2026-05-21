<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\PlayfairService;

class PlayfairController extends Controller
{
    protected $playfair;

    public function __construct(PlayfairService $playfair)
    {
        $this->playfair = $playfair;
    }

    // 1. Menampilkan Halaman Visualizer Utama (Standby Mode)
    public function index()
    {
        // Membuat matriks acak untuk efek animasi "Hacker" saat standby
        $alphabet = str_split('ABCDEFGHIJKLMNOPQRSTUVWXYZ');
        shuffle($alphabet);
        $matrix = [];
        for ($i = 0; $i < 5; $i++) {
            $matrix[] = array_slice($alphabet, $i * 5, 5);
        }

        $isStandby = true;
        return view('playfair', compact('matrix', 'isStandby'));
    }

    // 2. Memproses Enkripsi / Dekripsi
    public function process(Request $request)
    {
        $request->validate([
            'key' => 'required|string',
            'text_input' => 'required|string',
            'action' => 'required|in:encrypt,decrypt',
        ]);

        $key = $request->input('key');
        $textInput = $request->input('text_input');
        $action = $request->input('action');
        $isStandby = false;

        $matrix = $this->playfair->generateMatrix($key);
        $traceLog = $this->playfair->getTrace($textInput, $key, $action);

        if ($action === 'encrypt') {
            $preprocessed = $this->playfair->preprocess($textInput);
            $resultText = $this->playfair->encrypt($textInput, $key);
            $resultLabel = 'Ciphertext (Hasil Enkripsi)';

            $proofText = $this->playfair->decrypt($resultText, $key);
            $proofLabel = 'Dekripsi Kembali (Plaintext)';
            $verifyTraceLog = $this->playfair->getTrace($resultText, $key, 'decrypt');
        } else {
            $preprocessed = null;
            $resultText = $this->playfair->decrypt($textInput, $key);
            $resultLabel = 'Plaintext (Hasil Dekripsi)';

            $proofText = $this->playfair->encrypt($resultText, $key);
            $proofLabel = 'Enkripsi Kembali (Ciphertext)';
            $verifyTraceLog = $this->playfair->getTrace($resultText, $key, 'encrypt');
        }

        // Ubah Log menjadi JSON agar bisa dibaca oleh JavaScript untuk animasi
        $traceLogJson = json_encode($traceLog);
        $verifyTraceLogJson = json_encode($verifyTraceLog);

        return view('playfair', compact(
            'matrix',
            'resultText',
            'preprocessed',
            'key',
            'textInput',
            'action',
            'resultLabel',
            'proofText',
            'proofLabel',
            'traceLogJson',
            'verifyTraceLogJson',
            'isStandby'
        ));
    }

    // 3. Menampilkan Halaman Teori Algoritma
    public function about()
    {
        return view('about');
    }

    // 4. Menampilkan Halaman Kalkulasi Matematis
    public function math()
    {
        return view('math');
    }
}
