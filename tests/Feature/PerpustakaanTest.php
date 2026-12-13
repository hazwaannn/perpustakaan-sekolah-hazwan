<?php

namespace Tests\Feature;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PerpustakaanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_halaman_admin_membutuhkan_login(): void
    {
        $this->get(route('admin.peminjaman.index'))->assertRedirect(route('login'));
    }

    public function test_login_petugas_berhasil_dan_salah_kata_sandi_ditolak(): void
    {
        $this->post(route('login.post'), [
            'email' => 'petugas@sekolah.test',
            'password' => 'salah',
        ])->assertSessionHasErrors('email');

        $this->post(route('login.post'), [
            'email' => 'petugas@sekolah.test',
            'password' => 'password123',
        ])->assertRedirect(route('admin.peminjaman.index'));

        $this->assertAuthenticated();
    }

    public function test_katalog_dapat_dicari_dan_difilter(): void
    {
        $kategori = Kategori::where('nama', 'Fiksi')->firstOrFail();

        $this->get(route('katalog', ['q' => 'Laskar', 'kategori' => $kategori->id]))
            ->assertOk()
            ->assertSee('Laskar Pelangi')
            ->assertDontSee('Atomic Habits');
    }

    public function test_kode_buku_duplikat_ditolak(): void
    {
        $this->actingAs(User::first());

        $this->post(route('admin.buku.store'), [
            'kategori_id' => Kategori::first()->id,
            'kode_buku' => 'B001',
            'judul' => 'Buku Duplikat',
            'penulis' => 'Penulis',
            'penerbit' => 'Penerbit',
            'tahun_terbit' => '2020',
            'stok' => 1,
        ])->assertSessionHasErrors('kode_buku');
    }

    public function test_kategori_yang_masih_memiliki_buku_tidak_dapat_dihapus(): void
    {
        $this->actingAs(User::first());
        $kategori = Kategori::where('nama', 'Fiksi')->firstOrFail();

        $this->delete(route('admin.kategori.destroy', $kategori))
            ->assertSessionHas('galat');

        $this->assertDatabaseHas('kategori', ['id' => $kategori->id]);
    }

    public function test_peminjaman_buku_stok_nol_ditolak(): void
    {
        $this->actingAs(User::first());
        $anggota = Anggota::where('status', 'aktif')->firstOrFail();
        $buku = Buku::where('stok', 0)->firstOrFail();

        $this->post(route('admin.peminjaman.store'), [
            'anggota_id' => $anggota->id,
            'buku_id' => $buku->id,
        ])->assertSessionHasErrors('buku_id');

        $this->assertDatabaseCount('peminjaman', 10);
    }

    public function test_batas_tiga_pinjaman_aktif_ditegakkan(): void
    {
        $this->actingAs(User::first());
        $anggota = Anggota::firstOrFail();

        Peminjaman::where('anggota_id', $anggota->id)->delete();

        foreach (Buku::where('stok', '>', 0)->limit(3)->get() as $buku) {
            Peminjaman::create([
                'anggota_id' => $anggota->id,
                'buku_id' => $buku->id,
                'tgl_pinjam' => today()->toDateString(),
                'tgl_jatuh_tempo' => today()->addDays(7)->toDateString(),
                'status' => 'dipinjam',
                'denda' => 0,
            ]);
        }

        $bukuKeempat = Buku::where('stok', '>', 0)
            ->whereNotIn('id', Peminjaman::where('anggota_id', $anggota->id)->pluck('buku_id'))
            ->firstOrFail();
        $stokAwal = $bukuKeempat->stok;

        $this->post(route('admin.peminjaman.store'), [
            'anggota_id' => $anggota->id,
            'buku_id' => $bukuKeempat->id,
        ])->assertSessionHasErrors('anggota_id');

        $this->assertSame($stokAwal, $bukuKeempat->fresh()->stok);
    }

    public function test_pengembalian_terlambat_tiga_hari_menghasilkan_denda_rp3000(): void
    {
        $this->actingAs(User::first());

        $anggota = Anggota::firstOrFail();
        $buku = Buku::where('kode_buku', 'B006')->firstOrFail();
        $stokAwal = $buku->stok;

        $peminjaman = Peminjaman::create([
            'anggota_id' => $anggota->id,
            'buku_id' => $buku->id,
            'tgl_pinjam' => today()->subDays(10)->toDateString(),
            'tgl_jatuh_tempo' => today()->subDays(3)->toDateString(),
            'status' => 'dipinjam',
            'denda' => 0,
        ]);

        $this->patch(route('admin.peminjaman.kembali', $peminjaman))->assertRedirect();

        $this->assertDatabaseHas('peminjaman', [
            'id' => $peminjaman->id,
            'status' => 'dikembalikan',
            'denda' => 3000,
            'tgl_kembali' => today()->toDateString(),
        ]);

        $this->assertSame($stokAwal + 1, $buku->fresh()->stok);
    }

    public function test_anggota_nonaktif_tidak_dapat_meminjam(): void
    {
        $this->actingAs(User::first());

        $anggota = Anggota::where('status', 'nonaktif')->firstOrFail();
        $buku = Buku::where('stok', '>', 0)->firstOrFail();

        $this->post(route('admin.peminjaman.store'), [
            'anggota_id' => $anggota->id,
            'buku_id' => $buku->id,
        ])->assertSessionHasErrors('anggota_id');
    }

    public function test_pencarian_dan_filter_katalog_tetap_terbawa_di_halaman_dua(): void
    {
        $kategori = Kategori::where('nama', 'Fiksi')->firstOrFail();

        foreach (range(1, 10) as $nomor) {
            Buku::create([
                'kategori_id' => $kategori->id,
                'kode_buku' => 'UJI'.str_pad((string) $nomor, 2, '0', STR_PAD_LEFT),
                'judul' => 'Uji Paginasi '.$nomor,
                'penulis' => 'Penulis Uji',
                'penerbit' => 'Penerbit Uji',
                'tahun_terbit' => 2020,
                'stok' => 1,
            ]);
        }

        $this->get(route('katalog', [
            'q' => 'Uji Paginasi',
            'kategori' => $kategori->id,
            'page' => 2,
        ]))
            ->assertOk()
            ->assertSee('Uji Paginasi', false)
            ->assertSee('Uji Paginasi 1')
            ->assertSee('q=Uji%20Paginasi', false)
            ->assertSee('kategori='.$kategori->id, false);
    }

    public function test_perpanjang_tujuh_hari_hanya_satu_kali(): void
    {
        $this->actingAs(User::first());

        $anggota = Anggota::where('status', 'aktif')->firstOrFail();
        $buku = Buku::where('kode_buku', 'B006')->firstOrFail();
        $peminjaman = Peminjaman::create([
            'anggota_id' => $anggota->id,
            'buku_id' => $buku->id,
            'tgl_pinjam' => today()->subDays(2)->toDateString(),
            'tgl_jatuh_tempo' => today()->addDays(5)->toDateString(),
            'status' => 'dipinjam',
            'denda' => 0,
        ]);

        $this->patch(route('admin.peminjaman.perpanjang', $peminjaman))
            ->assertSessionHasNoErrors();

        $this->assertSame(
            today()->addDays(12)->toDateString(),
            $peminjaman->fresh()->tgl_jatuh_tempo->toDateString()
        );

        $this->patch(route('admin.peminjaman.perpanjang', $peminjaman))
            ->assertSessionHasErrors('tgl_jatuh_tempo');
    }

    public function test_pinjaman_terlambat_tidak_dapat_diperpanjang(): void
    {
        $this->actingAs(User::first());

        $anggota = Anggota::where('status', 'aktif')->firstOrFail();
        $buku = Buku::where('kode_buku', 'B006')->firstOrFail();
        $jatuhTempo = today()->subDays(1)->toDateString();
        $peminjaman = Peminjaman::create([
            'anggota_id' => $anggota->id,
            'buku_id' => $buku->id,
            'tgl_pinjam' => today()->subDays(8)->toDateString(),
            'tgl_jatuh_tempo' => $jatuhTempo,
            'status' => 'dipinjam',
            'denda' => 0,
        ]);

        $this->patch(route('admin.peminjaman.perpanjang', $peminjaman))
            ->assertSessionHasErrors('tgl_jatuh_tempo');

        $this->assertSame($jatuhTempo, $peminjaman->fresh()->tgl_jatuh_tempo->toDateString());
    }

    public function test_laporan_periode_menampilkan_transaksi_terfilter(): void
    {
        $this->actingAs(User::first());

        $anggota = Anggota::where('status', 'aktif')->firstOrFail();
        $buku = Buku::where('kode_buku', 'B006')->firstOrFail();

        Peminjaman::create([
            'anggota_id' => $anggota->id,
            'buku_id' => $buku->id,
            'tgl_pinjam' => today()->subDays(3)->toDateString(),
            'tgl_jatuh_tempo' => today()->subDays(1)->toDateString(),
            'tgl_kembali' => today()->subDays(1)->toDateString(),
            'status' => 'dikembalikan',
            'denda' => 1000,
        ]);

        $this->get(route('admin.laporan', [
            'tanggal_awal' => today()->subDays(5)->toDateString(),
            'tanggal_akhir' => today()->toDateString(),
        ]))
            ->assertOk()
            ->assertSee($buku->judul)
            ->assertSee('Rp1.000', false);

        $this->get(route('admin.laporan', [
            'tanggal_awal' => today()->subDays(30)->toDateString(),
            'tanggal_akhir' => today()->subDays(20)->toDateString(),
        ]))
            ->assertOk()
            ->assertDontSee($buku->judul);
    }

    public function test_login_siswa_terpisah_dari_login_petugas(): void
    {
        $this->get(route('login.siswa'))->assertOk()->assertSee('Masuk sebagai siswa');

        $this->post(route('login.siswa.post'), [
            'nis' => '2026001',
            'password' => 'salah',
        ])->assertSessionHasErrors('nis');

        $this->post(route('login.siswa.post'), [
            'nis' => '2026001',
            'password' => 'password123',
        ])->assertRedirect(route('siswa.dashboard'));

        $this->assertAuthenticatedAs(Anggota::where('nis', '2026001')->firstOrFail(), 'siswa');
        $this->assertGuest('web');

        $this->get(route('admin.peminjaman.index'))->assertRedirect(route('login'));
        $this->get(route('siswa.dashboard'))->assertOk()->assertSee('Pinjam buku');
    }

    public function test_petugas_tidak_dapat_mengakses_halaman_siswa(): void
    {
        $this->actingAs(User::first());

        $this->get(route('siswa.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.peminjaman.index'))->assertOk();
    }

    public function test_siswa_dapat_meminjam_buku_sendiri_dan_batas_tiga_ditegakkan(): void
    {
        $siswa = Anggota::where('nis', '2026001')->firstOrFail();
        $this->actingAs($siswa, 'siswa');

        $buku = Buku::where('kode_buku', 'B006')->firstOrFail();
        $stokAwal = $buku->stok;

        $this->post(route('siswa.pinjam.store'), ['buku_id' => $buku->id])
            ->assertRedirect(route('siswa.dashboard'));

        $this->assertSame($stokAwal - 1, $buku->fresh()->stok);
        $this->assertSame(3, $siswa->peminjaman()->where('status', 'dipinjam')->count());

        $bukuLain = Buku::where('kode_buku', 'B011')->firstOrFail();
        $this->post(route('siswa.pinjam.store'), ['buku_id' => $bukuLain->id])
            ->assertSessionHasErrors('buku_id');
    }

    public function test_siswa_mengajukan_kembalikan_lalu_petugas_memverifikasi(): void
    {
        $siswa = Anggota::where('nis', '2026001')->firstOrFail();
        $buku = Buku::where('kode_buku', 'B001')->firstOrFail();
        $peminjaman = Peminjaman::where('anggota_id', $siswa->id)
            ->where('buku_id', $buku->id)
            ->where('status', 'dipinjam')
            ->firstOrFail();
        $stokAwal = $buku->stok;

        $this->actingAs($siswa, 'siswa');

        $this->patch(route('siswa.kembali.ajukan', $peminjaman))->assertSessionHasNoErrors();

        $this->assertNotNull($peminjaman->fresh()->tgl_diajukan_kembali);
        $this->assertSame('dipinjam', $peminjaman->fresh()->status);
        $this->assertSame($stokAwal, $buku->fresh()->stok);

        $this->get(route('siswa.dashboard'))->assertOk()->assertSee('Menunggu verifikasi');

        $this->actingAs(User::first(), 'web');
        $this->get(route('admin.peminjaman.index', ['status' => 'menunggu']))
            ->assertOk()
            ->assertSee('Menunggu verifikasi');

        $this->patch(route('admin.peminjaman.verifikasi', $peminjaman))->assertSessionHasNoErrors();

        $this->assertSame('dikembalikan', $peminjaman->fresh()->status);
        $this->assertNull($peminjaman->fresh()->tgl_diajukan_kembali);
        $this->assertNotNull($peminjaman->fresh()->tgl_kembali);
        $this->assertSame($stokAwal + 1, $buku->fresh()->stok);
    }

    public function test_register_siswa_membuat_anggota_aktif_dan_memilah_nis_unik(): void
    {
        $this->get(route('register.siswa'))->assertOk()->assertSee('Buat akun siswa');

        $this->post(route('register.siswa.post'), [
            'nis' => '2026009',
            'nama' => 'Siswa Baru',
            'kelas' => 'VIII C',
            'no_hp' => '081234567899',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('siswa.dashboard'));

        $siswa = Anggota::where('nis', '2026009')->firstOrFail();
        $this->assertSame('aktif', $siswa->status);
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('password123', $siswa->password));
        $this->assertAuthenticatedAs($siswa, 'siswa');

        $this->post(route('logout.siswa'));

        $this->post(route('register.siswa.post'), [
            'nis' => '2026009',
            'nama' => 'Siswa Duplikat',
            'kelas' => 'VIII C',
            'no_hp' => '081234567898',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertSessionHasErrors('nis');

        $this->post(route('register.siswa.post'), [
            'nis' => '2026010',
            'nama' => 'Siswa HP Salah',
            'kelas' => 'VIII C',
            'no_hp' => '08123',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertSessionHasErrors('no_hp');
    }

    public function test_pendaftaran_petugas_tidak_tersedia(): void
    {
        $this->get(route('login'))->assertOk()->assertDontSee('Daftar petugas');
        $this->get('/register')->assertNotFound();

        $this->get(route('register.siswa'))
            ->assertOk()
            ->assertDontSee('Daftar sebagai petugas')
            ->assertSee('Masuk sebagai petugas');
    }

    public function test_logo_sekolah_tampil_di_semua_halaman_utama(): void
    {
        foreach (['/', '/login', '/login-siswa', '/register-siswa'] as $url) {
            $this->get($url)->assertOk()->assertSee('logo-sekolah.jpg', false);
        }

        $this->actingAs(User::first(), 'web');
        $this->get(route('admin.peminjaman.index'))->assertOk()->assertSee('logo-sekolah.jpg', false);
        $this->get(route('admin.laporan'))->assertOk()->assertSee('logo-sekolah.jpg', false);

        $this->actingAs(Anggota::where('nis', '2026001')->firstOrFail(), 'siswa');
        $this->get(route('siswa.dashboard'))->assertOk()->assertSee('logo-sekolah.jpg', false);
        $this->get(route('siswa.pinjam'))->assertOk()->assertSee('logo-sekolah.jpg', false);
        $this->get(route('siswa.riwayat'))->assertOk()->assertSee('logo-sekolah.jpg', false);
    }

    public function test_tampilan_publik_dan_menu_memakai_gambar_buku_serta_modal_dapat_digulir(): void
    {
        $this->get(route('katalog'))
            ->assertOk()
            ->assertSee('<span class="brand-name">Perpustakaan SMK Tamansiswa 2 Jakarta</span>', false)
            ->assertDontSee('<span class="brand-name">SMK Tamansiswa 2 Jakarta</span>', false)
            ->assertSee('>Login</a>', false)
            ->assertSee('>Register</a>', false)
            ->assertDontSee('Login Petugas')
            ->assertDontSee('Login Siswa')
            ->assertDontSee('css/tokens.css', false)
            ->assertDontSee('bootstrap.min.css', false)
            ->assertSee('build/assets/app-', false)
            ->assertSee('B024.jpg', false);

        $this->get(route('login'))->assertOk()
            ->assertSee('perpustakaan.jpg', false)
            ->assertSee('Ilustrasi rak buku dan ruang baca perpustakaan sekolah');
        $this->get(route('login.siswa'))->assertOk()->assertSee('perpustakaan.jpg', false);

        $this->actingAs(User::first(), 'web');
        $this->get(route('admin.peminjaman.index'))
            ->assertOk()
            ->assertSee('modal-dialog-scrollable', false)
            ->assertSee('modal-buku', false)
            ->assertSee('/storage/sampul/', false);

        $this->actingAs(Anggota::where('nis', '2026001')->firstOrFail(), 'siswa');
        $this->get(route('siswa.pinjam'))
            ->assertOk()
            ->assertSee('pilih-buku-card', false)
            ->assertSee('/storage/sampul/', false);

        $css = (string) file_get_contents(resource_path('css/app.css'));
        $this->assertStringContainsString('@import "tailwindcss"', $css);
        $this->assertStringContainsString('@theme', $css);
        $this->assertStringContainsString('modal-dialog-scrollable .modal-body', $css);
        $this->assertStringContainsString('overflow-y-auto', $css);
        $this->assertStringContainsString('--color-daun', $css);
    }

    public function test_menu_verifikasi_aktif_tunggal_dan_peta_lokasi_tampil_di_katalog(): void
    {
        $ringkasan = route('admin.peminjaman.index');
        $verifikasi = route('admin.peminjaman.index', ['status' => 'menunggu']);

        $this->actingAs(User::first(), 'web');

        $htmlMenunggu = $this->get($verifikasi)->assertOk()->getContent();
        $this->assertMatchesRegularExpression(
            '/href="'.preg_quote($verifikasi, '/').'"\s+class="side-link is-active"\s+aria-current="page"/',
            $htmlMenunggu
        );
        $this->assertStringNotContainsString(
            'href="'.$ringkasan.'" class="side-link is-active"',
            $htmlMenunggu
        );

        $htmlRingkasan = $this->get($ringkasan)->assertOk()->getContent();
        $this->assertMatchesRegularExpression(
            '/href="'.preg_quote($ringkasan, '/').'"\s+class="side-link is-active"\s+aria-current="page"/',
            $htmlRingkasan
        );
        $this->assertStringNotContainsString(
            'href="'.$verifikasi.'" class="side-link is-active"',
            $htmlRingkasan
        );

        $this->get(route('katalog'))
            ->assertOk()
            ->assertSee('google.com/maps', false)
            ->assertSee('Peta lokasi Perpustakaan SMK Tamansiswa 2 Jakarta')
            ->assertSee('Buka di Google Maps');
    }

    public function test_cerita_buku_hanya_bisa_dibaca_siswa_yang_sudah_login(): void
    {
        $buku = Buku::where('kode_buku', 'B013')->firstOrFail();
        $cerita = (string) $buku->cerita;
        $this->assertNotSame('', $cerita);

        $this->get(route('katalog.show', $buku))
            ->assertOk()
            ->assertSee('Cerita terkunci')
            ->assertSee('Masuk sebagai siswa untuk membaca cerita buku ini.')
            ->assertDontSee($cerita);

        $this->actingAs(User::first(), 'web');
        $this->get(route('katalog.show', $buku))
            ->assertOk()
            ->assertSee('Fitur ini khusus anggota siswa')
            ->assertDontSee($cerita);

        $this->actingAs(Anggota::where('nis', '2026001')->firstOrFail(), 'siswa');
        $this->get(route('katalog.show', $buku))
            ->assertOk()
            ->assertSee('Cerita buku')
            ->assertSee($cerita)
            ->assertDontSee('Cerita terkunci');
    }

    public function test_petugas_dapat_menambah_dan_memperbarui_cerita_buku(): void
    {
        $kategori = Kategori::firstOrFail();
        $data = [
            'kategori_id' => $kategori->id,
            'kode_buku' => 'B025',
            'judul' => 'Buku Uji Cerita',
            'penulis' => 'Petugas Perpustakaan',
            'penerbit' => 'Gramedia',
            'tahun_terbit' => 2024,
            'stok' => 1,
            'cerita' => 'Cerita uji yang hanya tampil untuk siswa.',
        ];

        $this->actingAs(User::first(), 'web');

        $this->post(route('admin.buku.store'), $data)
            ->assertRedirect(route('admin.buku.index'));
        $this->assertDatabaseHas('buku', [
            'kode_buku' => 'B025',
            'cerita' => 'Cerita uji yang hanya tampil untuk siswa.',
        ]);

        $buku = Buku::where('kode_buku', 'B025')->firstOrFail();
        $data['cerita'] = 'Cerita sudah diperbarui oleh petugas.';

        $this->put(route('admin.buku.update', $buku), $data)
            ->assertRedirect(route('admin.buku.index'));
        $this->assertDatabaseHas('buku', [
            'kode_buku' => 'B025',
            'cerita' => 'Cerita sudah diperbarui oleh petugas.',
        ]);
    }
}
