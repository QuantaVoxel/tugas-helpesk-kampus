<?php

namespace Tests\Feature;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Models\Category;
use App\Models\Ticket;
use App\Models\TicketActivity;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Pagination\LengthAwarePaginator;
use Tests\TestCase;

class FrontendComponentsAndViewsTest extends TestCase
{
    public function test_login_view_renders_expected_copy_fields_and_demo_account(): void
    {
        $view = $this->view('auth.login');

        $view->assertSee('Helpdesk Kampus');
        $view->assertSee('LAYANAN TI TERPADU');
        $view->assertSee('Kelola kendala teknologi dengan lebih cepat dan terukur.');
        $view->assertSee('24/7');
        $view->assertSee('Pencatatan laporan');
        $view->assertSee('SELAMAT DATANG');
        $view->assertSee('Masuk ke ruang petugas');
        $view->assertSee('Alamat email');
        $view->assertSee('Kata sandi');
        $view->assertSee('Ingat saya pada perangkat ini');
        $view->assertSee('Masuk ke Dashboard');
        $view->assertSee('Akun demo: admin@kampus.test');
        $view->assertSee('name="email"', false);
        $view->assertSee('name="password"', false);
        $view->assertSee('name="remember"', false);
        $view->assertSee('data-loading-submit="Memproses..."', false);
        $view->assertSee('login-fade-up', false);
        $view->assertSee('login-ring-outer', false);
        $view->assertSee('login-cta-btn', false);
    }

    public function test_login_view_displays_inline_validation_errors(): void
    {
        $view = $this->withViewErrors(['email' => 'Email atau kata sandi tidak valid.'])
            ->view('auth.login');

        $view->assertSee('Email atau kata sandi tidak valid.');
        $view->assertSee('aria-invalid="true"', false);
        $view->assertSee('login-shake', false);
    }

    public function test_app_layout_renders_sidebar_topbar_user_info_and_modal(): void
    {
        $user = new User([
            'name' => 'Administrator Helpdesk',
            'email' => 'admin@kampus.test',
        ]);
        $user->setAttribute('role_label', 'Petugas Helpdesk');
        $this->be($user);

        $html = view('layouts.app')->render();

        $this->assertStringContainsString('Helpdesk', $html);
        $this->assertStringContainsString('KAMPUS DIGITAL', $html);
        $this->assertStringContainsString('Dashboard', $html);
        $this->assertStringContainsString('Semua Tiket', $html);
        $this->assertStringContainsString('Buat Tiket', $html);
        $this->assertStringContainsString('Tempat Sampah', $html);
        $this->assertStringContainsString('Pusat Layanan TI', $html);
        $this->assertStringContainsString('Senin-Jumat', $html);
        $this->assertStringContainsString('SISTEM LAYANAN TI', $html);
        $this->assertStringContainsString('Tiket Baru', $html);
        $this->assertStringContainsString('Administrator Helpdesk', $html);
        $this->assertStringContainsString('Petugas Helpdesk', $html);
        $this->assertStringContainsString('Keluar', $html);
        $this->assertStringContainsString('data-sidebar-toggle', $html);
        $this->assertStringContainsString('id="confirm-modal"', $html);
    }

    public function test_status_badge_renders_all_statuses_and_fallback(): void
    {
        $this->blade('<x-status-badge status="baru" />')
            ->assertSee('Baru')
            ->assertSee('bg-blue-50', false);

        $this->blade('<x-status-badge status="diproses" />')
            ->assertSee('Diproses')
            ->assertSee('bg-amber-50', false);

        $this->blade('<x-status-badge status="menunggu" />')
            ->assertSee('Menunggu')
            ->assertSee('bg-purple-50', false);

        $this->blade('<x-status-badge status="selesai" />')
            ->assertSee('Selesai')
            ->assertSee('bg-emerald-50', false);

        $this->blade('<x-status-badge status="custom" />')
            ->assertSee('Custom')
            ->assertSee('bg-slate-100', false);

        $this->blade('<x-status-badge :status="$status" />', ['status' => TicketStatus::Baru])
            ->assertSee('Baru')
            ->assertSee('bg-blue-50', false);
    }

