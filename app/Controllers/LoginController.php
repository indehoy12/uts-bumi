<?php
require_once "app/Models/User.php";

class LoginController
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
        if(session_status() !== PHP_SESSION_ACTIVE){
            session_start();
        }
    }

    /* ================= LOGIN VIEW ================== */
    public function index()
    {
        // Jika sudah login, arahkan ke dashboard
        if(isset($_SESSION['user'])){
            header("Location: index.php?action=dashboard");
            exit;
        }

        require "app/Views/login_view.php";
    }

    /* ================= PROSES LOGIN ================= */
    public function prosesLogin()
    {
        if(empty($_POST['username']) || empty($_POST['password'])){
            echo "<script>alert('Lengkapi username dan password!');history.back();</script>";
            exit;
        }

        $user = new User($this->db);

        $username = trim($_POST['username']);
        $password = trim($_POST['password']);

        $data = $user->login($username);

        // Cek user
        if($data && $password == $data['password']){
            $_SESSION['user'] = $data;
            header("Location: index.php?action=dashboard");
            exit;
        }


        echo "<script>alert('Username atau password salah!');window.location='index.php?action=login';</script>";
    }

    /* ====================== LOGOUT ====================== */
    public function logout()
    {
        session_destroy();
        header("Location: index.php?action=login");
        exit;
    }

    public function forgotPassword()
    {
        require "app/Views/forgot_password.php";
    }

    // Step 2
    public function checkUsername()
    {
        if(empty($_POST['username'])){
            echo "<script>alert('Masukkan username!');history.back();</script>";
            exit;
        }

        $user = new User($this->db);
        $username = trim($_POST['username']);

        $cek = $user->checkUser($username);

        if($cek){
            $_SESSION['reset_username'] = $username;
            header("Location: index.php?action=resetPasswordForm");
            exit;
        }else{
            echo "<script>alert('Username tidak ditemukan!');window.location='index.php?action=forgotPassword';</script>";
        }
    }

    // Step 3
    public function resetPasswordForm()
    {
        if(!isset($_SESSION['reset_username'])){
            header("Location: index.php?action=forgotPassword");
            exit;
        }

        require "app/Views/reset_password.php";
    }

    // Step 4
   public function resetPasswordProcess()
{
    if(empty($_POST['username']) || empty($_POST['newPassword'])){
        echo "<script>alert('Lengkapi username dan password!');history.back();</script>";
        exit;
    }

    $user = new User($this->db);

    $username = $_POST['username'];
    $newPass  = $_POST['newPassword']; // tanpa hash kalau mau plain

    $update = $user->resetPassword($username, $newPass);

    if($update){
        echo "<script>alert('Password berhasil diperbarui');window.location='index.php?action=login';</script>";
    }else{
        echo "<script>alert('Gagal update password!');history.back();</script>";
    }
}


    /* =================== DASHBOARD =================== */
    public function dashboard()
    {
        if(!isset($_SESSION['user'])){
            header("Location: index.php?action=login");
            exit;
        }

        require "app/Views/dashboard.php";
    }
}
