<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Form Service - BUMI KOMPUTER</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(120deg, #cce0ff, #ffffff, #e0f7ff);
            background-size: 300% 300%;
            animation: gradientMove 15s ease-in-out infinite;
            color: #343a40;
        }
        @keyframes gradientMove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .form-wrapper {
            background: #ffffff;
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        }
        .page-title {
            font-weight: 700;
            color: #0d6efd;
        }
    </style>
</head>

<body>

<div class="container py-4">

    <div class="form-wrapper mt-4">

        <h3 class="page-title mb-3">
            <i class="bi bi-tools"></i> 
            <?= isset($data['id_service']) ? "Edit Service" : "Tambah Service" ?>
        </h3>

        <a href="index.php?action=service" class="btn btn-warning mb-3">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>

        <form method="POST" action="index.php?action=service&subaction=<?= isset($data['id_service']) ? 'update' : 'simpan' ?>">
            <?php if (isset($data['id_service'])): ?>
                <input type="hidden" name="id_service" value="<?= $data['id_service']; ?>">
            <?php endif; ?>
            <div class="form-group mb-3">
                <label class="fw-semibold">Nama Pelanggan</label>
                <select name="id_pelanggan" class="form-control" required>
                    <option value="">-- Pilih Pelanggan --</option>

                    <?php while ($row = $pelanggan->fetch_assoc()): ?>
                        <option value="<?= $row['id_pelanggan']; ?>"
                            <?= isset($data['id_pelanggan']) && $data['id_pelanggan'] == $row['id_pelanggan'] ? 'selected' : ''; ?>>
                            <?= $row['nama']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Tanggal Masuk</label>
                    <input type="date" name="tanggal" class="form-control"
                        value="<?= $data['tanggal'] ?? date('Y-m-d'); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Kerusakan / Keluhan</label>
                    <textarea name="kerusakan" class="form-control" rows="2" required><?= $data['keluhan'] ?? ''; ?></textarea>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Estimasi Biaya</label>
                    <input type="number" name="biaya" class="form-control"
                           value="<?= $data['biaya_service'] ?? '0'; ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Status</label>
                    <select name="status" class="form-select" required>
                        <?php
                        $statuses = ['Masuk', 'Proses', 'Selesai', 'Diambil'];
                        $selected = $data['status'] ?? 'Masuk';
                        foreach ($statuses as $s):
                        ?>
                        <option value="<?= $s ?>" <?= $selected == $s ? 'selected' : '' ?>>
                            <?= $s ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle"></i> Simpan
                </button>
                <button type="reset" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Reset
                </button>
            </div>

        </form>

    </div>

</div>

</body>
</html>