    public function test_priority_badge_renders_all_priorities(): void
    {
        $this->blade('<x-priority-badge priority="rendah" />')
            ->assertSee('Rendah')
            ->assertSee('bg-slate-100', false);

        $this->blade('<x-priority-badge priority="sedang" />')
            ->assertSee('Sedang')
            ->assertSee('bg-orange-50', false);

        $this->blade('<x-priority-badge priority="tinggi" />')
            ->assertSee('Tinggi')
            ->assertSee('bg-rose-50', false);

        $this->blade('<x-priority-badge :priority="$priority" />', ['priority' => TicketPriority::Tinggi])
            ->assertSee('Tinggi')
            ->assertSee('bg-rose-50', false);
    }

    public function test_flash_toast_renders_messages_and_hides_when_empty(): void
    {
        $empty = $this->blade('<x-flash-toast />');
        $this->assertSame('', trim((string) $empty));

        $this->blade('<x-flash-toast type="success" message="Tiket berhasil dibuat." />')
            ->assertSee('Tiket berhasil dibuat.')
            ->assertSee('role="status"', false)
            ->assertSee('data-toast-dismiss', false);

        $this->blade('<x-flash-toast type="error" message="Gagal menghapus tiket." />')
            ->assertSee('Gagal menghapus tiket.')
            ->assertSee('role="alert"', false);
    }

    public function test_confirm_modal_renders_accessible_dialog_markup(): void
    {
        $this->blade('<x-confirm-modal />')
            ->assertSee('role="dialog"', false)
            ->assertSee('aria-modal="true"', false)
            ->assertSee('aria-labelledby="confirm-modal-title"', false)
            ->assertSee('aria-describedby="confirm-modal-message"', false)
            ->assertSee('Batal')
            ->assertSee('Ya, Lanjutkan');
    }

    public function test_dashboard_view_renders_kpis_recent_tickets_and_status_distribution(): void
    {
        $user = new User([
            'name' => 'Administrator Helpdesk',
            'email' => 'admin@kampus.test',
        ]);
        $user->setAttribute('role_label', 'Petugas Helpdesk');
        $this->be($user);

        $category = new Category(['name' => 'Jaringan']);
        $ticket = (new Ticket([
            'title' => 'DivLearning Kampus Tidak bisa diakses',
            'status' => TicketStatus::Baru,
            'priority' => TicketPriority::Sedang,
        ]))->forceFill([
            'id' => 1,
            'code' => 'TKT-261116-POINQ',
        ]);
        $ticket->setRelation('category', $category);

        $view = $this->view('dashboard', [
            'metrics' => [
                'total' => 25,
                'needs_action' => 12,
                'new_count' => 6,
                'in_progress_count' => 6,
                'resolved_count' => 7,
                'completion_rate' => 28,
                'needs_attention' => 16,
                'high_priority_count' => 9,
                'overdue_count' => 7,
            ],
            'recentTickets' => new EloquentCollection([$ticket]),
            'statusDistribution' => [
                [
                    'status' => 'baru',
                    'label' => 'Baru',
                    'count' => 6,
                    'percentage' => 24,
                    'color' => '#2563EB',
                    'bar' => 'bg-blue-600',
                ],
                [
                    'status' => 'diproses',
                    'label' => 'Diproses',
                    'count' => 6,
                    'percentage' => 24,
                    'color' => '#F59E0B',
                    'bar' => 'bg-amber-500',
                ],
                [
                    'status' => 'menunggu',
                    'label' => 'Menunggu',
                    'count' => 6,
                    'percentage' => 24,
                    'color' => '#9333EA',
                    'bar' => 'bg-purple-600',
                ],
                [
                    'status' => 'selesai',
                    'label' => 'Selesai',
                    'count' => 7,
                    'percentage' => 28,
                    'color' => '#10B981',
                    'bar' => 'bg-emerald-500',
                ],
            ],
        ]);

        $view->assertSee('RINGKASAN LAYANAN');
        $view->assertSee('Selamat datang, Administrator');
        $view->assertSee('Lihat Semua Tiket');
        $view->assertSee('Total tiket');
        $view->assertSee('25');
        $view->assertSee('Perlu ditangani');
        $view->assertSee('6 baru');
        $view->assertSee('6 sedang diproses');
        $view->assertSee('Tiket selesai');
        $view->assertSee('Tingkat penyelesaian 28%');
        $view->assertSee('Butuh perhatian');
        $view->assertSee('9 prioritas tinggi');
        $view->assertSee('7 terlambat');
        $view->assertSee('Tiket terbaru');
        $view->assertSee('DivLearning Kampus Tidak bisa diakses');
        $view->assertSee('TKT-261116-POINQ');
        $view->assertSee('Jaringan');
        $view->assertSee('Distribusi status');
        $view->assertSee('Tingkat penyelesaian keseluruhan');
        $view->assertSee('28%');
    }

