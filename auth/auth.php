<?php
require_once __DIR__ . '/../models/database.php';
require_once 'session.php';

class Auth
{
    protected $db;

    public function __construct()
    {
        $this->db = new Database();
        Session::mulai();
    }

    /* ================= DAFTAR / REGISTER ================= */
    public function daftar($data)
    {
        if ($data['password'] !== $data['konfirmasi']) {
            return "Password dan konfirmasi tidak sama";
        }

        // Cek email
        $pengguna = $this->db->table('users')
                             ->where(['email' => $data['email']])
                             ->first();

        if ($pengguna) {
            return "Email sudah terdaftar";
        }

        $passwordHash = password_hash($data['password'], PASSWORD_DEFAULT);

        return $this->db->table('users')->insert([
            'nama'     => htmlspecialchars($data['nama']),
            'email'    => htmlspecialchars($data['email']),
            'password' => $passwordHash,
            'role'     => $data['role']
        ]);
    }

    /* ================= LOGIN ================= */
    public function masuk($email, $password)
    {
        $pengguna = $this->db->table('users')
                             ->where(['email' => $email])
                             ->first();

        if (!$pengguna) {
            return "Email tidak ditemukan";
        }

        if (!password_verify($password, $pengguna['password'])) {
            return "Password salah";
        }

        Session::set('id', $pengguna['id']);
        Session::set('nama', $pengguna['nama']);
        Session::set('role', $pengguna['role']);

        return true;
    }

    /* ================= LOGOUT ================= */
    public function keluar()
    {
        Session::hapus();
    }
}
