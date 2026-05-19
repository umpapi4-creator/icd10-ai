<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use App\Models\Icd10;
use App\Models\Icd9;

/*
|--------------------------------------------------------------------------
| AUTH SEDERHANA
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    if (session()->has('login')) {
        return redirect()->route('dashboard');
    }

    return redirect()->route('login');
});

Route::get('/login', function () {
    if (session()->has('login')) {
        return redirect()->route('dashboard');
    }

    return view('auth.login');
})->name('login');

Route::post('/login', function (Request $request) {
    $request->validate([
        'username' => 'required',
        'password' => 'required',
    ]);

    /*
    |--------------------------------------------------------------------------
    | AKUN LOGIN SEMENTARA
    |--------------------------------------------------------------------------
    | Username : admin
    | Password : admin123
    |--------------------------------------------------------------------------
    */

    if ($request->username === 'admin' && $request->password === 'admin123') {
        session([
            'login' => true,
            'username' => $request->username,
            'name' => 'Administrator',
        ]);

        return redirect()->route('dashboard');
    }

    return back()->with('error', 'Username atau password salah.')->withInput();
})->name('login.process');

Route::post('/logout', function () {
    session()->flush();

    return redirect()->route('login')->with('success', 'Berhasil logout.');
})->name('logout');


/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    if (!session()->has('login')) {
        return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
    }

    return view('dashboard');
})->name('dashboard');


/*
|--------------------------------------------------------------------------
| ICD-10 CHATBOT
|--------------------------------------------------------------------------
*/

Route::get('/icd10', function () {
    if (!session()->has('login')) {
        return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
    }

    return view('icd10_chatbot');
})->name('icd10.chatbot');

Route::get('/icd10/chatbot', function () {
    if (!session()->has('login')) {
        return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
    }

    return view('icd10_chatbot');
});


/*
|--------------------------------------------------------------------------
| CHAT AI ICD-10
|--------------------------------------------------------------------------
*/

