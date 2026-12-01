<?php

namespace Database\Seeders;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Models\Category;
use App\Models\Ticket;
use App\Models\TicketActivity;
use App\Models\User;
use Illuminate\Database\Seeder;

class TicketSeeder extends Seeder
{
    /**
     * Seed 25 active campus IT tickets and 1 soft-deleted ticket for trash testing.
     */
    public function run(): void
    {
        $admin = User::where('email', 'admin@kampus.test')->first();
        $categories = Category::pluck('id', 'slug');

        $tickets = [
            // 6 Baru
            [
                'title' => 'WiFi Gedung Rektorat lantai 2 sering terputus',
                'description' => 'Koneksi eduroam dan WiFi-Kampus di ruang administrasi lantai 2 terputus setiap 15 menit sejak pagi.',
                'category' => 'jaringan',
                'status' => TicketStatus::Baru,
                'priority' => TicketPriority::Tinggi,
                'reporter_name' => 'Rina Kusuma',
                'reporter_email' => 'rina.kusuma@kampus.test',
                'location' => 'Gedung Rektorat Lt. 2',
                'assignee_name' => null,
                'due_offset_hours' => -18,
                'created_offset_hours' => -30,
            ],
            [
                'title' => 'Akun sistem akademik mahasiswa terkunci',
                'description' => 'Tidak bisa login ke SIAKAD setelah mengganti kata sandi; muncul pesan akun ditangguhkan sementara.',
                'category' => 'akun',
                'status' => TicketStatus::Baru,
                'priority' => TicketPriority::Tinggi,
                'reporter_name' => 'Fajar Nugroho',
                'reporter_email' => 'fajar.nugroho@kampus.test',
                'location' => 'Fakultas Ekonomi R. 104',
                'assignee_name' => null,
                'due_offset_hours' => -6,
                'created_offset_hours' => -20,
            ],
            [
                'title' => 'Proyektor Ruang Kuliah A204 tidak menampilkan gambar',
                'description' => 'Kabel HDMI sudah terpasang ke laptop dosen tetapi proyektor tetap menampilkan pesan No Signal.',
                'category' => 'fasilitas-kelas',
                'status' => TicketStatus::Baru,
                'priority' => TicketPriority::Sedang,
                'reporter_name' => 'Dr. Hendra Wijaya',
                'reporter_email' => 'hendra.wijaya@kampus.test',
                'location' => 'Gedung Kuliah A R. 204',
                'assignee_name' => null,
                'due_offset_hours' => 24,
                'created_offset_hours' => -12,
            ],
            [
                'title' => 'Permintaan akses VPN untuk dosen peneliti',
                'description' => 'Membutuhkan akun VPN kampus agar dapat mengakses jurnal internal dan server riset dari luar jaringan.',
                'category' => 'jaringan',
                'status' => TicketStatus::Baru,
                'priority' => TicketPriority::Rendah,
                'reporter_name' => 'Prof. Sri Mulyani',
                'reporter_email' => 'sri.mulyani@kampus.test',
                'location' => 'Gedung Pascasarjana Lt. 3',
                'assignee_name' => null,
                'due_offset_hours' => 72,
                'created_offset_hours' => -8,
            ],
            [
                'title' => 'Error saat unggah nilai UTS pada portal dosen',
                'description' => 'File CSV nilai berformat UTF-8 gagal diunggah dengan kode galat 500 pada modul input nilai.',
                'category' => 'aplikasi',
                'status' => TicketStatus::Baru,
                'priority' => TicketPriority::Tinggi,
                'reporter_name' => 'Budi Santoso, M.Kom.',
                'reporter_email' => 'budi.santoso@kampus.test',
                'location' => 'Fakultas Ilmu Komputer',
                'assignee_name' => null,
                'due_offset_hours' => 12,
                'created_offset_hours' => -4,
            ],
            [
                'title' => 'Printer ruang tata usaha macet dan bergaris',
                'description' => 'Printer Epson L3210 mengalami paper jam berulang dan hasil cetak dokumen surat keterangan bergaris.',
                'category' => 'perangkat-keras',
                'status' => TicketStatus::Baru,
                'priority' => TicketPriority::Sedang,
                'reporter_name' => 'Dewi Lestari',
                'reporter_email' => 'dewi.lestari@kampus.test',
                'location' => 'TU Fakultas Teknik',
                'assignee_name' => null,
                'due_offset_hours' => 36,
                'created_offset_hours' => -2,
            ],

            // 6 Diproses
            [
                'title' => 'Komputer dosen berjalan sangat lambat',
                'description' => 'PC di ruang kerja dosen membutuhkan waktu hampir 10 menit untuk booting dan sering hang saat membuka browser.',
                'category' => 'perangkat-keras',
                'status' => TicketStatus::Diproses,
                'priority' => TicketPriority::Tinggi,
                'reporter_name' => 'Dr. Ahmad Fauzi',
                'reporter_email' => 'ahmad.fauzi@kampus.test',
                'location' => 'Gedung Rektorat Lt. 3',
                'assignee_name' => 'Rizky Pratama',
                'due_offset_hours' => -14,
                'created_offset_hours' => -48,
            ],
            [
                'title' => 'Port LAN Lab Komputer 2 tidak mendapat IP DHCP',
                'description' => 'Sebanyak 8 unit PC di baris belakang Lab Komputer 2 berstatus Unidentified Network.',
                'category' => 'jaringan',
                'status' => TicketStatus::Diproses,
                'priority' => TicketPriority::Tinggi,
                'reporter_name' => 'Andi Setiawan',
                'reporter_email' => 'andi.setiawan@kampus.test',
                'location' => 'Lab Komputer Terpadu 2',
                'assignee_name' => 'Administrator Helpdesk',
                'due_offset_hours' => -10,
                'created_offset_hours' => -44,
            ],
            [
                'title' => 'Sinkronisasi presensi fingerprint ke sistem SDM tertunda',
                'description' => 'Data absensi mesin fingerprint gedung B belum masuk ke rekap harian sejak kemarin sore.',
                'category' => 'aplikasi',
                'status' => TicketStatus::Diproses,
                'priority' => TicketPriority::Sedang,
                'reporter_name' => 'Nadia Putri',
                'reporter_email' => 'nadia.putri@kampus.test',
                'location' => 'Bagian Kepegawaian Gedung B',
                'assignee_name' => 'Dina Kartika',
                'due_offset_hours' => 18,
                'created_offset_hours' => -38,
            ],
            [
                'title' => 'Mikrofon nirkabel Auditorium Utama berdengung',
                'description' => 'Dua unit mikrofon handheld mengalami interferensi audio saat gladi bersih seminar nasional.',
                'category' => 'fasilitas-kelas',
                'status' => TicketStatus::Diproses,
                'priority' => TicketPriority::Tinggi,
                'reporter_name' => 'Panitia Seminar Kampus',
                'reporter_email' => 'kemahasiswaan@kampus.test',
                'location' => 'Auditorium Utama',
                'assignee_name' => 'Rizky Pratama',
                'due_offset_hours' => 6,
                'created_offset_hours' => -28,
            ],
            [
                'title' => 'Aktivasi email institusi untuk mahasiswa baru angkatan 2026',
                'description' => 'Daftar 12 mahasiswa pindahan belum menerima email aktivasi domain kampus.',
                'category' => 'akun',
                'status' => TicketStatus::Diproses,
                'priority' => TicketPriority::Sedang,
                'reporter_name' => 'Bagian Akademik',
                'reporter_email' => 'akademik@kampus.test',
                'location' => 'Loket Layanan Akademik',
                'assignee_name' => 'Administrator Helpdesk',
                'due_offset_hours' => 48,
                'created_offset_hours' => -24,
            ],
            [
                'title' => 'Permintaan instalasi software statistik di Lab Riset',
                'description' => 'Mohon bantuan instalasi dan aktivasi lisensi kampus SPSS serta RStudio pada 15 komputer lab.',
                'category' => 'aplikasi',
                'status' => TicketStatus::Diproses,
                'priority' => TicketPriority::Rendah,
                'reporter_name' => 'Siti Rahmawati',
                'reporter_email' => 'siti.rahma@kampus.test',
                'location' => 'Lab Riset Ekonomi',
                'assignee_name' => 'Dina Kartika',
                'due_offset_hours' => 96,
                'created_offset_hours' => -16,
            ],

            // 6 Menunggu
            [
                'title' => 'Layar monitor PC registrasi perpustakaan berkedip',
                'description' => 'Monitor LG 24 inci di meja sirkulasi sering mati sesaat; menunggu unit pengganti dari gudang TI.',
                'category' => 'perangkat-keras',
                'status' => TicketStatus::Menunggu,
                'priority' => TicketPriority::Sedang,
                'reporter_name' => 'Petugas Perpustakaan',
                'reporter_email' => 'perpus@kampus.test',
                'location' => 'Perpustakaan Pusat Lt. 1',
                'assignee_name' => 'Rizky Pratama',
                'due_offset_hours' => -24,
                'created_offset_hours' => -72,
            ],
            [
                'title' => 'Integrasi SSO e-Learning dengan akun Microsoft 365',
                'description' => 'Menunggu konfirmasi metadata SAML dari vendor e-Learning sebelum diterapkan ke server produksi.',
                'category' => 'aplikasi',
                'status' => TicketStatus::Menunggu,
                'priority' => TicketPriority::Tinggi,
                'reporter_name' => 'Tim PJJ Kampus',
                'reporter_email' => 'pjj@kampus.test',
                'location' => 'Unit Pusat Data',
                'assignee_name' => 'Administrator Helpdesk',
                'due_offset_hours' => -12,
                'created_offset_hours' => -66,
            ],
            [
                'title' => 'Penggantian lampu proyektor Ruang Seminar B301',
                'description' => 'Indikator lamp menyala merah dan proyektor otomatis mati setelah 5 menit; menunggu suku cadang.',
                'category' => 'fasilitas-kelas',
                'status' => TicketStatus::Menunggu,
                'priority' => TicketPriority::Sedang,
                'reporter_name' => 'Koordinator Ruang B',
                'reporter_email' => 'sarpras@kampus.test',
                'location' => 'Gedung Kuliah B R. 301',
                'assignee_name' => 'Dina Kartika',
                'due_offset_hours' => -4,
                'created_offset_hours' => -60,
            ],
            [
                'title' => 'Reset MFA akun Google Workspace staf keuangan',
                'description' => 'Menunggu verifikasi surat tugas atau konfirmasi atasan langsung karena ponsel lama hilang.',
                'category' => 'akun',
                'status' => TicketStatus::Menunggu,
                'priority' => TicketPriority::Tinggi,
                'reporter_name' => 'Yusuf Maulana',
                'reporter_email' => 'yusuf.maulana@kampus.test',
                'location' => 'Biro Keuangan Lt. 1',
                'assignee_name' => 'Administrator Helpdesk',
                'due_offset_hours' => 16,
                'created_offset_hours' => -54,
            ],
            [
                'title' => 'Penarikan titik akses jaringan baru di Kantin Digital',
                'description' => 'Menunggu jadwal pemasangan kabel UTP oleh teknisi gedung sebelum konfigurasi access point.',
                'category' => 'jaringan',
                'status' => TicketStatus::Menunggu,
                'priority' => TicketPriority::Rendah,
                'reporter_name' => 'Pengelola Gedung',
                'reporter_email' => 'umum@kampus.test',
                'location' => 'Area Kantin Digital',
                'assignee_name' => 'Rizky Pratama',
                'due_offset_hours' => 120,
                'created_offset_hours' => -50,
            ],
            [
                'title' => 'Permohonan peminjaman perangkat konferensi video',
                'description' => 'Meminjam kamera webcam wide-angle dan speakerphone untuk rapat akreditasi minggu depan.',
                'category' => 'lainnya',
                'status' => TicketStatus::Menunggu,
                'priority' => TicketPriority::Tinggi,
                'reporter_name' => 'Tim Akreditasi Prodi TI',
                'reporter_email' => 'prodi.ti@kampus.test',
                'location' => 'Ruang Rapat Dekanat',
                'assignee_name' => 'Dina Kartika',
                'due_offset_hours' => 30,
                'created_offset_hours' => -40,
            ],

            // 7 Selesai
            [
                'title' => 'Perbaikan konektivitas WiFi Ruang Baca Perpustakaan',
                'description' => 'Access point lantai 2 tidak memancarkan SSID kampus setelah pemadaman listrik lokal.',
                'category' => 'jaringan',
                'status' => TicketStatus::Selesai,
                'priority' => TicketPriority::Tinggi,
                'reporter_name' => 'Hana Pertiwi',
                'reporter_email' => 'hana.pertiwi@kampus.test',
                'location' => 'Perpustakaan Pusat Lt. 2',
                'assignee_name' => 'Rizky Pratama',
                'due_offset_hours' => -36,
                'created_offset_hours' => -96,
                'resolved_offset_hours' => -40,
            ],
            [
                'title' => 'Reset kata sandi portal kepegawaian dosen',
                'description' => 'Akun dosen tidak dapat mengakses slip gaji dan rekap BKD karena lupa kata sandi.',
                'category' => 'akun',
                'status' => TicketStatus::Selesai,
                'priority' => TicketPriority::Sedang,
                'reporter_name' => 'Ir. Bambang Supriyadi',
                'reporter_email' => 'bambang.s@kampus.test',
                'location' => 'Fakultas Pertanian',
                'assignee_name' => 'Administrator Helpdesk',
                'due_offset_hours' => -48,
                'created_offset_hours' => -110,
                'resolved_offset_hours' => -60,
            ],
            [
                'title' => 'Pembaruan sertifikat SSL situs repositori skripsi',
                'description' => 'Browser menampilkan peringatan sertifikat kedaluwarsa saat mahasiswa mengunduh tugas akhir.',
                'category' => 'aplikasi',
                'status' => TicketStatus::Selesai,
                'priority' => TicketPriority::Tinggi,
                'reporter_name' => 'Unit Perpustakaan Digital',
                'reporter_email' => 'repo@kampus.test',
                'location' => 'Server Repositori',
                'assignee_name' => 'Administrator Helpdesk',
                'due_offset_hours' => -60,
                'created_offset_hours' => -120,
                'resolved_offset_hours' => -72,
            ],
            [
                'title' => 'Penggantian keyboard rusak pada PC Lab Bahasa',
                'description' => 'Beberapa tombol pada meja nomor 14 tidak merespons saat ujian listening berlangsung.',
                'category' => 'perangkat-keras',
                'status' => TicketStatus::Selesai,
                'priority' => TicketPriority::Rendah,
                'reporter_name' => 'Laboran Bahasa',
                'reporter_email' => 'lab.bahasa@kampus.test',
                'location' => 'Lab Bahasa Gedung C',
                'assignee_name' => 'Dina Kartika',
                'due_offset_hours' => -72,
                'created_offset_hours' => -140,
                'resolved_offset_hours' => -84,
            ],
            [
                'title' => 'Kalibrasi smartboard Ruang Kuliah C102',
                'description' => 'Sentuhan stylus pada papan tulis interaktif meleset sekitar 3 cm dari posisi kursor.',
                'category' => 'fasilitas-kelas',
                'status' => TicketStatus::Selesai,
                'priority' => TicketPriority::Sedang,
                'reporter_name' => 'Dr. Ratna Sari',
                'reporter_email' => 'ratna.sari@kampus.test',
                'location' => 'Gedung Kuliah C R. 102',
                'assignee_name' => 'Rizky Pratama',
                'due_offset_hours' => -80,
                'created_offset_hours' => -150,
                'resolved_offset_hours' => -90,
            ],
            [
                'title' => 'Pembersihan cache server e-Journal setelah migrasi',
                'description' => 'Halaman indeks jurnal fakultas masih menampilkan tautan lama setelah pemindahan domain.',
                'category' => 'aplikasi',
                'status' => TicketStatus::Selesai,
                'priority' => TicketPriority::Sedang,
                'reporter_name' => 'Editor Jurnal Kampus',
                'reporter_email' => 'ejournal@kampus.test',
                'location' => 'LPPM Kampus',
                'assignee_name' => 'Administrator Helpdesk',
                'due_offset_hours' => -90,
                'created_offset_hours' => -168,
                'resolved_offset_hours' => -100,
            ],
            [
                'title' => 'Bantuan teknis setup live streaming wisuda',
                'description' => 'Pengujian encoder OBS dan koneksi uplink khusus untuk siaran langsung upacara wisuda.',
                'category' => 'lainnya',
                'status' => TicketStatus::Selesai,
                'priority' => TicketPriority::Tinggi,
                'reporter_name' => 'Humas Kampus',
                'reporter_email' => 'humas@kampus.test',
                'location' => 'Graha Kampus',
                'assignee_name' => 'Administrator Helpdesk',
                'due_offset_hours' => -100,
                'created_offset_hours' => -192,
                'resolved_offset_hours' => -120,
            ],
        ];

        $baseTime = now();

        foreach ($tickets as $item) {
            $createdAt = $baseTime->copy()->addHours($item['created_offset_hours']);
            $dueAt = $baseTime->copy()->addHours($item['due_offset_hours']);
            $resolvedAt = isset($item['resolved_offset_hours'])
                ? $baseTime->copy()->addHours($item['resolved_offset_hours'])
                : null;

            $ticket = Ticket::create([
                'title' => $item['title'],
                'description' => $item['description'],
                'category_id' => $categories[$item['category']],
                'status' => $item['status'],
                'priority' => $item['priority'],
                'reporter_name' => $item['reporter_name'],
                'reporter_email' => $item['reporter_email'],
                'location' => $item['location'],
                'assignee_name' => $item['assignee_name'],
                'created_by' => $admin?->id,
                'due_at' => $dueAt,
                'resolved_at' => $resolvedAt,
            ]);

            $ticket->forceFill([
                'created_at' => $createdAt,
                'updated_at' => $resolvedAt ?? $createdAt,
            ])->saveQuietly();

            TicketActivity::create([
                'ticket_id' => $ticket->id,
                'user_id' => $admin?->id,
                'type' => 'created',
                'description' => "Tiket {$ticket->code} dibuat oleh {$ticket->reporter_name}.",
                'meta' => [
                    'status' => $ticket->status->value,
                    'priority' => $ticket->priority->value,
                ],
            ]);

            if ($ticket->status !== TicketStatus::Baru) {
                TicketActivity::create([
                    'ticket_id' => $ticket->id,
                    'user_id' => $admin?->id,
                    'type' => 'status_changed',
                    'description' => "Status tiket diperbarui menjadi {$ticket->status->label()}.",
                    'meta' => [
                        'from' => TicketStatus::Baru->value,
                        'to' => $ticket->status->value,
                    ],
                ]);
            }

            if ($ticket->status === TicketStatus::Selesai) {
                TicketActivity::create([
                    'ticket_id' => $ticket->id,
                    'user_id' => $admin?->id,
                    'type' => 'note',
                    'description' => 'Penanganan selesai dan telah dikonfirmasi oleh pelapor.',
                    'meta' => null,
                ]);
            }
        }

        // 1 soft-deleted ticket for Trash testing
        $trashedTicket = Ticket::create([
            'title' => 'DivLearning Kampus Tidak bisa diakses',
            'description' => 'Laporan duplikat terkait akses portal DivLearning Kampus yang sudah ditangani pada tiket utama.',
            'category_id' => $categories['jaringan'],
            'status' => TicketStatus::Baru,
            'priority' => TicketPriority::Sedang,
            'reporter_name' => 'Salman',
            'reporter_email' => 'salman@kampus.test',
            'location' => 'Undipa',
            'assignee_name' => null,
            'created_by' => $admin?->id,
            'due_at' => $baseTime->copy()->addDays(2),
        ]);

        TicketActivity::create([
            'ticket_id' => $trashedTicket->id,
            'user_id' => $admin?->id,
            'type' => 'created',
            'description' => "Tiket {$trashedTicket->code} dibuat oleh Salman.",
            'meta' => [
                'status' => TicketStatus::Baru->value,
                'priority' => TicketPriority::Sedang->value,
            ],
        ]);

        $trashedTicket->delete();

        TicketActivity::create([
            'ticket_id' => $trashedTicket->id,
            'user_id' => $admin?->id,
            'type' => 'deleted',
            'description' => "Tiket {$trashedTicket->code} dipindahkan ke tempat sampah.",
            'meta' => null,
        ]);
    }
}
