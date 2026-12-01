<?php
// Controller postingan (FHY - PS-13 s.d. PS-20)
class PostinganController extends Controller {
    private function kategoriData(): array {
        $u = Kategori::getKategoriUtama();
        foreach ($u as &$k) $k['sub'] = Kategori::getSubKategori($k['id_kategori']);
        return $u;
    }
    public function bukaFormPostingan(): void {
        $this->wajibPeran();
        view('form_postingan', ['judul' => 'Buat Postingan', 'kategori' => $this->kategoriData(), 'p' => null]);
    }
    // PS-14, PS-15: validasi data wajib, unggah foto, simpan
    private function validasiDataWajib(array $d, bool $fotoWajib): array {
        $err = [];
        foreach (['judul' => 'Judul', 'deskripsi' => 'Deskripsi', 'lokasi' => 'Lokasi', 'fakultas' => 'Fakultas', 'id_kategori' => 'Kategori', 'id_subkategori' => 'Subkategori'] as $k => $n)
            if (trim($d[$k] ?? '') === '') $err[] = "$n wajib diisi.";
        if (!is_numeric($d['harga'] ?? '') || (int)$d['harga'] <= 0) $err[] = 'Harga harus lebih dari 0.';
        if ($fotoWajib && (empty($_FILES['foto_produk']['name']))) $err[] = 'Foto produk wajib diunggah.';
        return $err;
    }
    private function simpanFoto(): ?string {
        if (empty($_FILES['foto_produk']['name']) || $_FILES['foto_produk']['error'] === UPLOAD_ERR_NO_FILE) return null;
        if (in_array($_FILES['foto_produk']['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) throw new RuntimeException('Ukuran foto maksimal 5 MB.');
        if ($_FILES['foto_produk']['error'] !== UPLOAD_ERR_OK) throw new RuntimeException('Gagal mengunggah foto. Coba lagi.');
        $cfg = require CONFIG_PATH . '/config.php';
        if ($_FILES['foto_produk']['size'] > $cfg['maks_foto']) throw new RuntimeException('Ukuran foto maksimal 5 MB.');
        $ext = strtolower(pathinfo($_FILES['foto_produk']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true) || !@getimagesize($_FILES['foto_produk']['tmp_name'])) throw new RuntimeException('Foto harus berformat JPG, PNG, atau WEBP.');
        $nama = bin2hex(random_bytes(8)) . '.' . $ext;
        move_uploaded_file($_FILES['foto_produk']['tmp_name'], ROOT_PATH . '/public/uploads/' . $nama);
        return 'uploads/' . $nama;
    }
    public function publikasikanPostingan(): void {
        $id = $this->wajibPeran();
        $err = $this->validasiDataWajib($_POST, true);
        $foto = null;
        if (!$err) { try { $foto = $this->simpanFoto(); } catch (RuntimeException $e) { $err[] = $e->getMessage(); } }
        if ($err) { view('form_postingan', ['judul' => 'Buat Postingan', 'kategori' => $this->kategoriData(), 'p' => $_POST, 'errors' => $err]); return; }
        $d = $_POST + []; $d['foto_produk'] = $foto; $d['jenis_postingan'] = $this->role() === 'seller' ? 'tawaran' : 'request';   // seller: tawaran, buyer: request
        $idp = Postingan::simpanPostingan($id, $d);
        flash('ok', 'Postingan berhasil dipublikasikan.'); redirect('/postingan/' . $idp);
    }
    public function getPostinganSaya(): void {
        $id = $this->wajibPeran();
        view('postingan_saya', ['judul' => 'Postingan Saya', 'daftar' => Postingan::getPostinganBySeller($id)]);
    }
    public function getDetailPostingan(string $idp): void {
        $id = $this->wajibLogin();
        $p = Postingan::getDetailPostingan($idp);
        if (!$p || $p['status_postingan'] === 'dihapus') { http_response_code(404); view('404', ['judul' => 'Tidak ditemukan']); return; }
        view('detail_postingan', ['judul' => $p['judul'], 'p' => $p, 'sudah_bookmark' => Bookmark::cekBookmark($id, $idp), 'saya' => $id, 'role' => $this->role(), 'profil' => ProfilSeller::cari($p['id_akun'])]);
    }
    // Data awal form ubah
    public function getDataPostingan(string $idp): void {
        $id = $this->wajibPeran();
        $p = Postingan::getDetailPostingan($idp);
        if (!$p || $p['id_akun'] !== $id || $p['status_postingan'] === 'dihapus') { flash('error', 'Postingan tidak ditemukan.'); redirect('/saya'); }
        view('form_postingan', ['judul' => 'Ubah Postingan', 'kategori' => $this->kategoriData(), 'p' => $p, 'ubah' => true]);
    }
    public function ubahPostingan(string $idp): void {
        $id = $this->wajibPeran();
        $p = Postingan::getDetailPostingan($idp);
        if (!$p || $p['id_akun'] !== $id) { flash('error', 'Postingan tidak ditemukan.'); redirect('/saya'); }
        $err = $this->validasiDataWajib($_POST, false); $foto = null;
        if (!$err) { try { $foto = $this->simpanFoto(); } catch (RuntimeException $e) { $err[] = $e->getMessage(); } }
        if ($err) { view('form_postingan', ['judul' => 'Ubah Postingan', 'kategori' => $this->kategoriData(), 'p' => $_POST + ['id_postingan' => $idp, 'foto_produk' => $p['foto_produk']], 'errors' => $err, 'ubah' => true]); return; }
        $d = $_POST; $d['foto_produk'] = $foto;
        Postingan::updatePostingan($idp, $d);
        flash('ok', 'Postingan berhasil diperbarui.'); redirect('/saya');
    }
    public function hapusPostingan(string $idp): void {
        $id = $this->wajibPeran();
        $p = Postingan::getDetailPostingan($idp);
        if ($p && $p['id_akun'] === $id) { Postingan::hapusPostingan($idp); flash('ok', 'Postingan dihapus.'); }
        redirect('/saya');
    }
}