    public function test_dashboard_view_renders_friendly_empty_state_when_no_recent_tickets(): void
    {
        $user = new User([
            'name' => 'Administrator Helpdesk',
            'email' => 'admin@kampus.test',
        ]);
        $this->be($user);

        $view = $this->view('dashboard', [
            'metrics' => [
                'total' => 0,
                'needs_action' => 0,
                'new_count' => 0,
                'in_progress_count' => 0,
                'resolved_count' => 0,
                'completion_rate' => 0,
                'needs_attention' => 0,
                'high_priority_count' => 0,
                'overdue_count' => 0,
            ],
            'recentTickets' => new EloquentCollection,
            'statusDistribution' => [],
        ]);

        $view->assertSee('Belum ada tiket yang tercatat');
        $view->assertSee('Buat Tiket');
    }

    public function test_tickets_index_view_renders_filters_table_overdue_date_and_empty_states(): void
    {
        $user = new User(['name' => 'Administrator Helpdesk', 'email' => 'admin@kampus.test']);
        $this->be($user);

        $category = (new Category(['name' => 'Jaringan']))->forceFill(['id' => 1]);
        $overdueTicket = (new Ticket([
            'title' => 'WiFi Lab Putus',
            'status' => TicketStatus::Baru,
            'priority' => TicketPriority::Tinggi,
            'reporter_name' => 'Salman',
            'location' => 'Lab Komputer',
            'due_at' => now()->subDay(),
        ]))->forceFill([
            'id' => 10,
            'code' => 'TKT-261116-OVER1',
        ]);
        $overdueTicket->setRelation('category', $category);

        $paginator = new LengthAwarePaginator([$overdueTicket], 1, 10, 1, ['path' => '/tickets']);

        $view = $this->view('tickets.index', [
            'tickets' => $paginator,
            'categories' => new EloquentCollection([$category]),
            'statuses' => TicketStatus::cases(),
            'priorities' => TicketPriority::cases(),
            'filters' => [
                'search' => '',
                'status' => '',
                'priority' => '',
                'category' => '',
                'sort' => 'terbaru',
            ],
            'trashCount' => 3,
        ]);

        $view->assertSee('Manajemen Tiket');
        $view->assertSee('Semua Tiket');
        $view->assertSee('Tempat Sampah');
        $view->assertSee('3');
        $view->assertSee('TKT-261116-OVER1');
        $view->assertSee('WiFi Lab Putus');
        $view->assertSee('Lab Komputer');
        $view->assertSee('text-rose-600', false);
        $view->assertSee('data-confirm=', false);

        $emptyFiltered = $this->view('tickets.index', [
            'tickets' => new LengthAwarePaginator([], 0, 10, 1, ['path' => '/tickets']),
            'categories' => new EloquentCollection([$category]),
            'statuses' => TicketStatus::cases(),
            'priorities' => TicketPriority::cases(),
            'filters' => [
                'search' => 'tidak-ada',
                'status' => '',
                'priority' => '',
                'category' => '',
                'sort' => 'terbaru',
            ],
            'trashCount' => 0,
        ]);

        $emptyFiltered->assertSee('Tidak ada tiket yang cocok');
        $emptyFiltered->assertSee('Reset Filter');
    }

    public function test_tickets_create_and_edit_views_render_form_fields_and_validation_errors(): void
    {
        $user = new User(['name' => 'Administrator Helpdesk', 'email' => 'admin@kampus.test']);
        $this->be($user);

        $category = (new Category(['name' => 'Jaringan']))->forceFill(['id' => 1]);

        $createView = $this->withViewErrors(['title' => 'Judul tiket wajib diisi.'])
            ->view('tickets.create', [
                'categories' => new EloquentCollection([$category]),
                'statuses' => TicketStatus::cases(),
                'priorities' => TicketPriority::cases(),
            ]);

        $createView->assertSee('Buat Tiket Baru');
        $createView->assertSee('Judul tiket wajib diisi.');
        $createView->assertSee('Semakin jelas deskripsi, semakin cepat petugas melakukan diagnosis.');
        $createView->assertSee('Simpan Tiket');
        $createView->assertSee('data-loading-submit="Menyimpan..."', false);

        $ticket = (new Ticket([
            'title' => 'Switch lantai 2 panas',
            'description' => 'Perlu pengecekan kipas rack.',
            'category_id' => 1,
            'status' => TicketStatus::Diproses,
            'priority' => TicketPriority::Tinggi,
            'reporter_name' => 'Budi',
        ]))->forceFill([
            'id' => 15,
            'code' => 'TKT-261116-EDIT1',
        ]);

        $editView = $this->view('tickets.edit', [
            'ticket' => $ticket,
            'categories' => new EloquentCollection([$category]),
            'statuses' => TicketStatus::cases(),
            'priorities' => TicketPriority::cases(),
        ]);

        $editView->assertSee('Edit Tiket');
        $editView->assertSee('TKT-261116-EDIT1');
        $editView->assertSee('Switch lantai 2 panas');
        $editView->assertSee('Simpan Perubahan');
    }

