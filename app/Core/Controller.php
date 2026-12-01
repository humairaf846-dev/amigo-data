<?php
// Kelas dasar semua controller: sesi login, role aktif, dan pengecekan akses.
abstract class Controller {
    protected function sesi(): ?array {
        if (empty($_SESSION['id_sesi'])) return null;
        $s = SesiLogin::cari($_SESSION['id_sesi']);
        return ($s && $s['status_sesi'] === 'aktif') ? $s : null;
    }
    protected function idAkun(): ?string { return $this->sesi()['id_akun'] ?? null; }
    protected function role(): ?string { return $this->sesi()['role_aktif'] ?? null; }

    protected function wajibLogin(): string {
        $id = $this->idAkun();
        if (!$id) { flash('error', 'Silakan login terlebih dahulu.'); redirect('/login'); }
        return $id;
    }
    protected function wajibRole(string $role): string {
        $id = $this->wajibLogin();
        if ($this->role() !== $role) { flash('error', "Halaman ini hanya untuk role $role."); redirect('/role'); }
        return $id;
    }
    // Wajib login dan sudah memilih role (seller atau buyer)
    protected function wajibPeran(): string {
        $id = $this->wajibLogin();
        if (!$this->role()) { redirect('/role'); }
        return $id;
    }
    protected function namaAkun(): string { return Akun::cari($this->idAkun() ?? '')['nama_pengguna'] ?? ''; }
    protected function homeRole(): string {
        return $this->role() === 'seller' ? '/home/seller' : '/home/buyer';
    }
}
