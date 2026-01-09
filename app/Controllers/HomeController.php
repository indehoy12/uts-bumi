<?php

require_once 'app/Models/Produk.php';
require_once 'app/Models/Pelanggan.php';
require_once 'app/Models/Transaksi.php';
require_once 'app/Models/Laporan.php';

class HomeController {

    private $db;

    public function __construct($db){
        $this->db = $db;
    }

    public function index() {

        // MODEL WAJIB DIKIRIMKAN $db
        $produk     = new Produk($this->db);
        $pelanggan  = new Pelanggan($this->db);
        $transaksi  = new Transaksi($this->db);
        $laporan  = new Laporan($this->db);

        // DATA DASHBOARD
        $data['total_produk']    = $produk->countProduk();
        $data['total_pelanggan'] = $pelanggan->countPelanggan();
        $data['total_transaksi'] = $transaksi->countTransaksi();
        $data['total_pendapatan'] = $laporan->countPendapatan();

        // DATA TAMBAHAN
        $data['top_products'] = $produk->getTopProducts();
        $data['top_buyers']   = $produk->getTopBuyers();

        extract($data);

        include 'app/Views/index.php';
    }
}
