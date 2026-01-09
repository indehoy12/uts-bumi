<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Service</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f5f9ff;
            font-family: "Inter", sans-serif;
        }

        .page-title {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 2rem;
            font-weight: 700;
            color: #0d6efd;
            margin-bottom: 20px;
        }

        .page-title i {
            font-size: 2.3rem;
        }

        .card-modern {
            border: none;
            border-radius: 18px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, .06);
        }

        .table-modern th {
            width: 260px;
            background: #f1f5ff;
            border-right: 1px solid #e2e6f0;
            font-weight: 600;
        }

        .badge {
            font-size: 14px;
            padding: 6px 12px;
        }

        .btn-warning {
            border-radius: 8px;
            font-weight: 500;
        }
    </style>
</head>

<body>

    <div class="container py-5">

        <div class="page-title">
            <i class="bi bi-tools"></i> Detail Service
        </div>

        <a href="index.php?action=service" class="btn btn-warning mb-3">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>

        <div class="card card-modern">
            <div class="card-body p-4">

                <table class="table table-modern table-bordered mb-0">

                    <tr>
                        <th>Nama Pelanggan</th>
                        <td><?= $data['nama_pelanggan'] ?></td>
                    </tr>

                    <tr>
                        <th>Tanggal Masuk</th>
                        <td><?= $data['tanggal'] ?></td>
                    </tr>

                    <tr>
                        <th>Kerusakan</th>
                        <td><?= $data['keluhan'] ?></td>
                    </tr>

                    <tr>
                        <th>Estimasi Biaya</th>
                        <td><b>Rp <?= number_format($data['biaya_service'], 0, ',', '.') ?></b></td>
                    </tr>

                    <tr>
                        <th>Status</th>
                        <td>
                            <?php
                                $statusColor = [
                                    'Masuk'   => 'secondary',
                                    'Proses'  => 'warning',
                                    'Selesai' => 'info',
                                    'Diambil' => 'success',
                                ];
                                $color = $statusColor[$data['status']] ?? 'secondary';
                            ?>
                            <span class="badge bg-<?= $color ?>">
                                <?= $data['status'] ?>
                            </span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
