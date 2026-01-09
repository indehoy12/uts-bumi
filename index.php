<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

require_once 'config/database.php';
require_once 'app/Controllers/LoginController.php';
require_once 'app/Controllers/HomeController.php';
require_once 'app/Controllers/ProdukController.php';
require_once 'app/Controllers/PelangganController.php';
require_once 'app/Controllers/TransaksiController.php';
require_once 'app/Controllers/LaporanController.php';
require_once 'app/Controllers/ServiceController.php';

$db = (new Database())->getConnection();

$action = isset($_GET['action']) ? $_GET['action'] : 'login';

$except = [
    'login', 'prosesLogin', 'logout',
    'forgotPassword', 'checkUsername',
    'resetPasswordForm', 'resetPasswordProcess'
];

if (!isset($_SESSION['user'])) {
    if (!in_array($action, $except)) {
        header("Location: index.php?action=login");
        exit;
    }
}

switch ($action) {

    case 'login':
        (new LoginController($db))->index();
        break;

    case 'prosesLogin':
        (new LoginController($db))->prosesLogin();
        break;

    case 'logout':
        (new LoginController($db))->logout();
        break;

    case 'forgotPassword':
        (new LoginController($db))->forgotPassword();
        break;

    case 'checkUsername':
        (new LoginController($db))->checkUsername();
        break;

    case 'resetPasswordForm':
        (new LoginController($db))->resetPasswordForm();
        break;

    case 'resetPasswordProcess':
        (new LoginController($db))->resetPasswordProcess();
        break;

    /* ---------------------------------
       DASHBOARD
    --------------------------------- */
case 'dashboard':
case 'index':
        (new HomeController($db))->index();
        break;


    /* ---------------------------------
       PRODUK
    --------------------------------- */
    case 'produk':
        $controller = new ProdukController();
        $sub = isset($_GET['subaction']) ? $_GET['subaction'] : 'daftarProduk';

        switch ($sub) {
            case 'daftarProduk': $controller->daftarProduk(); break;
            case 'tambah':       $controller->tambah(); break;
            case 'simpan':       $controller->simpan(); break;
            case 'edit':         $controller->edit(); break;
            case 'update':       $controller->update(); break;
            case 'hapus':        $controller->hapus(); break;
            default: echo "Aksi produk tidak ditemukan!";
        }
        break;

    /* ---------------------------------
       PELANGGAN
    --------------------------------- */
    case 'pelanggan':
        $controller = new PelangganController();
        $sub = isset($_GET['subaction']) ? $_GET['subaction'] : 'daftarPelanggan';

        switch ($sub) {
            case 'daftarPelanggan': $controller->daftarPelanggan(); break;
            case 'tambah':          $controller->tambah(); break;
            case 'simpan':          $controller->simpan(); break;
            case 'edit':            $controller->edit(); break;
            case 'update':          $controller->update(); break;
            case 'hapus':           $controller->hapus(); break;
            default: echo "Aksi pelanggan tidak ditemukan!";
        }
        break;

    /* ---------------------------------
       TRANSAKSI
    --------------------------------- */
    case 'transaksi':
        $controller = new TransaksiController();
        $sub = isset($_GET['subaction']) ? $_GET['subaction'] : 'daftarTransaksi';

        switch ($sub) {
            case 'daftarTransaksi': $controller->daftarTransaksi(); break;
            case 'tambah':          $controller->tambah(); break;
            case 'simpan':          $controller->simpan(); break;
            case 'hapus':           $controller->hapus($_GET['id'] ?? null); break;
            default: $controller->daftarTransaksi();
        }
        break;

    case 'detail_transaksi':
        (new TransaksiController())->detail();
        break;

    case 'cetak_nota':
        require_once 'app/Controllers/CetakNotaController.php';
        (new CetakNotaController())->cetak();
        break;
    
    /* ---------------------------------
   SERVICE
--------------------------------- */
case 'service':
    $controller = new ServiceController();
    $sub = $_GET['subaction'] ?? 'daftarService';

    switch ($sub) {
        case 'daftarService':
            $controller->daftarService();
            break;
        case 'tambah':
            $controller->tambah();
            break;
        case 'simpan':
            $controller->simpan();
            break;
        case 'edit':
            $controller->edit();
            break;
        case 'update':
            $controller->update();
            break;
        case 'hapus':
            $controller->hapus($_GET['id']);
            break;
        case 'detail':
            $controller->detail();
            break;
        default:
            echo "Aksi service tidak ditemukan!";
    }
    break;


    /* ---------------------------------
       LAPORAN
    --------------------------------- */
       case 'laporan':
        $controller = new LaporanController();
        $sub = $_GET['subaction'] ?? 'index';

        switch ($sub) {
            case 'index':  $controller->index(); break;
            case 'filter': $controller->filter(); break;
            default: echo "Aksi laporan tidak ditemukan!";
        }
        break;

    /* ---------------------------------
       DEFAULT
    --------------------------------- */
    default:
        (new LoginController($db))->index();
        break;
}

?>
