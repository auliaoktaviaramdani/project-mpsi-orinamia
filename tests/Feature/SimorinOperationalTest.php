<?php

namespace Tests\Feature;

use App\Models\BahanBaku;
use App\Models\Invoice;
use App\Models\Pelanggan;
use App\Models\Pembelian;
use App\Models\Penjualan;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SimorinOperationalTest extends TestCase
{
    use DatabaseTransactions;

    private function getAdmin(): User
    {
        return User::where('role', 'admin')->first() ?? User::create([
            'name' => 'Admin Pengujian',
            'username' => 'admin_test_'.uniqid(),
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);
    }

    private function getOwner(): User
    {
        return User::where('role', 'owner')->first() ?? User::create([
            'name' => 'Owner Pengujian',
            'username' => 'owner_test_'.uniqid(),
            'password' => Hash::make('password'),
            'role' => 'owner',
        ]);
    }

    private function createOrderViaHttp(User $admin, Pelanggan $pelanggan, float $hargaSatuan = 175000, int $qty = 10, int $dpPersen = 50): Penjualan
    {
        $response = $this->actingAs($admin)->post('/penjualan', [
            'pelanggan_id' => $pelanggan->id,
            'tgl_jual' => now()->toDateString(),
            'dp_persen' => $dpPersen,
            'dp_jatuh_tempo' => now()->addDays(7)->toDateString(),
            'ln_jatuh_tempo' => now()->addDays(21)->toDateString(),
            'items' => [
                [
                    'nama_item' => 'Seragam OKA Toyobo Fodu',
                    'ukuran' => 'M',
                    'qty' => $qty,
                    'harga_satuan' => $hargaSatuan,
                ],
            ],
        ]);

        $response->assertRedirect('/penjualan');

        return Penjualan::with('invoices.pembayarans')
            ->where('pelanggan_id', $pelanggan->id)
            ->orderByDesc('id')
            ->firstOrFail();
    }

    public function test_guest_is_redirected_to_login_when_accessing_dashboard(): void
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_authenticated_admin_can_access_dashboard_and_pages(): void
    {
        $admin = $this->getAdmin();
        $owner = $this->getOwner();

        // Admin hanya bisa: Dashboard, Penjualan, Master Pelanggan, Laporan (Penjualan & Piutang)
        foreach ([
            '/dashboard',
            '/penjualan',
            '/penjualan/create',
            '/laporan',
            '/laporan?jenis=piutang',
            '/master/pelanggan',
            '/master/pelanggan/create',
        ] as $uri) {
            $this->actingAs($admin)->get($uri)->assertStatus(200);
        }

        // Admin diblokir 403 dari Pembelian, Laporan Pembelian, Master Supplier, Master Bahan, dan Akun
        foreach ([
            '/pembelian',
            '/pembelian/create',
            '/laporan?jenis=pembelian',
            '/master/supplier',
            '/master/bahan',
            '/akun',
            '/akun/create',
        ] as $uri) {
            $this->actingAs($admin)->get($uri)->assertStatus(403);
        }

        // Owner bisa: Dashboard, Penjualan (read only), Pembelian (CRUD), Master Supplier & Bahan, Laporan lengkap, Kelola Akun
        foreach ([
            '/dashboard',
            '/penjualan',
            '/pembelian',
            '/pembelian/create',
            '/master/supplier',
            '/master/supplier/create',
            '/master/bahan',
            '/master/bahan/create',
            '/laporan',
            '/laporan?jenis=pembelian',
            '/laporan?jenis=piutang',
            '/akun',
            '/akun/create',
        ] as $uri) {
            $this->actingAs($owner)->get($uri)->assertStatus(200);
        }

        // Owner diblokir 403 dari tulis Penjualan dan CRUD Master Pelanggan
        foreach ([
            '/penjualan/create',
            '/master/pelanggan',
            '/master/pelanggan/create',
        ] as $uri) {
            $this->actingAs($owner)->get($uri)->assertStatus(403);
        }
    }

    public function test_admin_can_create_penjualan_successfully(): void
    {
        $admin = $this->getAdmin();
        $pelanggan = Pelanggan::firstOrFail();

        $penjualan = $this->createOrderViaHttp($admin, $pelanggan, 150000, 2, 50);

        $this->assertDatabaseHas('penjualan', [
            'id' => $penjualan->id,
            'pelanggan_id' => $pelanggan->id,
            'total' => 300000,
        ]);
    }

    public function test_owner_can_create_pembelian_successfully(): void
    {
        $owner = $this->getOwner();
        $admin = $this->getAdmin();
        $supplier = Supplier::firstOrFail();
        $bahan = BahanBaku::firstOrFail();

        // Admin tidak boleh input pembelian
        $this->actingAs($admin)->post('/pembelian', [
            'supplier_id' => $supplier->id,
            'tgl_beli' => now()->toDateString(),
            'items' => [['bahan_id' => $bahan->id, 'qty' => 2, 'harga_satuan_saat_transaksi' => 10000]],
        ])->assertStatus(403);

        // Owner berhasil mencatat pembelian
        $response = $this->actingAs($owner)->post('/pembelian', [
            'supplier_id' => $supplier->id,
            'no_faktur' => 'INV-TEST-001',
            'tgl_beli' => now()->toDateString(),
            'items' => [
                [
                    'bahan_id' => $bahan->id,
                    'qty' => 5,
                    'harga_satuan_saat_transaksi' => $bahan->harga_beli,
                ],
            ],
        ]);

        $response->assertRedirect('/pembelian');
        $this->assertDatabaseHas('pembelian', [
            'supplier_id' => $supplier->id,
            'no_faktur' => 'INV-TEST-001',
        ]);
    }

    public function test_def01_public_calculator_renders_fabric_options_and_dp_presets(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Toyobo Fodu', false);
        $response->assertSee('American Drill', false);
        $response->assertSee('Ripstop', false);
        $response->assertSee('30%', false);
        $response->assertSee('50%', false);
        $response->assertSee('100%', false);
        $response->assertSee('@phosphor-icons/web', false);
    }

    public function test_def02_password_toggle_exists_on_login_and_akun_forms(): void
    {
        $owner = $this->getOwner();

        $this->get('/login')
            ->assertStatus(200)
            ->assertSee('ph-eye', false)
            ->assertSee('aria-label', false);

        $this->actingAs($owner)
            ->get('/akun/create')
            ->assertStatus(200)
            ->assertSee('ph-eye', false)
            ->assertSee('aria-label', false);

        $this->actingAs($owner)
            ->get('/akun/'.$owner->id.'/edit')
            ->assertStatus(200)
            ->assertSee('ph-eye', false)
            ->assertSee('aria-label', false);
    }

    public function test_def03_and_fk_fix_akun_registration_date_and_safe_deletion(): void
    {
        $owner = $this->getOwner();
        $pelanggan = Pelanggan::firstOrFail();

        $this->actingAs($owner)
            ->get('/akun')
            ->assertStatus(200)
            ->assertSee('Tanggal Pendaftaran');

        // Akun yang terikat transaksi tidak boleh memicu SQLSTATE[23000]
        $usedUser = User::create([
            'name' => 'Staff Terikat',
            'username' => 'staff_used_'.uniqid(),
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $this->createOrderViaHttp($usedUser, $pelanggan, 100000, 1, 50);

        $this->actingAs($owner)
            ->delete('/akun/'.$usedUser->id)
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $usedUser->id]);

        // Akun yang belum terikat transaksi berhasil dihapus oleh Owner
        $unusedUser = User::create([
            'name' => 'Staff Baru Bebas',
            'username' => 'staff_free_'.uniqid(),
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $this->actingAs($owner)
            ->delete('/akun/'.$unusedUser->id)
            ->assertRedirect('/akun')
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('users', ['id' => $unusedUser->id]);
    }

    public function test_def04_role_menus_and_master_tabs_strictly_separated_for_admin_and_owner(): void
    {
        $admin = $this->getAdmin();
        $owner = $this->getOwner();

        // Admin melihat Master Pelanggan di navbar & tab, TIDAK melihat Pembelian, Supplier, Bahan Baku, atau Akun
        $this->actingAs($admin)
            ->get('/master/pelanggan')
            ->assertStatus(200)
            ->assertSee('Data Master')
            ->assertSee('/master/pelanggan', false)
            ->assertDontSee('/pembelian', false)
            ->assertDontSee('/master/supplier', false)
            ->assertDontSee('/master/bahan', false)
            ->assertDontSee('href="'.route('akun.index').'"', false);

        // Owner melihat Pembelian, Supplier, Bahan Baku, dan Akun di navbar & tab; TIDAK melihat Master Pelanggan
        $this->actingAs($owner)
            ->get('/master/supplier')
            ->assertStatus(200)
            ->assertSee('/pembelian', false)
            ->assertSee('/master/supplier', false)
            ->assertSee('/master/bahan', false)
            ->assertSee(route('akun.index'), false)
            ->assertDontSee('/master/pelanggan', false);

        // Layout ERP & login menggunakan font angka Plus Jakarta Sans tanpa JetBrains Mono
        $this->actingAs($admin)
            ->get('/penjualan')
            ->assertStatus(200)
            ->assertSee('font-variant-numeric: tabular-nums lining-nums', false)
            ->assertDontSee('JetBrains Mono');
    }

    public function test_def05_penjualan_create_alpine_scope_wraps_modal_and_quick_pelanggan(): void
    {
        $admin = $this->getAdmin();

        $html = $this->actingAs($admin)
            ->get('/penjualan/create')
            ->assertStatus(200)
            ->getContent();

        $xDataPos = strpos($html, 'x-data="pesananForm()"');
        $formPos = strpos($html, 'id="form-pesanan"');
        $modalPos = strpos($html, 'id="modal-pelanggan-baru"');

        $this->assertNotFalse($xDataPos);
        $this->assertNotFalse($formPos);
        $this->assertNotFalse($modalPos);
        $this->assertLessThan($formPos, $xDataPos, 'x-data="pesananForm()" harus berada di kontainer luar sebelum tag <form>');
        $this->assertGreaterThan($formPos, $modalPos);

        $quickRes = $this->actingAs($admin)->postJson('/master/pelanggan/quick', [
            'nama' => 'RS Medika Nusantara Test',
            'tlp' => '081234567890',
            'alamat' => 'Karawaci, Tangerang',
        ]);

        $quickRes->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('pelanggan.nama', 'RS Medika Nusantara Test');
    }

    public function test_def06_bahan_baku_master_and_quick_store_work(): void
    {
        $owner = $this->getOwner();

        $this->actingAs($owner)
            ->get('/master/bahan')
            ->assertStatus(200);

        $res = $this->actingAs($owner)->postJson('/master/bahan/quick', [
            'nama_bahan' => 'Kain Toyobo Fodu Sage',
            'satuan' => 'meter',
            'harga_beli' => 42500,
        ]);

        $res->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('bahan.nama_bahan', 'Kain Toyobo Fodu Sage');

        $this->assertStringStartsWith('BB-', (string) $res->json('bahan.no_bahan'));
    }

    public function test_def07_penjualan_index_search_and_split_view_work(): void
    {
        $admin = $this->getAdmin();
        $pelanggan = Pelanggan::create([
            'no_pelanggan' => Pelanggan::nextNoPelanggan(),
            'nama' => 'Klinik Unik Splitview',
            'tlp' => '081900011122',
            'alamat' => 'Tangerang',
            'is_active' => true,
        ]);

        $penjualan = $this->createOrderViaHttp($admin, $pelanggan, 125000, 4, 50);

        $this->actingAs($admin)
            ->get('/penjualan?q=Klinik+Unik+Splitview')
            ->assertStatus(200)
            ->assertSee($penjualan->no_jual)
            ->assertSee('id="split-penjualan"', false)
            ->assertSee('id="preview-panel"', false);

        $this->actingAs($admin)
            ->get('/penjualan?q=TIDAK_ADA_DATA_XYZ_999')
            ->assertStatus(200)
            ->assertSee('Pesanan Tidak Ditemukan');
    }

    public function test_def08_and_def09_pembayaran_rejects_negative_overpayment_and_uses_step_any(): void
    {
        $admin = $this->getAdmin();
        $pelanggan = Pelanggan::firstOrFail();

        // Total Rp 1.750.000 -> DP Rp 875.000, Pelunasan Rp 875.000
        $penjualan = $this->createOrderViaHttp($admin, $pelanggan, 175000, 10, 50);
        $invDP = $penjualan->invoiceDP;
        $invLN = $penjualan->invoicePelunasan;

        $this->assertNotNull($invDP);
        $this->assertNotNull($invLN);

        // DEF-09: input #pay-jumlah memakai step="any" dan bukan step="100"
        $this->actingAs($admin)
            ->get('/penjualan/'.$penjualan->id)
            ->assertStatus(200)
            ->assertSee('id="pay-jumlah"', false)
            ->assertSee('step="any"', false)
            ->assertDontSee('step="100"', false);

        // DEF-08: tolak nilai negatif
        $this->actingAs($admin)
            ->post('/invoice/'.$invDP->id.'/bayar', [
                'tanggal' => now()->toDateString(),
                'jumlah' => -50000,
            ])
            ->assertSessionHasErrors('jumlah');

        // DEF-08: tolak overpayment melebihi sisa tagihan DP (875.000)
        $this->actingAs($admin)
            ->post('/invoice/'.$invDP->id.'/bayar', [
                'tanggal' => now()->toDateString(),
                'jumlah' => 900000,
            ])
            ->assertSessionHasErrors('jumlah');

        $penjualan->refresh();
        $this->assertEquals(0.0, (float) $penjualan->paid);
        $this->assertEquals(1750000.0, (float) $penjualan->balance_due);

        // Bayar tepat Rp 875.000 (nominal bulat yang sebelumnya gagal di step="100")
        $this->actingAs($admin)
            ->post('/invoice/'.$invDP->id.'/bayar', [
                'tanggal' => now()->toDateString(),
                'jumlah' => 875000,
            ])
            ->assertSessionHas('success');

        $penjualan->refresh();
        $this->assertSame('DP_LUNAS', $penjualan->status);
        $this->assertEquals(875000.0, (float) $penjualan->paid);
        $this->assertEquals(875000.0, (float) $penjualan->balance_due);

        // Bayar ulang invoice DP yang sudah LUNAS harus ditolak
        $this->actingAs($admin)
            ->post('/invoice/'.$invDP->id.'/bayar', [
                'tanggal' => now()->toDateString(),
                'jumlah' => 1000,
            ])
            ->assertSessionHas('error');

        // Lunasi invoice pelunasan
        $this->actingAs($admin)
            ->post('/invoice/'.$invLN->id.'/bayar', [
                'tanggal' => now()->toDateString(),
                'jumlah' => 875000,
            ])
            ->assertSessionHas('success');

        $penjualan->refresh();
        $this->assertSame('LUNAS', $penjualan->status);
        $this->assertEquals(0.0, (float) $penjualan->balance_due);
    }

    public function test_def10_terkirim_allows_dp_lunas_sets_14_workdays_and_keeps_piutang(): void
    {
        $admin = $this->getAdmin();
        $pelanggan = Pelanggan::firstOrFail();

        $penjualan = $this->createOrderViaHttp($admin, $pelanggan, 100000, 4, 50);
        $invDP = $penjualan->invoiceDP;
        $invLN = $penjualan->invoicePelunasan;

        // 1. Status BELUM_BAYAR wajib ditolak (422 JSON & error redirect)
        $this->actingAs($admin)
            ->patchJson('/penjualan/'.$penjualan->id.'/status', ['status' => 'TERKIRIM'])
            ->assertStatus(422);

        $this->actingAs($admin)
            ->patch('/penjualan/'.$penjualan->id.'/terkirim', ['tgl_kirim' => '2026-12-14'])
            ->assertSessionHas('error');

        // 2. DP baru dibayar sebagian -> tetap wajib ditolak
        $this->actingAs($admin)->post('/invoice/'.$invDP->id.'/bayar', [
            'tanggal' => now()->toDateString(),
            'jumlah' => 100000,
        ]);

        $this->actingAs($admin)
            ->patchJson('/penjualan/'.$penjualan->id.'/status', ['status' => 'TERKIRIM'])
            ->assertStatus(422);

        // 3. Lunasi sisa DP -> status DP_LUNAS, kini BOLEH ditandai TERKIRIM sesuai proses bisnis Orinamia
        $this->actingAs($admin)->post('/invoice/'.$invDP->id.'/bayar', [
            'tanggal' => now()->toDateString(),
            'jumlah' => 100000,
        ]);

        $penjualan->refresh();
        $this->assertSame('DP_LUNAS', $penjualan->status);
        $this->assertSame('BELUM_KIRIM', $penjualan->status_kirim);

        // Kirim pada Senin 2026-12-14 tanpa custom ln_jatuh_tempo -> otomatis +14 hari kerja (2027-01-01)
        $this->actingAs($admin)
            ->patchJson('/penjualan/'.$penjualan->id.'/terkirim', [
                'tgl_kirim' => '2026-12-14',
            ])
            ->assertStatus(200)
            ->assertJsonPath('status', 'DP_LUNAS')
            ->assertJsonPath('status_kirim', 'TERKIRIM')
            ->assertJsonPath('tgl_kirim', '2026-12-14')
            ->assertJsonPath('ln_jatuh_tempo', '2027-01-01');

        $penjualan->refresh();
        $invLN->refresh();
        $this->assertSame('DP_LUNAS', $penjualan->status);
        $this->assertSame('TERKIRIM', $penjualan->status_kirim);
        $this->assertSame('2026-12-14', $penjualan->tgl_kirim->toDateString());
        $this->assertSame('2027-01-01', $invLN->jatuh_tempo->toDateString());

        // 4. Pesanan sudah TERKIRIM tapi belum lunas WAJIB tetap tercatat sebagai piutang aktif (balance_due > 0)
        $this->assertTrue(
            Penjualan::where('balance_due', '>', 0)->whereKey($penjualan->id)->exists()
        );

        // 5. Setelah barang dikirim, klien melunasi Tagihan Tahap 2 -> status menjadi LUNAS, status_kirim tetap TERKIRIM
        $this->actingAs($admin)->post('/invoice/'.$invLN->id.'/bayar', [
            'tanggal' => now()->toDateString(),
            'jumlah' => 200000,
        ])->assertSessionHas('success');

        $penjualan->refresh();
        $this->assertSame('LUNAS', $penjualan->status);
        $this->assertSame('TERKIRIM', $penjualan->status_kirim);
        $this->assertEquals(0.0, (float) $penjualan->balance_due);
        $this->assertFalse(
            Penjualan::where('balance_due', '>', 0)->whereKey($penjualan->id)->exists()
        );

        // 6. Uji penyesuaian jatuh tempo pelunasan per klien saat kirim (custom date)
        $orderCustom = $this->createOrderViaHttp($admin, $pelanggan, 100000, 2, 50);
        $this->actingAs($admin)->post('/invoice/'.$orderCustom->invoiceDP->id.'/bayar', [
            'tanggal' => now()->toDateString(),
            'jumlah' => 100000,
        ]);

        $this->actingAs($admin)
            ->patch('/penjualan/'.$orderCustom->id.'/terkirim', [
                'tgl_kirim' => '2026-12-15',
                'ln_jatuh_tempo' => '2027-01-15',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $orderCustom->refresh();
        $this->assertSame('TERKIRIM', $orderCustom->status_kirim);
        $this->assertSame('2026-12-15', $orderCustom->tgl_kirim->toDateString());
        $this->assertSame('2027-01-15', $orderCustom->invoicePelunasan->fresh()->jatuh_tempo->toDateString());
    }

    public function test_def11_invoice_cetak_displays_kop_and_dynamic_stamp(): void
    {
        $admin = $this->getAdmin();
        $pelanggan = Pelanggan::firstOrFail();

        $penjualan = $this->createOrderViaHttp($admin, $pelanggan, 200000, 2, 50);
        /** @var Invoice $invDP */
        $invDP = $penjualan->invoiceDP;

        $this->actingAs($admin)
            ->get('/invoice/'.$invDP->id.'/cetak')
            ->assertStatus(200)
            ->assertSee('PT CAHAYA BINAR BERLIAN')
            ->assertSee('Karawaci, Tangerang')
            ->assertDontSee('AHU-0202685.AH.01.30. Tahun 2024')
            ->assertDontSee('2104240036065')
            ->assertSee('BELUM LUNAS');

        $this->actingAs($admin)->post('/invoice/'.$invDP->id.'/bayar', [
            'tanggal' => now()->toDateString(),
            'jumlah' => 200000,
        ]);

        $this->actingAs($admin)
            ->get('/invoice/'.$invDP->id.'/cetak')
            ->assertStatus(200)
            ->assertSee('LUNAS');
    }

    public function test_rev12_lembar_produksi_route_and_buttons_are_removed(): void
    {
        $admin = $this->getAdmin();
        $pelanggan = Pelanggan::firstOrFail();

        $penjualan = $this->createOrderViaHttp($admin, $pelanggan, 125000, 5, 50);

        $this->actingAs($admin)
            ->get('/penjualan/'.$penjualan->id.'/cetak')
            ->assertStatus(404);

        $this->actingAs($admin)
            ->get('/penjualan/'.$penjualan->id)
            ->assertStatus(200)
            ->assertDontSee('Cetak Lembar Produksi');

        $this->actingAs($admin)
            ->get('/penjualan')
            ->assertStatus(200)
            ->assertDontSee('Lembar Produksi');
    }

    public function test_def13_admin_delete_penjualan_with_integrity_guards(): void
    {
        $admin = $this->getAdmin();
        $owner = $this->getOwner();
        $pelanggan = Pelanggan::firstOrFail();

        // Owner ditolak (403) menghapus penjualan
        $orderForOwner = $this->createOrderViaHttp($admin, $pelanggan, 100000, 2, 50);
        $this->actingAs($owner)
            ->delete('/penjualan/'.$orderForOwner->id)
            ->assertStatus(403);

        // Pesanan belum ada pembayaran dapat dihapus oleh Admin
        $this->actingAs($admin)
            ->delete('/penjualan/'.$orderForOwner->id)
            ->assertRedirect('/penjualan')
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('penjualan', ['id' => $orderForOwner->id]);

        // Pesanan yang sudah ada pembayaran ditolak untuk dihapus
        $paidOrder = $this->createOrderViaHttp($admin, $pelanggan, 100000, 2, 50);
        $invDP = $paidOrder->invoiceDP;
        $this->actingAs($admin)->post('/invoice/'.$invDP->id.'/bayar', [
            'tanggal' => now()->toDateString(),
            'jumlah' => 100000,
        ]);

        $this->actingAs($admin)
            ->delete('/penjualan/'.$paidOrder->id)
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseHas('penjualan', ['id' => $paidOrder->id]);
    }

    public function test_def14_laporan_displays_actual_paid_and_tangerang_city(): void
    {
        $admin = $this->getAdmin();
        $pelanggan = Pelanggan::create([
            'no_pelanggan' => Pelanggan::nextNoPelanggan(),
            'nama' => 'Klinik Uji Laporan Def14',
            'tlp' => '081988877766',
            'alamat' => 'Karawaci, Tangerang',
            'is_active' => true,
        ]);

        // Pesanan Rp 1.000.000 belum dibayar (paid = 0)
        $penjualan = $this->createOrderViaHttp($admin, $pelanggan, 200000, 5, 50);
        $today = now()->toDateString();

        // Tab piutang harus menampilkan Rp 0 pada kolom terbayar, bukan total DP+Pelunasan
        $piutangHtml = $this->actingAs($admin)
            ->get("/laporan?jenis=piutang&dari={$today}&sampai={$today}")
            ->assertStatus(200)
            ->assertSee($penjualan->no_jual)
            ->getContent();

        $rowPos = strpos($piutangHtml, $penjualan->no_jual);
        $this->assertNotFalse($rowPos);
        $rowSlice = substr($piutangHtml, $rowPos, 900);
        $this->assertStringContainsString('Rp 0', $rowSlice);

        // Cetak laporan harus memakai kota Tangerang (bukan Bandung) dan menampilkan Rp 0 untuk terbayar
        $cetakHtml = $this->actingAs($admin)
            ->get("/laporan/cetak?jenis=penjualan&dari={$today}&sampai={$today}")
            ->assertStatus(200)
            ->assertSee('Tangerang')
            ->assertDontSee('Bandung')
            ->assertSee($penjualan->no_jual)
            ->getContent();

        $cetakRowPos = strpos($cetakHtml, $penjualan->no_jual);
        $this->assertNotFalse($cetakRowPos);
        $cetakSlice = substr($cetakHtml, $cetakRowPos, 900);
        $this->assertStringContainsString('Rp 0', $cetakSlice);
    }

    public function test_pelunasan_tahap_2_is_blocked_until_dp_tahap_1_is_lunas(): void
    {
        $admin = $this->getAdmin();
        $pelanggan = Pelanggan::firstOrFail();

        // Pesanan Rp 560.000 -> DP Rp 280.000, Pelunasan Rp 280.000
        $penjualan = $this->createOrderViaHttp($admin, $pelanggan, 140000, 4, 50);
        $invDP = $penjualan->invoiceDP;
        $invLN = $penjualan->invoicePelunasan;

        // UI wajib mengunci tombol Pelunasan saat DP belum lunas
        $this->actingAs($admin)
            ->get('/penjualan/'.$penjualan->id)
            ->assertStatus(200)
            ->assertSee('id="btn-bayar-ln-locked"', false)
            ->assertDontSee('id="btn-bayar-ln"', false);

        // Backend wajib menolak bayar Tahap 2 saat DP belum bayar sama sekali
        $this->actingAs($admin)
            ->post('/invoice/'.$invLN->id.'/bayar', [
                'tanggal' => now()->toDateString(),
                'jumlah' => 280000,
            ])
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->actingAs($admin)
            ->postJson('/invoice/'.$invLN->id.'/bayar', [
                'tanggal' => now()->toDateString(),
                'jumlah' => 280000,
            ])
            ->assertStatus(422);

        $penjualan->refresh();
        $this->assertEquals(0.0, (float) $penjualan->paid);
        $this->assertSame('BELUM_BAYAR', $penjualan->status);

        // Bayar DP sebagian (Rp 100.000 dari Rp 280.000) -> Tahap 2 tetap wajib ditolak
        $this->actingAs($admin)
            ->post('/invoice/'.$invDP->id.'/bayar', [
                'tanggal' => now()->toDateString(),
                'jumlah' => 100000,
            ])
            ->assertSessionHas('success');

        $this->actingAs($admin)
            ->post('/invoice/'.$invLN->id.'/bayar', [
                'tanggal' => now()->toDateString(),
                'jumlah' => 280000,
            ])
            ->assertSessionHas('error');

        // Lunasi sisa DP (Rp 180.000) -> status jadi DP_LUNAS dan tombol Tahap 2 terbuka
        $this->actingAs($admin)
            ->post('/invoice/'.$invDP->id.'/bayar', [
                'tanggal' => now()->toDateString(),
                'jumlah' => 180000,
            ])
            ->assertSessionHas('success');

        $this->actingAs($admin)
            ->get('/penjualan/'.$penjualan->id)
            ->assertStatus(200)
            ->assertSee('id="btn-bayar-ln"', false)
            ->assertDontSee('id="btn-bayar-ln-locked"', false);

        // Kini pembayaran Tahap 2 berhasil dan pesanan resmi LUNAS
        $this->actingAs($admin)
            ->post('/invoice/'.$invLN->id.'/bayar', [
                'tanggal' => now()->toDateString(),
                'jumlah' => 280000,
            ])
            ->assertSessionHas('success')
            ->assertSessionHas('celebration.type', 'lunas');

        $penjualan->refresh();
        $this->assertSame('LUNAS', $penjualan->status);
        $this->assertEquals(0.0, (float) $penjualan->balance_due);
    }

    public function test_rev8_pembelian_index_has_no_rincian_bahan_column(): void
    {
        $this->actingAs($this->getOwner())
            ->get('/pembelian')
            ->assertOk()
            ->assertDontSee('Rincian Bahan');

        $this->actingAs($this->getAdmin())
            ->get('/pembelian')
            ->assertStatus(403);
    }

    public function test_rev9_pembelian_upload_replace_and_delete_foto_faktur(): void
    {
        Storage::fake('public');
        $owner = $this->getOwner();
        $admin = $this->getAdmin();
        $supplier = Supplier::firstOrFail();
        $bahan = BahanBaku::firstOrFail();
        $tinyPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');

        $this->actingAs($owner)->post('/pembelian', [
            'supplier_id' => $supplier->id,
            'no_faktur' => 'INV-FOTO-001',
            'tgl_beli' => now()->toDateString(),
            'foto_faktur' => UploadedFile::fake()->createWithContent('faktur.png', $tinyPng),
            'items' => [['bahan_id' => $bahan->id, 'qty' => 1, 'harga_satuan_saat_transaksi' => 10000]],
        ])->assertRedirect('/pembelian');

        $pembelian = Pembelian::where('no_faktur', 'INV-FOTO-001')->firstOrFail();
        $this->assertNotNull($pembelian->foto_faktur);
        Storage::disk('public')->assertExists($pembelian->foto_faktur);

        $this->actingAs($owner)->get('/pembelian/'.$pembelian->id)->assertOk()->assertSee('Bukti Faktur');

        // Ganti gambar -> file lama terhapus
        $lama = $pembelian->foto_faktur;
        $this->actingAs($owner)->put('/pembelian/'.$pembelian->id, [
            'supplier_id' => $supplier->id,
            'no_faktur' => 'INV-FOTO-001',
            'tgl_beli' => now()->toDateString(),
            'foto_faktur' => UploadedFile::fake()->createWithContent('faktur-baru.png', $tinyPng),
        ])->assertRedirect('/pembelian/'.$pembelian->id);

        $pembelian->refresh();
        Storage::disk('public')->assertMissing($lama);
        Storage::disk('public')->assertExists($pembelian->foto_faktur);

        // File non-gambar ditolak
        $this->actingAs($owner)->put('/pembelian/'.$pembelian->id, [
            'supplier_id' => $supplier->id,
            'tgl_beli' => now()->toDateString(),
            'foto_faktur' => UploadedFile::fake()->create('virus.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors('foto_faktur');

        // Admin tidak boleh edit pembelian (Pembelian CRUD khusus Owner)
        $this->actingAs($admin)->get('/pembelian/'.$pembelian->id.'/edit')->assertStatus(403);

        // Hapus pembelian -> file ikut terhapus
        $path = $pembelian->foto_faktur;
        $this->actingAs($owner)->delete('/pembelian/'.$pembelian->id)->assertRedirect('/pembelian');
        Storage::disk('public')->assertMissing($path);
    }

    public function test_rev10_laporan_pembelian_hanya_untuk_owner(): void
    {
        $admin = $this->getAdmin();
        $owner = $this->getOwner();
        $today = now()->toDateString();
        $q = "dari={$today}&sampai={$today}";

        // Admin: penjualan & piutang boleh, pembelian dilarang (halaman & cetak)
        $this->actingAs($admin)->get("/laporan?jenis=penjualan&{$q}")->assertOk();
        $this->actingAs($admin)->get("/laporan?jenis=piutang&{$q}")->assertOk();
        $this->actingAs($admin)->get("/laporan?jenis=pembelian&{$q}")->assertStatus(403);
        $this->actingAs($admin)->get("/laporan/cetak?jenis=pembelian&{$q}")->assertStatus(403);
        $this->actingAs($admin)->get('/laporan')->assertOk()->assertDontSee('Rekap Pembelian Bahan Baku');

        // Owner: semua jenis
        $this->actingAs($owner)->get("/laporan?jenis=pembelian&{$q}")->assertOk()->assertSee('Rekap Pembelian Bahan Baku');
        $this->actingAs($owner)->get("/laporan/cetak?jenis=pembelian&{$q}")->assertOk();
    }

    public function test_penjualan_index_simplified_desc_order_and_payment_modal_ui(): void
    {
        $admin = $this->getAdmin();
        $owner = $this->getOwner();
        $pelanggan = Pelanggan::firstOrFail();

        $order1 = $this->createOrderViaHttp($admin, $pelanggan, 100000, 2, 50);
        $order2 = $this->createOrderViaHttp($admin, $pelanggan, 150000, 2, 50);

        // Penjualan index menampilkan urutan DESC (terbaru di atas) dan kolom ringkas
        $indexHtml = $this->actingAs($admin)
            ->get('/penjualan')
            ->assertStatus(200)
            ->assertSee('Total &amp; Sisa', false)
            ->getContent();

        $this->assertLessThan(strpos($indexHtml, $order1->no_jual), strpos($indexHtml, $order2->no_jual));

        // Owner melihat halaman detail penjualan secara read-only (tanpa tombol Catat Bayar DP)
        $this->actingAs($owner)
            ->get('/penjualan/'.$order2->id)
            ->assertStatus(200)
            ->assertDontSee('id="btn-bayar-dp"', false);

        // Admin melihat UI modal pembayaran DP yang sudah dirapikan (Nominal terbaca & Bayar Penuh)
        $this->actingAs($admin)
            ->get('/penjualan/'.$order2->id)
            ->assertStatus(200)
            ->assertSee('Nominal terbaca:')
            ->assertSee('Bayar Penuh');
    }

    public function test_owner_manages_accounts_with_search_and_desc_order(): void
    {
        $admin = $this->getAdmin();
        $owner = $this->getOwner();

        // Admin diblokir 403 dari seluruh aksi manajemen akun
        $this->actingAs($admin)->get('/akun')->assertStatus(403);
        $this->actingAs($admin)->get('/akun/create')->assertStatus(403);
        $this->actingAs($admin)->get('/akun/'.$owner->id.'/edit')->assertStatus(403);
        $this->actingAs($admin)->delete('/akun/'.$owner->id)->assertStatus(403);

        // Owner dapat membuat, mencari (?q=), mengubah, dan menghapus akun Admin
        $u1 = 'akun_a_'.uniqid();
        $u2 = 'akun_b_'.uniqid();

        $this->actingAs($owner)->post('/akun', [
            'name' => 'Staff Pertama Audit',
            'username' => $u1,
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'role' => 'admin',
        ])->assertRedirect('/akun')->assertSessionHas('success');

        $this->actingAs($owner)->post('/akun', [
            'name' => 'Staff Kedua Audit',
            'username' => $u2,
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'role' => 'admin',
        ])->assertRedirect('/akun')->assertSessionHas('success');

        $akun1 = User::where('username', $u1)->firstOrFail();
        $akun2 = User::where('username', $u2)->firstOrFail();

        // Urutan DESC: akun terbaru muncul lebih dulu
        $html = $this->actingAs($owner)->get('/akun')->assertOk()->getContent();
        $this->assertLessThan(strpos($html, $u1), strpos($html, $u2));

        // Pencarian ?q= hanya menampilkan akun yang cocok
        $this->actingAs($owner)
            ->get('/akun?q='.urlencode($u2))
            ->assertOk()
            ->assertSee($u2)
            ->assertDontSee($u1);

        // Owner tidak boleh menurunkan perannya sendiri
        $this->actingAs($owner)->put('/akun/'.$owner->id, [
            'name' => $owner->name,
            'username' => $owner->username,
            'role' => 'admin',
        ])->assertRedirect()->assertSessionHas('error');

        $this->assertSame('owner', $owner->fresh()->role);

        // Hapus akun uji
        $this->actingAs($owner)->delete('/akun/'.$akun1->id)->assertRedirect('/akun');
        $this->actingAs($owner)->delete('/akun/'.$akun2->id)->assertRedirect('/akun');
        $this->assertDatabaseMissing('users', ['id' => $akun1->id]);
        $this->assertDatabaseMissing('users', ['id' => $akun2->id]);
    }

    public function test_master_data_search_and_desc_order(): void
    {
        $admin = $this->getAdmin();
        $owner = $this->getOwner();

        // Pelanggan (Admin): pencarian ?q= dan urutan DESC
        $p1 = Pelanggan::create([
            'no_pelanggan' => 'PL-991',
            'nama' => 'Klinik Audit Alpha',
            'tlp' => '08111111111',
            'alamat' => 'Tangerang',
            'is_active' => true,
        ]);
        $p2 = Pelanggan::create([
            'no_pelanggan' => 'PL-992',
            'nama' => 'Klinik Audit Beta',
            'tlp' => '08222222222',
            'alamat' => 'Tangerang',
            'is_active' => true,
        ]);

        $pelHtml = $this->actingAs($admin)->get('/master/pelanggan')->assertOk()->getContent();
        $this->assertLessThan(strpos($pelHtml, $p1->no_pelanggan), strpos($pelHtml, $p2->no_pelanggan));
        $this->actingAs($admin)->get('/master/pelanggan?q=Beta')->assertOk()->assertSee('Klinik Audit Beta')->assertDontSee('Klinik Audit Alpha');

        // Supplier (Owner): pencarian ?q= dan urutan DESC
        $s1 = Supplier::create([
            'no_supplier' => 'SP-991',
            'nama' => 'Supplier Audit Alpha',
            'tlp' => '08111111111',
            'alamat' => 'Bandung',
            'is_active' => true,
        ]);
        $s2 = Supplier::create([
            'no_supplier' => 'SP-992',
            'nama' => 'Supplier Audit Beta',
            'tlp' => '08222222222',
            'alamat' => 'Tangerang',
            'is_active' => true,
        ]);

        $supHtml = $this->actingAs($owner)->get('/master/supplier')->assertOk()->getContent();
        $this->assertLessThan(strpos($supHtml, $s1->no_supplier), strpos($supHtml, $s2->no_supplier));
        $this->actingAs($owner)->get('/master/supplier?q=Beta')->assertOk()->assertSee('Supplier Audit Beta')->assertDontSee('Supplier Audit Alpha');

        // Bahan Baku (Owner): pencarian ?q= dan urutan DESC
        $b1 = BahanBaku::create([
            'no_bahan' => 'BB-991',
            'nama_bahan' => 'Kain Audit Alpha',
            'satuan' => 'meter',
            'harga_beli' => 35000,
            'is_active' => true,
        ]);
        $b2 = BahanBaku::create([
            'no_bahan' => 'BB-992',
            'nama_bahan' => 'Kain Audit Beta',
            'satuan' => 'meter',
            'harga_beli' => 45000,
            'is_active' => true,
        ]);

        $bahanHtml = $this->actingAs($owner)->get('/master/bahan')->assertOk()->getContent();
        $this->assertLessThan(strpos($bahanHtml, $b1->no_bahan), strpos($bahanHtml, $b2->no_bahan));
        $this->actingAs($owner)->get('/master/bahan?q=Beta')->assertOk()->assertSee('Kain Audit Beta')->assertDontSee('Kain Audit Alpha');
    }

    public function test_login_rate_limiting_blocks_after_five_failed_attempts(): void
    {
        $username = 'throttle_user_'.uniqid();
        $key = 'login:'.strtolower($username).'|127.0.0.1';
        RateLimiter::clear($key);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'username' => $username,
                'password' => 'salah-terus',
            ])->assertSessionHasErrors('username');
        }

        // Percobaan ke-6 wajib terkena throttle
        $this->post('/login', [
            'username' => $username,
            'password' => 'salah-terus',
        ])->assertSessionHasErrors('username');

        $errorMsg = (string) session('errors')->first('username');
        $this->assertStringContainsString('Terlalu banyak percobaan login.', $errorMsg);

        RateLimiter::clear($key);
    }

    public function test_has_auto_number_handles_numeric_rollover_above_999(): void
    {
        Pelanggan::create([
            'no_pelanggan' => 'PL-999',
            'nama' => 'Pelanggan Batas 999',
            'tlp' => '08111111111',
            'alamat' => 'Tangerang',
            'is_active' => true,
        ]);

        $this->assertSame('PL-1000', Pelanggan::nextNoPelanggan());

        Pelanggan::create([
            'no_pelanggan' => 'PL-1000',
            'nama' => 'Pelanggan Batas 1000',
            'tlp' => '08222222222',
            'alamat' => 'Tangerang',
            'is_active' => true,
        ]);

        $this->assertSame('PL-1001', Pelanggan::nextNoPelanggan());
    }

    public function test_dashboard_pembelian_card_and_print_headers_follow_audit_standards(): void
    {
        $admin = $this->getAdmin();
        $owner = $this->getOwner();
        $today = now()->toDateString();

        // Admin tidak melihat kartu nominal Pembelian Bahan Baku di Dashboard; Owner melihatnya
        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertOk()
            ->assertDontSee('Pembelian Bahan Baku');

        $this->actingAs($owner)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Pembelian Bahan Baku');

        // Kop cetak Laporan & Pembelian tidak memuat SK Kemenkumham maupun NIB
        $this->actingAs($owner)
            ->get("/laporan/cetak?jenis=penjualan&dari={$today}&sampai={$today}")
            ->assertOk()
            ->assertDontSee('AHU-0202685')
            ->assertDontSee('2104240036065');

        $pembelian = Pembelian::first();
        if ($pembelian) {
            $this->actingAs($owner)
                ->get('/pembelian/'.$pembelian->id.'/cetak')
                ->assertOk()
                ->assertDontSee('AHU-0202685')
                ->assertDontSee('2104240036065');
        }
    }
}
