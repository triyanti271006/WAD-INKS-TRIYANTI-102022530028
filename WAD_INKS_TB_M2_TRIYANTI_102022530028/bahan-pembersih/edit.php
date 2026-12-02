<?php
session_start();
include '../config/koneksi.php';

function e($text) {
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);

$stmt = $conn->prepare("SELECT * FROM bahan_pembersihs WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$bahanPembersih = $stmt->get_result()->fetch_assoc();

if (!$bahanPembersih) {
    http_response_code(404);
    die('Data tidak ditemukan. <a href="index.php">Kembali</a>');
}

$errors = [];
$old = [
    'nama_bahan' => $bahanPembersih['nama_bahan'],
    'merek'      => $bahanPembersih['merek'] ?? '',
    'stok'       => $bahanPembersih['stok'],
    'satuan'     => $bahanPembersih['satuan'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['nama_bahan'] = trim($_POST['nama_bahan'] ?? '');
    $old['merek']      = trim($_POST['merek'] ?? '');
    $old['stok']       = $_POST['stok'] ?? '';
    $old['satuan']     = trim($_POST['satuan'] ?? '');

    if ($old['nama_bahan'] === '') {
        $errors[] = 'Nama bahan wajib diisi.';
    }
    if ($old['stok'] === '' || !ctype_digit((string) $old['stok'])) {
        $errors[] = 'Stok harus berupa angka 0 atau lebih.';
    }
    if ($old['satuan'] === '') {
        $errors[] = 'Satuan wajib diisi.';
    }

    if (empty($errors)) {
        $merek = $old['merek'] === '' ? null : $old['merek'];
        $stok  = (int) $old['stok'];

        $stmt = $conn->prepare(
            "UPDATE bahan_pembersihs
             SET nama_bahan = ?, merek = ?, stok = ?, satuan = ?, updated_at = NOW()
             WHERE id = ?"
        );
        $stmt->bind_param("ssisi", $old['nama_bahan'], $merek, $stok, $old['satuan'], $id);
        $stmt->execute();

        $_SESSION['success'] = 'Bahan pembersih berhasil diperbarui.';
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
    <title>Edit Bahan Pembersih</title>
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

            <h2 style="margin-bottom:24px;">Edit Bahan Pembersih</h2>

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

            <form action="edit.php?id=<?= $id ?>" method="POST">
                <input type="hidden" name="id" value="<?= $id ?>">

                <div class="form-group">
                    <label for="nama_bahan">Nama Bahan</label>
                    <input type="text" id="nama_bahan" name="nama_bahan" value="<?= e($old['nama_bahan']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="merek">Merek</label>
                    <input type="text" id="merek" name="merek" value="<?= e($old['merek']) ?>"required>
                </div>

                <div class="form-group">
                    <label for="stok">Stok</label>
                    <input type="number" id="stok" name="stok" value="<?= e($old['stok']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="satuan">Satuan</label>
                    <input type="text" id="satuan" name="satuan" value="<?= e($old['satuan']) ?>" required>
                </div>

                <div class="actions">
                    <a href="index.php" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>

            </form>

        </div>
    </div>

</body>
</html>