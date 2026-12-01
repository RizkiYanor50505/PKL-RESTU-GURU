<?php

namespace Database\Seeders;

use App\Models\AutoReply;
use Illuminate\Database\Seeder;

class ChatbotWaAutoReplySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rules = [
            // 1. EXACT (Sama Persis) - Cocok untuk angka menu / kata kunci presisi
            [
                'keyword' => 'menu',
                'match_type' => 'exact',
                'reply_type' => 'text',
                'reply_text' => "Halo {nama}! Selamat datang di Layanan Otomatis Kami.\n\nSilakan pilih menu informasi berikut:\n1. Syarat & Ketentuan Berkas\n2. Jadwal & Jam Pelayanan\n3. Lokasi Kantor\n\nKetik angka atau kata kunci di atas untuk membaca info lebih lanjut.",
                'is_active' => true,
            ],
            [
                'keyword' => '1',
                'match_type' => 'exact',
                'reply_type' => 'text',
                'reply_text' => "Halo {nama}, berikut adalah Syarat & Ketentuan Berkas:\n1. Kartu Identitas (KTP/KTM/Kartu Pelajar)\n2. Surat Pengantar Resmi\n3. Formulir Pendaftaran lengkap\n\nKetik *menu* untuk kembali ke menu utama.",
                'is_active' => true,
            ],
            [
                'keyword' => '2',
                'match_type' => 'exact',
                'reply_type' => 'text',
                'reply_text' => "Halo {nama}! Jam operasional layanan kami:\n- Senin - Jumat: 08.00 s/d 16.00 WITA\n- Sabtu, Minggu & Tanggal Merah: Libur\n\nKetik *menu* untuk informasi lainnya.",
                'is_active' => true,
            ],
            [
                'keyword' => '3',
                'match_type' => 'exact',
                'reply_type' => 'text',
                'reply_text' => "Halo {nama}! Kantor kami beralamat di:\nJl. Ahmad Yani No. 12, Lantai 2, Ruang Administrasi.\n\nKetik *menu* untuk kembali.",
                'is_active' => true,
            ],

            // 2. CONTAINS (Mengandung Kata Ini) - Cocok untuk pertanyaan bebas pelanggan
            [
                'keyword' => 'jadwal',
                'match_type' => 'contains',
                'reply_type' => 'text',
                'reply_text' => "Halo {nama}! Jam operasional layanan kami:\n- Senin - Jumat: 08.00 s/d 16.00 WITA\n- Sabtu, Minggu & Tanggal Merah: Libur\n\nKetik *menu* untuk informasi lainnya.",
                'is_active' => true,
            ],
            [
                'keyword' => 'biaya',
                'match_type' => 'contains',
                'reply_type' => 'text',
                'reply_text' => 'Halo {nama}! Seluruh layanan administrasi dan konsultasi informasi ini tidak dipungut biaya (GRATIS). Silakan ketik *menu* untuk membaca syarat berkas.',
                'is_active' => true,
            ],
            [
                'keyword' => 'info',
                'match_type' => 'contains',
                'reply_type' => 'text',
                'reply_text' => 'Halo {nama}! Untuk panduan lengkap layanan, Anda bisa mengetik kata *menu* atau langsung bertanya kepada admin kami.',
                'is_active' => true,
            ],

            // 3. STARTS_WITH (Diawali Kata Ini) - Cocok untuk awalan salam atau perintah khusus
            [
                'keyword' => 'halo',
                'match_type' => 'starts_with',
                'reply_type' => 'text',
                'reply_text' => 'Halo {nama}! Senang bisa menyapa Anda. Ada yang bisa kami bantu? Ketik *menu* untuk melihat daftar informasi otomatis kami.',
                'is_active' => true,
            ],
            [
                'keyword' => 'assalamu',
                'match_type' => 'starts_with',
                'reply_type' => 'text',
                'reply_text' => "Wa'alaikumsalam warahmatullahi wabarakatuh {nama}. Selamat datang di layanan WhatsApp kami. Ketik *menu* untuk melihat panduan layanan.",
                'is_active' => true,
            ],
            [
                'keyword' => 'tanya',
                'match_type' => 'starts_with',
                'reply_type' => 'text',
                'reply_text' => 'Terima kasih {nama}! Pertanyaan Anda telah masuk ke antrean pesan kami. Petugas admin kami akan segera merespon saat jam kerja aktif.',
                'is_active' => true,
            ],
        ];

        foreach ($rules as $rule) {
            AutoReply::updateOrCreate(
                [
                    'keyword' => $rule['keyword'],
                    'match_type' => $rule['match_type'],
                ],
                $rule
            );
        }
    }
}