    public function test_tickets_show_view_renders_details_quick_status_note_form_and_activities(): void
    {
        $user = new User(['name' => 'Administrator Helpdesk', 'email' => 'admin@kampus.test']);
        $this->be($user);

        $category = (new Category(['name' => 'Aplikasi']))->forceFill(['id' => 2]);
        $activity = (new TicketActivity([
            'type' => 'note',
            'description' => 'Sudah dilakukan restart service.',
        ]))->forceFill(['created_at' => now()]);
        $activity->setRelation('user', $user);

        $ticket = (new Ticket([
            'title' => 'Portal SIAKAD lambat',
            'description' => 'Halaman KRS membutuhkan waktu lama.',
            'status' => TicketStatus::Menunggu,
            'priority' => TicketPriority::Tinggi,
            'reporter_name' => 'Dr. Ratna',
            'reporter_email' => 'ratna@kampus.test',
            'location' => 'Gedung B',
            'assignee_name' => 'Rizky',
            'due_at' => now()->subHours(3),
        ]))->forceFill([
            'id' => 20,
            'code' => 'TKT-261116-SHOW1',
            'created_at' => now()->subDay(),
        ]);
        $ticket->setRelation('category', $category);
        $ticket->setRelation('creator', $user);
        $ticket->setRelation('activities', new EloquentCollection([$activity]));

        $view = $this->view('tickets.show', [
            'ticket' => $ticket,
            'statuses' => TicketStatus::cases(),
            'priorities' => TicketPriority::cases(),
        ]);

        $view->assertSee('TKT-261116-SHOW1');
        $view->assertSee('Portal SIAKAD lambat');
        $view->assertSee('Terlambat');
        $view->assertSee('Ubah Status Cepat');
        $view->assertSee('Perbarui Status');
        $view->assertSee('Tambah Catatan Internal');
        $view->assertSee('Sudah dilakukan restart service.');
        $view->assertSee('Dr. Ratna');
        $view->assertSee('ratna@kampus.test');
    }

    public function test_tickets_trash_view_renders_trashed_tickets_and_empty_state(): void
    {
        $user = new User(['name' => 'Administrator Helpdesk', 'email' => 'admin@kampus.test']);
        $this->be($user);

        $category = (new Category(['name' => 'Jaringan']))->forceFill(['id' => 1]);
        $trashedTicket = (new Ticket([
            'title' => 'DivLearning Kampus Tidak bisa diakses',
            'reporter_name' => 'Salman',
        ]))->forceFill([
            'id' => 30,
            'code' => 'TKT-261116-POINQ',
            'deleted_at' => now()->setDate(2026, 11, 17)->setTime(6, 33),
        ]);
        $trashedTicket->setRelation('category', $category);

        $populated = $this->view('tickets.trash', [
            'tickets' => new LengthAwarePaginator([$trashedTicket], 1, 10, 1, ['path' => '/tickets/trash']),
        ]);

        $populated->assertSee('ARSIP TERHAPUS');
        $populated->assertSee('Tempat Sampah');
        $populated->assertSee('TKT-261116-POINQ');
        $populated->assertSee('DivLearning Kampus Tidak bisa diakses');
        $populated->assertSee('Jaringan');
        $populated->assertSee('Salman');
        $populated->assertSee('17 Nov 2026, 06:33');
        $populated->assertSee('Pulihkan');
        $populated->assertSee('Hapus Permanen');
        $populated->assertSee('data-confirm-variant="danger"', false);

        $empty = $this->view('tickets.trash', [
            'tickets' => new LengthAwarePaginator([], 0, 10, 1, ['path' => '/tickets/trash']),
        ]);

        $empty->assertSee('Tempat sampah kosong');
        $empty->assertSee('Semua Tiket');
    }
}
