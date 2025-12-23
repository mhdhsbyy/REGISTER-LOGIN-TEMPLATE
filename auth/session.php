<?php
class Session
{
    public static function mulai()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function set($kunci, $nilai)
    {
        $_SESSION[$kunci] = $nilai;
    }

    public static function ambil($kunci)
    {
        return $_SESSION[$kunci] ?? null;
    }

    public static function sudahLogin()
    {
        return isset($_SESSION['id']);
    }

    public static function wajibRole($role)
    {
        self::mulai();
        if (!self::sudahLogin() || self::ambil('role') !== $role) {
            header("Location: proses_login.php");
            exit;
        }
    }

    public static function arahkanSesuaiRole()
    {
        if (self::ambil('role') === 'admin') {
            header("Location: /../views/admin/dashboardAdmin.php");
        } else {
            header("Location: /../views/user/dashboardUser.php");
        }
        exit;
    }

    public static function hapus()
    {
        session_destroy();
    }
}
