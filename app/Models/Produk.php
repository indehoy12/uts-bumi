<?php
require_once 'config/database.php';

class Produk
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function tampilkanSemuaProduk()
    {
        $sql = "SELECT * FROM barang";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function tambahProduk($nama, $harga, $stok)
    {
        $stmt = $this->conn->prepare("INSERT INTO barang (nama, harga, stok) VALUES (?, ?, ?)");
        $stmt->bind_param("sdi", $nama, $harga, $stok);
        $stmt->execute();
    }

    public function getProdukById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM barang WHERE kode_barang = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function updateProduk($id, $nama, $harga, $stok)
    {
        $stmt = $this->conn->prepare("UPDATE barang SET nama = ?, harga = ?, stok = ? WHERE kode_barang = ?");
        $stmt->bind_param("sdii", $nama, $harga, $stok, $id);
        $stmt->execute();
    }

    public function hapusProduk($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM barang WHERE kode_barang = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }

    public function kurangiStok($kode_barang, $jumlah)
    {
        $stmt = $this->conn->prepare("
            UPDATE barang 
            SET stok = stok - ? 
            WHERE kode_barang = ? AND stok >= ?
        ");
        $stmt->bind_param("iii", $jumlah, $kode_barang, $jumlah);
        return $stmt->execute();
    }

    public function countProduk()
    {
        $sql = "SELECT COUNT(*) AS total FROM barang";
        $result = $this->conn->query($sql);
        return $result->fetch_assoc()['total'];
    }

public function getTopProducts(){
    $sql = "SELECT b.nama AS nama_barang,
                   SUM(t.jumlah) AS total_terjual
            FROM transaksi t
            JOIN barang b ON t.kode_barang = b.kode_barang
            GROUP BY t.kode_barang
            ORDER BY total_terjual DESC
            LIMIT 5";

    $res = $this->conn->query($sql);
    return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
}

public function getTopBuyers(){
    $sql = "SELECT p.nama AS nama_pelanggan,
                   SUM(t.jumlah) AS jumlah_transaksi
            FROM transaksi t
            JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan
            GROUP BY t.id_pelanggan
            ORDER BY jumlah_transaksi DESC
            LIMIT 5";

    $res = $this->conn->query($sql);
    return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
}

}
