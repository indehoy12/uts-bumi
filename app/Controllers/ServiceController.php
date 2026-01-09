<?php
require_once 'app/Models/Service.php';
require_once 'config/database.php';

class ServiceController
{
    public function daftarService()
    {
        $service = new Service();
        $data = $service->getAllService();
        require 'app/Views/service_view.php';
    }

    public function tambah()
    {
        $db = new Database();
        $conn = $db->getConnection();
        $pelanggan = $conn->query("SELECT * FROM pelanggan");
        require 'app/Views/service_form.php';
    }

    public function simpan()
    {
        $service = new Service();
        $service->tambahService($_POST);
        header("Location: index.php?action=service");
    }

    public function detail()
    {
        $id = $_GET['id'] ?? 0;
        $service = new Service();
        $data = $service->getServiceById($id);
        require "app/Views/detail_service.php";
    }

    public function edit()
    {
        $id = $_GET['id'];
        $service = new Service();

        $db = new Database();
        $conn = $db->getConnection();
        $pelanggan = $conn->query("SELECT * FROM pelanggan");

        $data = $service->getServiceById($id);
        require "app/Views/service_form.php";
    }

    public function update()
    {
        $id = $_POST['id_service'];
        $service = new Service();
        $service->updateService($id, $_POST);

        header("Location: index.php?action=service");
    }
    

    public function hapus()
    {
        $id = $_GET['id'];
        $service = new Service();
        $service->hapusService($id);
        header("Location: index.php?action=service");
    }
}
