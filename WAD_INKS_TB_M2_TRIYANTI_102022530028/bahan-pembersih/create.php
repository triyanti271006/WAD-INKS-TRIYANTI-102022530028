<?php
session_start();
include '../config/koneksi.php';

function e($text) {
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

$errors = [];
$old = ['nama_bahan' => '', 'merek' => '', 'stok' => '', 'satuan' => ''];
$satuanValid = ['kg', 'liter', 'pcs', 'botol'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['nama_bahan'] = trim($_POST['nama_bahan'] ?? '');
    $old['merek']      = trim($_POST['merek'] ?? '');
    $old['stok']       = $_POST['stok'] ?? '';
    $old['satuan']     = $_POST['satuan'] ?? '';

    if ($old['nama_bahan'] === '') {
        $errors[] = 'Nama bahan wajib diisi.';
    }
    if ($old['stok'] === '' || !ctype_digit((string) $old['stok'])) {
        $errors[] = 'Stok harus berupa angka 0 atau lebih.';
    }
    if (!in_array($old['satuan'], $satuanValid, true)) {
        $errors[] = 'Satuan wajib dipilih.';
    }

    if (empty($errors)) {
        $merek = $old['merek'] === '' ? null : $old['merek'];
        $stok  = (int) $old['stok'];

        $stmt = $conn->prepare(
            "INSERT INTO bahan_pembersihs (nama_bahan, merek, stok, satuan, created_at, updated_at)
             VALUES (?, ?, ?, ?, NOW(), NOW())"
        );
        $stmt->bind_param("ssis", $old['nama_bahan'], $merek, $stok, $old['satuan']);
        $stmt->execute();

        $_SESSION['success'] = 'Bahan pembersih berhasil ditambahkan.';
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Bahan Pembersih</title>
    <style>
        @import url('../assets/css/style.css');
    </style>
</head>

<body>

    <nav class="navbar">
        <div class="container">
            <a href="index.php">Sistem Operasional Laundry</a>
        </div>
    </nav>

    <div class="container-sm page">
        <div class="card">

            <h2>Tambah Bahan Pembersih</h2>
            <p class="muted" style="margin-bottom:24px;">Masukkan informasi bahan pembersih baru.</p>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <strong>Ada kesalahan:</strong>
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?= e($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="create.php" method="POST">

                <div class="form-group">
                    <label for="nama_bahan">Nama Bahan</label>
                    <input type="text" id="nama_bahan" name="nama_bahan"
                        value="<?= e($old['nama_bahan']) ?>" placeholder="Contoh: Deterjen" required>
                </div>

                <div class="form-group">
                    <label for="merek">Merek</label>
                    <input type="text" id="merek" name="merek"
                        value="<?= e($old['merek']) ?>" placeholder="Contoh: Rinso">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="stok">Stok</label>
                        <input type="number" id="stok" name="stok"
                            value="<?= e($old['stok']) ?>" min="0" placeholder="0" required>
                    </div>

                    <div class="form-group">
                        <label for="satuan">Satuan</label>
                        <select id="satuan" name="satuan" required>
                            <option value="">Pilih satuan</option>
                            <option value="kg" <?= $old['satuan'] === 'kg' ? 'selected' : '' ?>>Kilogram (kg)</option>
                            <option value="liter" <?= $old['satuan'] === 'liter' ? 'selected' : '' ?>>Liter</option>
                            <option value="pcs" <?= $old['satuan'] === 'pcs' ? 'selected' : '' ?>>Pcs</option>
                            <option value="botol" <?= $old['satuan'] === 'botol' ? 'selected' : '' ?>>Botol</option>
                        </select>
                    </div>
                </div>

                <div class="actions">
                    <a href="index.php" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-primary">Simpan Bahan</button>
                </div>

            </form>

        </div>
    </div>

</body>
</html>