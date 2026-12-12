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

        foreach ([
            '/dashboard',
            '/penjualan',
            '/penjualan/create',
            '/pembelian',
            '/pembelian/create',
            '/laporan',
            '/master/pelanggan',
            '/master/pelanggan/create',
            '/master/supplier',
            '/master/supplier/create',
            '/master/bahan',
            '/master/bahan/create',
            '/akun',
            '/akun/create',
        ] as $uri) {
            $this->actingAs($admin)->get($uri)->assertStatus(200);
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

    public function test_admin_can_create_pembelian_successfully(): void
    {
        $admin = $this->getAdmin();
        $supplier = Supplier::firstOrFail();
        $bahan = BahanBaku::firstOrFail();

        $response = $this->actingAs($admin)->post('/pembelian', [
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
        $admin = $this->getAdmin();

        $this->get('/login')
            ->assertStatus(200)
            ->assertSee('ph-eye', false)
            ->assertSee('aria-label', false);

        $this->actingAs($admin)
            ->get('/akun/create')
            ->assertStatus(200)
            ->assertSee('ph-eye', false)
            ->assertSee('aria-label', false);

        $this->actingAs($admin)
            ->get('/akun/'.$admin->id.'/edit')
            ->assertStatus(200)
            ->assertSee('ph-eye', false)
            ->assertSee('aria-label', false);
    }

    public function test_def03_and_fk_fix_akun_registration_date_and_safe_deletion(): void
    {
        $admin = $this->getAdmin();
        $pelanggan = Pelanggan::firstOrFail();

        $this->actingAs($admin)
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

        $this->actingAs($admin)
            ->delete('/akun/'.$usedUser->id)
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $usedUser->id]);

        // Akun yang belum terikat transaksi berhasil dihapus
        $unusedUser = User::create([
            'name' => 'Staff Baru Bebas',
            'username' => 'staff_free_'.uniqid(),
            'password' => Hash::make('password123'),
            'role' => 'owner',
        ]);

        $this->actingAs($admin)
            ->delete('/akun/'.$unusedUser->id)
            ->assertRedirect('/akun')
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('users', ['id' => $unusedUser->id]);
    }

    public function test_def04_data_master_menu_visible_for_admin_and_hidden_for_owner(): void
    {
        $admin = $this->getAdmin();
        $owner = $this->getOwner();

        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertStatus(200)
            ->assertSee('Data Master')
            ->assertSee('/master/pelanggan', false)
            ->assertSee('/master/supplier', false)
            ->assertSee('/master/bahan', false);

        $this->actingAs($owner)
            ->get('/dashboard')
            ->assertStatus(200)
            ->assertDontSee('/master/pelanggan', false)
            ->assertDontSee('/master/supplier', false)
            ->assertDontSee('/master/bahan', false);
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
        $admin = $this->getAdmin();

        $this->actingAs($admin)
            ->get('/pembelian/create')
            ->assertStatus(200)
            ->assertSee('btn-bahan-baru-modal', false);

        $res = $this->actingAs($admin)->postJson('/master/bahan/quick', [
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

    public function test_def10_terkirim_guard_blocks_unpaid_and_allows_lunas(): void
    {
        $admin = $this->getAdmin();
        $pelanggan = Pelanggan::firstOrFail();

        $penjualan = $this->createOrderViaHttp($admin, $pelanggan, 100000, 4, 50);
        $invDP = $penjualan->invoiceDP;
        $invLN = $penjualan->invoicePelunasan;

        // Status BELUM_BAYAR wajib ditolak (422 JSON & error redirect)
        $this->actingAs($admin)
            ->patchJson('/penjualan/'.$penjualan->id.'/status', ['status' => 'TERKIRIM'])
            ->assertStatus(422);

        $this->actingAs($admin)
            ->patch('/penjualan/'.$penjualan->id.'/terkirim')
            ->assertSessionHas('error');

        // Bayar DP saja -> status DP_LUNAS, tetap wajib ditolak
        $this->actingAs($admin)->post('/invoice/'.$invDP->id.'/bayar', [
            'tanggal' => now()->toDateString(),
            'jumlah' => 200000,
        ]);

        $penjualan->refresh();
        $this->assertSame('DP_LUNAS', $penjualan->status);

        $this->actingAs($admin)
            ->patchJson('/penjualan/'.$penjualan->id.'/status', ['status' => 'TERKIRIM'])
            ->assertStatus(422);

        // Lunasi Pelunasan -> status LUNAS, kini diizinkan TERKIRIM
        $this->actingAs($admin)->post('/invoice/'.$invLN->id.'/bayar', [
            'tanggal' => now()->toDateString(),
            'jumlah' => 200000,
        ]);

        $this->actingAs($admin)
            ->patchJson('/penjualan/'.$penjualan->id.'/status', ['status' => 'TERKIRIM'])
            ->assertStatus(200);

        $penjualan->refresh();
        $this->assertSame('TERKIRIM', $penjualan->status);
    }

    public function test_def11_invoice_cetak_displays_legal_kop_and_dynamic_stamp(): void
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
            ->assertSee('AHU-0202685.AH.01.30. Tahun 2024')
            ->assertSee('2104240036065')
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

    public function test_def12_penjualan_cetak_renders_atelier_production_sheet(): void
    {
        $admin = $this->getAdmin();
        $pelanggan = Pelanggan::firstOrFail();

        $penjualan = $this->createOrderViaHttp($admin, $pelanggan, 125000, 5, 50);

        $this->actingAs($admin)
            ->get('/penjualan/'.$penjualan->id.'/cetak')
            ->assertStatus(200)
            ->assertSee('Lembar Rincian Pesanan')
            ->assertSee('PT CAHAYA BINAR BERLIAN')
            ->assertSee('2104240036065')
            ->assertSee('Tangerang')
            ->assertSee('Seragam OKA Toyobo Fodu');
    }

    public function test_def13_admin_delete_penjualan_and_pembelian_with_integrity_guards(): void
    {
        $admin = $this->getAdmin();
        $owner = $this->getOwner();
        $pelanggan = Pelanggan::firstOrFail();
        $supplier = Supplier::firstOrFail();
        $bahan = BahanBaku::firstOrFail();

        // Owner ditolak (403)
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

        // Pembelian dapat dihapus oleh Admin
        $this->actingAs($admin)->post('/pembelian', [
            'supplier_id' => $supplier->id,
            'no_faktur' => 'INV-DEL-TEST',
            'tgl_beli' => now()->toDateString(),
            'items' => [
                [
                    'bahan_id' => $bahan->id,
                    'qty' => 3,
                    'harga_satuan_saat_transaksi' => 35000,
                ],
            ],
        ])->assertRedirect('/pembelian');

        $pembelian = Pembelian::where('no_faktur', 'INV-DEL-TEST')->firstOrFail();

        $this->actingAs($owner)
            ->delete('/pembelian/'.$pembelian->id)
            ->assertStatus(403);

        $this->actingAs($admin)
            ->delete('/pembelian/'.$pembelian->id)
            ->assertRedirect('/pembelian')
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('pembelian', ['id' => $pembelian->id]);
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
        $this->actingAs($this->getAdmin())
            ->get('/pembelian')
            ->assertOk()
            ->assertDontSee('Rincian Bahan');
    }

    public function test_rev9_pembelian_upload_replace_and_delete_foto_faktur(): void
    {
        Storage::fake('public');
        $admin = $this->getAdmin();
        $supplier = Supplier::firstOrFail();
        $bahan = BahanBaku::firstOrFail();

        $this->actingAs($admin)->post('/pembelian', [
            'supplier_id' => $supplier->id,
            'no_faktur' => 'INV-FOTO-001',
            'tgl_beli' => now()->toDateString(),
            'foto_faktur' => UploadedFile::fake()->image('faktur.jpg'),
            'items' => [['bahan_id' => $bahan->id, 'qty' => 1, 'harga_satuan_saat_transaksi' => 10000]],
        ])->assertRedirect('/pembelian');

        $pembelian = Pembelian::where('no_faktur', 'INV-FOTO-001')->firstOrFail();
        $this->assertNotNull($pembelian->foto_faktur);
        Storage::disk('public')->assertExists($pembelian->foto_faktur);

        $this->actingAs($admin)->get('/pembelian/'.$pembelian->id)->assertOk()->assertSee('Bukti Faktur');

        // Ganti gambar -> file lama terhapus
        $lama = $pembelian->foto_faktur;
        $this->actingAs($admin)->put('/pembelian/'.$pembelian->id, [
            'supplier_id' => $supplier->id,
            'no_faktur' => 'INV-FOTO-001',
            'tgl_beli' => now()->toDateString(),
            'foto_faktur' => UploadedFile::fake()->image('faktur-baru.png'),
        ])->assertRedirect('/pembelian/'.$pembelian->id);

        $pembelian->refresh();
        Storage::disk('public')->assertMissing($lama);
        Storage::disk('public')->assertExists($pembelian->foto_faktur);

        // File non-gambar ditolak
        $this->actingAs($admin)->put('/pembelian/'.$pembelian->id, [
            'supplier_id' => $supplier->id,
            'tgl_beli' => now()->toDateString(),
            'foto_faktur' => UploadedFile::fake()->create('virus.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors('foto_faktur');

        // Owner tidak boleh edit
        $this->actingAs($this->getOwner())->get('/pembelian/'.$pembelian->id.'/edit')->assertStatus(403);

        // Hapus pembelian -> file ikut terhapus
        $path = $pembelian->foto_faktur;
        $this->actingAs($admin)->delete('/pembelian/'.$pembelian->id)->assertRedirect('/pembelian');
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
}
