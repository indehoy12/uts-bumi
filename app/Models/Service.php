<?php
class Service
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAllService()
    {
        $query = "
            SELECT 
                s.id_service,
                s.id_group,
                s.id_pelanggan,
                p.nama AS nama_pelanggan,
                s.tanggal,
                s.keluhan,
                s.biaya_service,
                s.status
            FROM service s
            JOIN pelanggan p ON p.id_pelanggan = s.id_pelanggan
            ORDER BY s.id_service ASC
        ";

        return $this->conn->query($query);
    }


    public function tambahService($data)
    {
        date_default_timezone_set('Asia/Jakarta');

        $result = $this->conn->query("SELECT MAX(id_group) AS maxGroup FROM service");
        $row = $result->fetch_assoc();
        $newGroup = $row['maxGroup'] + 1;

        $keluhan = $data['kerusakan'] ?? '';
        $biaya = $data['biaya'] ?? 0;

        $tanggal = !empty($data['tanggal']) ? $data['tanggal'] : date("Y-m-d H:i:s");

        // Jika input adalah format tanggal saja (Y-m-d)
        if (strlen($tanggal) == 10) {
            $tanggal .= ' ' . date("H:i:s");
        }

        $query = "INSERT INTO service(id_group, id_pelanggan, tanggal, keluhan, biaya_service, status)
                VALUES (?,?,?,?,?,?)";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param(
            "iissis",
            $newGroup,
            $data['id_pelanggan'],
            $tanggal,
            $keluhan,
            $biaya,
            $data['status']
        );

        return $stmt->execute();
    }

    public function getServiceById($id)
    {
        $query = "SELECT s.*, p.nama AS nama_pelanggan
                  FROM service s
                  JOIN pelanggan p ON s.id_pelanggan = p.id_pelanggan
                  WHERE id_service = ?";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    public function updateService($id, $data)
    {
        date_default_timezone_set('Asia/Jakarta');

        $keluhan = $data['kerusakan'] ?? '';
        $biaya = $data['biaya'] ?? 0;

        $tanggal = !empty($data['tanggal']) ? $data['tanggal'] : date("Y-m-d H:i:s");

        if (strlen($tanggal) == 10) {
            $tanggal .= ' ' . date("H:i:s");
        }

        $query = "UPDATE service SET
                    id_group = ?,
                    id_pelanggan = ?,
                    tanggal = ?,
                    keluhan = ?,
                    biaya_service = ?,
                    status = ?
                WHERE id_service = ?";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param(
            "iissisi",
            $data['id_group'],
            $data['id_pelanggan'],
            $tanggal,
            $keluhan,
            $biaya,
            $data['status'],
            $id
        );

        return $stmt->execute();
    }

    public function hapusService($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM service WHERE id_service = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