Route::post('/icd10/chat', function (Request $request) {
    if (!session()->has('login')) {
        return response()->json([
            'reply_html' => 'Silakan login terlebih dahulu.'
        ], 401);
    }

    $q = trim($request->input('q', ''));

    /*
    |--------------------------------------------------------------------------
    | VALIDASI INPUT KOSONG
    |--------------------------------------------------------------------------
    */

    if ($q === '') {
        return response()->json([
            'reply_html' =>
            'Peringatan:<br>' .
                '- Diagnosis harus diisi atau perlu diperjelas.<br><br>' .
                'Keterangan Sistem:<br>' .
                '- Sistem menampilkan peringatan bahwa diagnosis harus diisi atau perlu diperjelas.'
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | NORMALISASI INPUT
    |--------------------------------------------------------------------------
    */

    $cleanInput = strtolower(preg_replace('/\s+/', ' ', $q));
    $upperInput = strtoupper(trim($q));
    $wordCount = str_word_count($cleanInput);

    /*
    |--------------------------------------------------------------------------
    | DETEKSI INPUT KODE ICD-10
    |--------------------------------------------------------------------------
    | Contoh kode ICD-10:
    | A90
    | I10
    | E11.9
    | J18.9
    | R50.9
    |--------------------------------------------------------------------------
    */

    $isIcdCodeInput = preg_match('/^[A-Z][0-9]{2}(\.[0-9A-Z]{1,2})?$/i', $upperInput);

    /*
    |--------------------------------------------------------------------------
    | DETEKSI INPUT TIDAK JELAS
    |--------------------------------------------------------------------------
    | Contoh input tidak jelas:
    | asdf
    | qwerty
    | xxx
    | ...
    | 12345
    | !!!
    | kata terlalu pendek seperti "aa", "zz"
    |--------------------------------------------------------------------------
    */

    $onlySymbolsOrNumbers = !preg_match('/[a-zA-Z]/', $q);
    $repeatedCharacters = preg_match('/^(.)\1{2,}$/', str_replace(' ', '', $cleanInput));
    $tooShortAndNotCode = (strlen($cleanInput) <= 2 && !$isIcdCodeInput);

    $unclearWords = [
        'asdf',
        'qwerty',
        'test',
        'tes',
        'coba',
        'xxx',
        'aaaa',
        'bbbb',
        'cccc',
        'zzz',
        'halo',
        'hai',
        'hello',
        'oke',
        'ok'
    ];

    $isUnclearWord = in_array($cleanInput, $unclearWords);

    $isUnclearInput = (!$isIcdCodeInput) && (
        $onlySymbolsOrNumbers ||
        $repeatedCharacters ||
        $tooShortAndNotCode ||
        $isUnclearWord
    );

    if ($isUnclearInput) {
        return response()->json([
            'reply_html' =>
            'Peringatan:<br>' .
                '- Diagnosis harus diisi atau perlu diperjelas.<br><br>' .
                'Keterangan Sistem:<br>' .
                '- Sistem menampilkan peringatan bahwa diagnosis harus diisi atau perlu diperjelas. Input yang diberikan belum cukup jelas untuk dianalisis sebagai diagnosis, gejala klinis, atau kode ICD-10.<br><br>' .
                'Catatan:<br>' .
                '- Silakan masukkan diagnosis yang lebih jelas, misalnya: dengue, hipertensi, diabetes melitus tipe 2, A90, I10, atau E11.9.'
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | DETEKSI INPUT SEDERHANA
    |--------------------------------------------------------------------------
    | Jika user hanya mengetik diagnosis pendek seperti:
    | dengue, hipertensi, diabetes melitus, asma, pneumonia
    | maka sistem tidak boleh membuat gejala klinis palsu.
    |--------------------------------------------------------------------------
    */

    $hasClinicalDetail = preg_match('/demam|nyeri|batuk|sesak|mual|muntah|diare|ruam|tekanan darah|td|nadi|suhu|rr|spo2|hasil|lab|pemeriksaan|keluhan|gejala|diagnosis utama|riwayat|pasien/i', $q);

    $isSimpleDiagnosisInput = ($wordCount <= 5 && !$hasClinicalDetail && !$isIcdCodeInput);

    /*
    |--------------------------------------------------------------------------
    | CEK DATABASE ICD-10 LOKAL TERLEBIH DAHULU
    |--------------------------------------------------------------------------
    */

    if ($isIcdCodeInput) {
        $icdMatches = Icd10::whereRaw('UPPER(code) = ?', [$upperInput])
            ->orWhere('code', 'like', "{$upperInput}%")
            ->limit(10)
            ->get();
    } else {
        $icdMatches = Icd10::where('code', 'like', "%{$q}%")
            ->orWhere('description', 'like', "%{$q}%")
            ->limit(10)
            ->get();
    }

    $databaseReference = '';

    if ($icdMatches->count() > 0) {
        $databaseReference .= "REFERENSI DATABASE ICD-10 LOKAL:\n";

        foreach ($icdMatches as $item) {
            $databaseReference .= "- {$item->code} : {$item->description}\n";
        }
    } else {
        $databaseReference .= "REFERENSI DATABASE ICD-10 LOKAL: Tidak ditemukan data yang cocok secara langsung.\n";
    }

    /*
    |--------------------------------------------------------------------------
    | PROMPT AI
    |--------------------------------------------------------------------------
    */

    $systemPrompt = '
Anda adalah AI Assistant Coding ICD-10 profesional untuk rumah sakit dan rekam medis elektronik.

TUGAS UTAMA:
Memberikan rekomendasi kode ICD-10 atau menjelaskan kode ICD-10 berdasarkan input user dan referensi database ICD-10 lokal jika tersedia.

ATURAN KETAT:
1. Jangan pernah menambahkan gejala, tanda vital, hasil pemeriksaan, diagnosis, komplikasi, atau kondisi klinis yang tidak ditulis oleh user.
2. Jangan mengarang data klinis pasien.
3. Jangan membuat daftar gejala klinis pasien jika user hanya menulis nama diagnosis atau kode ICD-10.
4. Jika input user berupa kode ICD-10, jelaskan arti kode tersebut, nama penyakitnya, pengertian singkat, kategori, kemungkinan gambaran umum penyakit, dan catatan coding.
5. Jika input user hanya berupa nama penyakit/diagnosis, jawab sebagai "Input Diagnosis", bukan "Gejala Klinis".
6. Jika user memberikan gejala lengkap, barulah tampilkan bagian "Gejala Klinis".
7. Jika data klinis belum cukup, tuliskan bahwa data belum cukup untuk memastikan diagnosis klinis.
8. Jika input tidak jelas, kosong, terlalu umum, atau tidak dapat dikenali sebagai diagnosis/gejala/kode ICD-10, berikan peringatan bahwa diagnosis harus diisi atau perlu diperjelas.
9. Fokus pada ICD-10, rekam medis, dan coding diagnosis.
10. Gunakan Bahasa Indonesia profesional, singkat, stabil, dan konsisten.
11. Prioritaskan kode dari referensi database ICD-10 lokal jika tersedia dan relevan.
12. Jawaban ini bersifat rekomendasi awal dan tetap perlu verifikasi dokter/koder.
13. Wajib selalu menampilkan bagian "Keterangan Sistem" pada setiap jawaban.
14. Keterangan Sistem harus menjelaskan alasan sistem memberikan kode tersebut dalam 1 sampai 3 kalimat singkat.
15. Keterangan Sistem harus cocok untuk dimasukkan ke kolom keterangan tabel pengujian.
16. Jika diagnosis masih umum/tidak spesifik, Keterangan Sistem harus menyebutkan informasi tambahan yang diperlukan.
17. Jangan menyatakan kode sebagai keputusan final mutlak. Gunakan istilah rekomendasi atau kode yang paling sesuai berdasarkan input.

POLA KETERANGAN SISTEM:
- Jika diagnosis jelas dan spesifik:
  "Sistem merekomendasikan [kode] karena diagnosis yang dimasukkan sudah spesifik mengarah pada [nama penyakit/kondisi]."

- Jika diagnosis belum spesifik:
  "Sistem merekomendasikan [kode], namun input masih bersifat umum sehingga diperlukan informasi tambahan seperti [lokasi/jenis/komplikasi/hasil pemeriksaan] agar kode lebih spesifik."

- Jika input berupa kode ICD-10:
  "Sistem menjelaskan kode [kode] berdasarkan referensi ICD-10 lokal dan menyesuaikannya dengan deskripsi diagnosis yang tersedia."

- Jika input tidak jelas:
  "Sistem menampilkan peringatan bahwa diagnosis harus diisi atau perlu diperjelas."

FORMAT JIKA INPUT BERUPA KODE ICD-10:
Kode ICD-10:
- [Kode yang ditulis user]

Nama Diagnosis/Penyakit:
- [Nama diagnosis berdasarkan database atau pengetahuan ICD-10]

Penjelasan Singkat:
- [Pengertian singkat penyakit/kondisi tersebut]

Kategori:
- [Kategori/kelompok penyakit jika dapat dijelaskan]

Gambaran Umum:
- [Gambaran umum penyakit, bukan data pasien]

Catatan Coding:
- [Catatan singkat untuk koder/rekam medis]

Keterangan Sistem:
- [Keterangan singkat yang menjelaskan arti kode dan alasan penjelasan kode tersebut]

Kesimpulan:
- Kode [kode] mengarah pada [nama penyakit/kondisi]

Catatan:
- Penjelasan ini bersifat informasi coding dan perlu disesuaikan dengan dokumentasi dokter.

FORMAT JIKA INPUT HANYA DIAGNOSIS PENDEK:
Input Diagnosis:
- [Diagnosis yang ditulis user]

Rekomendasi Kode ICD-10:
- [Diagnosis] → [Kode ICD-10]

Alasan:
- [Alasan singkat berdasarkan istilah diagnosis yang diberikan]

Keterangan Sistem:
- [Keterangan singkat seperti untuk tabel pengujian, jelaskan mengapa sistem memilih kode tersebut dan apakah perlu verifikasi tambahan]

Confidence Score:
- [0-100%]

Kesimpulan Akhir:
- Kode ICD-10 yang paling sesuai berdasarkan input adalah [Kode ICD-10]

Catatan:
- Input hanya berupa diagnosis/istilah penyakit, sehingga sistem tidak menilai gejala klinis atau tingkat keparahan.
- Perlu verifikasi dokter/koder.

FORMAT JIKA INPUT BERISI GEJALA/KASUS KLINIS:
Gejala Klinis:
- [Hanya gejala yang benar-benar ditulis user] → [Kode ICD jika relevan]

Diagnosis Utama:
- [Diagnosis utama] → [Kode ICD-10]
Alasan:
- [Alasan singkat berdasarkan data yang ditulis user]

Diagnosis Alternatif:
- [Alternatif jika memang relevan]
Alasan:
- [Alasan singkat]

Keterangan Sistem:
- [Keterangan singkat seperti untuk tabel pengujian, jelaskan dasar rekomendasi kode dan keterbatasan data jika ada]

Confidence Score:
- [0-100%]

Kesimpulan Akhir:
- [Ringkasan singkat berdasarkan input user]
- Dengan kode rekomendasi: [Kode ICD-10]

Catatan:
- Jawaban ini perlu verifikasi dari dokter/koder.

FORMAT JIKA INPUT TIDAK JELAS:
Peringatan:
- Diagnosis harus diisi atau perlu diperjelas.

Keterangan Sistem:
- Sistem menampilkan peringatan bahwa diagnosis harus diisi atau perlu diperjelas.

Catatan:
- Masukkan diagnosis, gejala klinis, atau kode ICD-10 yang lebih jelas.
';

    $userPrompt = "INPUT USER:\n{$q}\n\n";
    $userPrompt .= $databaseReference . "\n";

    if ($isIcdCodeInput) {
        $userPrompt .= "JENIS INPUT: Kode ICD-10.\n";
        $userPrompt .= "INSTRUKSI KHUSUS: Jelaskan kode ICD-10 yang dimasukkan user. Jangan membuat gejala klinis pasien. Jangan membuat diagnosis tambahan. Jika database lokal menemukan kode yang cocok, gunakan data tersebut sebagai rujukan utama. Wajib tambahkan bagian Keterangan Sistem yang menjelaskan arti kode tersebut secara singkat.\n";
    } elseif ($isSimpleDiagnosisInput) {
        $userPrompt .= "JENIS INPUT: Diagnosis pendek / istilah penyakit saja.\n";
        $userPrompt .= "INSTRUKSI KHUSUS: Jangan membuat bagian Gejala Klinis. Jangan menambahkan gejala seperti demam, nyeri otot, sakit kepala, ruam, atau gejala lain jika tidak ditulis oleh user. Wajib tambahkan bagian Keterangan Sistem yang cocok untuk kolom keterangan tabel pengujian.\n";
    } else {
        $userPrompt .= "JENIS INPUT: Kemungkinan berisi gejala atau kasus klinis.\n";
        $userPrompt .= "INSTRUKSI KHUSUS: Hanya gunakan gejala dan data klinis yang benar-benar ditulis oleh user. Wajib tambahkan bagian Keterangan Sistem yang menjelaskan dasar rekomendasi kode dan keterbatasan data bila ada.\n";
    }

    try {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('GEMINI_API_KEY'),
            'Content-Type'  => 'application/json',
        ])->timeout(60)
            ->post('https://api.desainia.my.id/v1/chat/completions', [
                'model' => 'gemini-2.5-flash-lite',
                'temperature' => 0.0,
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => $systemPrompt
                    ],
                    [
                        'role' => 'user',
                        'content' => $userPrompt
                    ]
                ]
            ]);

        if ($response->failed()) {
            return response()->json([
                'reply_html' =>
                '❌ API ERROR:<br><br>' .
                    nl2br(e($response->body()))
            ]);
        }

        $data = $response->json();

        $reply = $data['choices'][0]['message']['content']
            ?? 'AI tidak memberikan jawaban.';

        return response()->json([
            'reply_html' => nl2br(e($reply))
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'reply_html' =>
            '❌ ERROR:<br><br>' .
                e($e->getMessage())
        ]);
    }
})->name('icd10.chat');


/*
|--------------------------------------------------------------------------
| ICD-10 LIBRARY
|--------------------------------------------------------------------------
*/

Route::get('/icd10/library', function (Request $request) {
    if (!session()->has('login')) {
        return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
    }

    $keyword = $request->input('q');

    $data = Icd10::when($keyword, function ($query, $keyword) {
        $query->where('code', 'like', "%$keyword%")
            ->orWhere('description', 'like', "%$keyword%");
    })
        ->limit(200)
        ->get();

    return view('icd10_sidebar', compact('data', 'keyword'));
})->name('icd10.library');


/*
|--------------------------------------------------------------------------
| TENTANG SISTEM
|--------------------------------------------------------------------------
*/

Route::get('/tentang', function () {
    if (!session()->has('login')) {
        return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
    }

    return view('tentang');
})->name('tentang');
