<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use App\Models\Produk;

class ChatbotController extends Controller
{
    /**
     * Send user message to Gemini API and return the response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function tanyaChatbot(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'pesan' => 'required|string|max:1000',
        ]);

        // 2. FITUR RATE LIMITER: Batasi 5 request per menit per IP User
        $ipUser = $request->ip();
        if (RateLimiter::tooManyAttempts('chatbot-gate:' . $ipUser, $perMinute = 5)) {
            $seconds = RateLimiter::availableIn('chatbot-gate:' . $ipUser);
            return response()->json([
                'jawaban' => "⚠️ Anda terlalu cepat mengirim pesan. Silakan coba lagi dalam {$seconds} detik."
            ], 429);
        }
        
        // Catat attempt jika belum melewati batas
        RateLimiter::hit('chatbot-gate:' . $ipUser, 60);

        $pesanUser = $request->input('pesan');
        $apiKey = config('services.gemini.key') ?? env('GEMINI_API_KEY');

        if (!$apiKey) {
            return response()->json([
                'jawaban' => 'Maaf, konfigurasi API Key Gemini tidak ditemukan di server. Silakan hubungi administrator.'
            ], 500);
        }

        // 3. FITUR CACHE: Buat kunci unik berdasarkan teks pertanyaan (huruf kecil semua)
        $stringBersih = Str::lower(trim($pesanUser));
        $cacheKey = 'bot_reply_' . md5($stringBersih);

        if (Cache::has($cacheKey)) {
            return response()->json([
                'jawaban' => Cache::get($cacheKey)
            ]);
        }

        try {
            // Ambil daftar produk aktif secara real-time dari database
            $daftarProduk = Produk::where('status', 'published')->get(['nama', 'harga', 'harga_diskon', 'stok', 'deskripsi']);
            
            $konteksProduk = "";
            if ($daftarProduk->isEmpty()) {
                $konteksProduk = "Saat ini tidak ada produk yang terdaftar di katalog toko.";
            } else {
                foreach ($daftarProduk as $produk) {
                    $hargaFinal = number_format($produk->harga_final, 0, ',', '.');
                    $statusStok = $produk->stok > 0 ? "Tersedia ({$produk->stok} pcs)" : "Stok Habis";
                    $konteksProduk .= "- {$produk->nama} | Harga: Rp {$hargaFinal} | Stok: {$statusStok} | Deskripsi: {$produk->deskripsi}\n";
                }
            }

            // 4. Memanggil API Gemini 3.1 Flash Lite menggunakan Laravel HTTP Client
            $response = Http::withHeaders([
                'Content-Type' => 'application/json'
            ])->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-3.1-flash-lite:generateContent?key={$apiKey}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $pesanUser]
                        ]
                    ]
                ],
                // Menambahkan instruksi agar bertindak sebagai Customer Service yang ramah dari DefaCraftStore
                'systemInstruction' => [
                    'parts' => [
                        ['text' => 'Kamu adalah Customer Service (CS) AI yang ramah, sopan, dan profesional dari DefaCraftStore. ' .
                                 'DefaCraftStore adalah Dunia Blind Box & Figure Impianmu. Kami menyediakan berbagai kejutan seru dari seri Bunny, Nanci, Hirono, dan Action Figure karakter favoritmu untuk melengkapi ruang estetikmu. ' .
                                 'Jawab pertanyaan pelanggan dengan singkat, jelas, sopan, dan menggunakan bahasa Indonesia yang santun. ' .
                                 'Kamu HANYA boleh menjawab pertanyaan yang berkaitan dengan DefaCraftStore, produk kami, pemesanan, pengiriman, dan layanan pelanggan kami. ' .
                                 'Berikut adalah daftar produk yang tersedia di toko kami saat ini secara real-time dari database. Gunakan data ini untuk menjawab pertanyaan terkait harga, stok, ketersediaan, atau deskripsi produk dengan akurat:\n' .
                                 $konteksProduk . "\n" .
                                 'Jika pelanggan menanyakan produk yang tidak ada di daftar di atas atau stoknya 0, katakan dengan sopan bahwa produk tersebut sedang kosong atau belum tersedia di toko kami. ' .
                                 'Jika pelanggan bertanya di luar topik atau scope tersebut (seperti siapa presiden pertama Indonesia, matematika, atau pengetahuan umum lainnya), tolaklah dengan sangat sopan dan arahkan mereka untuk fokus mencari informasi tentang produk, pemesanan, atau layanan DefaCraftStore. ' .
                                 'Jika pelanggan bertanya tentang cara pemesanan, pengembalian barang, atau pengiriman, arahkan mereka dengan sopan untuk melihat halaman bantuan yang relevan atau menu navigasi di web kami.']
                    ]
                ],
                // Mengatur konfigurasi generasi teks agar jawabannya ramah dan terkontrol
                'generationConfig' => [
                    'temperature' => 0.7,
                    'maxOutputTokens' => 800,
                ]
            ]);

            // 5. Menangani respon
            if ($response->successful()) {
                $hasil = $response->json();
                
                // Pastikan struktur respon valid
                if (isset($hasil['candidates'][0]['content']['parts'][0]['text'])) {
                    $jawabanAI = $hasil['candidates'][0]['content']['parts'][0]['text'];
                    
                    // Simpan ke cache selama 3 jam (180 menit) hanya jika respon sukses
                    Cache::put($cacheKey, $jawabanAI, now()->addMinutes(180));
                    
                    return response()->json(['jawaban' => $jawabanAI]);
                }
                
                Log::error('Struktur respon Gemini API tidak sesuai:', (array)$hasil);
                return response()->json([
                    'jawaban' => 'Maaf, saya tidak dapat memahami jawaban dari sistem AI saat ini. Silakan coba sesaat lagi.'
                ], 500);
            }

            Log::error('Gagal memanggil Gemini API. Status: ' . $response->status() . ' | Respon: ' . $response->body());
            return response()->json([
                'jawaban' => 'Maaf, sepertinya server AI sedang sibuk. Silakan coba kirim pesan Anda kembali.'
            ], 500);

        } catch (\Exception $e) {
            Log::error('Terjadi error pada ChatbotController: ' . $e->getMessage());
            return response()->json([
                'jawaban' => 'Terjadi kesalahan sistem saat menghubungi Customer Service AI. Silakan coba lagi nanti.'
            ], 500);
        }
    }
}
