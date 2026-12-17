<?php
session_start();
require_once 'koneksi.php';

function aman($nilai) {
    return htmlspecialchars((string)$nilai, ENT_QUOTES, 'UTF-8');
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$message = '';
$edit_data = null;
$form = ['id_sampah' => '', 'nama_sampah' => '', 'satuan' => 'kg', 'harga_per_satuan' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf_token'], (string)($_POST['csrf_token'] ?? ''))) {
        http_response_code(403);
        exit('Permintaan tidak valid.');
    }
    $aksi = $_POST['aksi'] ?? '';
    $form = [
        'id_sampah'        => trim((string)($_POST['id_sampah'] ?? '')),
        'nama_sampah'      => trim((string)($_POST['nama_sampah'] ?? '')),
        'satuan'           => trim((string)($_POST['satuan'] ?? 'kg')),
        'harga_per_satuan' => trim((string)($_POST['harga_per_satuan'] ?? '')),
    ];

    if ($aksi === 'hapus' && $form['id_sampah'] !== '') {
        $stmt = $koneksi->prepare('DELETE FROM tbl_jenis_sampah_733 WHERE id_sampah = ?');
        $stmt->bind_param('s', $form['id_sampah']);
        if ($stmt->execute()) {
            header('Location: jenis_sampah.php?success=hapus');
            exit;
        }
        $message = 'Gagal menghapus jenis sampah (dipakai di detail setoran).';
        $stmt->close();
    } elseif ($aksi === 'tambah' || $aksi === 'ubah') {
        $harga = (float)$form['harga_per_satuan'];
        if ($form['id_sampah'] === '' || $form['nama_sampah'] === '' || $harga <= 0) {
            $message = 'Lengkapi jenis sampah dan harga harus lebih dari 0.';
        } elseif ($aksi === 'tambah') {
            $stmt = $koneksi->prepare('INSERT INTO tbl_jenis_sampah_733 (id_sampah, nama_sampah, satuan, harga_per_satuan) VALUES (?, ?, ?, ?)');
            $stmt->bind_param('sssd', $form['id_sampah'], $form['nama_sampah'], $form['satuan'], $harga);
            if ($stmt->execute()) {
                header('Location: jenis_sampah.php?success=tambah');
                exit;
            }
            $message = 'Gagal tambah jenis sampah: ' . $stmt->error;
            $stmt->close();
        } else {
            $stmt = $koneksi->prepare('UPDATE tbl_jenis_sampah_733 SET nama_sampah = ?, satuan = ?, harga_per_satuan = ? WHERE id_sampah = ?');
            $stmt->bind_param('ssds', $form['nama_sampah'], $form['satuan'], $harga, $form['id_sampah']);
            if ($stmt->execute()) {
                header('Location: jenis_sampah.php?success=ubah');
                exit;
            }
            $message = 'Gagal ubah jenis sampah: ' . $stmt->error;
            $stmt->close();
        }
        if ($aksi === 'ubah') {
            $edit_data = $form;
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' && isset($_GET['edit'])) {
    $stmt = $koneksi->prepare('SELECT * FROM tbl_jenis_sampah_733 WHERE id_sampah = ?');
    $stmt->bind_param('s', $_GET['edit']);
    $stmt->execute();
    $edit_data = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if ($edit_data) {
        $form = $edit_data;
    }
}

$result = $koneksi->query('SELECT * FROM tbl_jenis_sampah_733 ORDER BY id_sampah ASC');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Jenis Sampah - Bank Sampah</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Bank Sampah Kotabumi</h1>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="nasabah.php">Data Nasabah</a></li>
                <li><a href="petugas.php">Data Petugas</a></li>
                <li><a href="hadiah.php">Data Hadiah</a></li>
                <li><a href="jenis_sampah.php">Data Jenis Sampah</a></li>
                <li><a href="Setoran.php">Data Setoran</a></li>
                <li><a href="penukaran.php">Data Penukaran</a></li>
                <li><a href="detail_setoran.php">Detail Setoran</a></li>
            </ul>
        </nav>
    </header>
    <div class="layout-wrapper" style="display:flex;gap:16px;align-items:flex-start;flex-wrap:wrap;">
        <aside class="sidebar-terpisah" style="width:165px;flex-shrink:0;display:flex;flex-direction:column;gap:7px;">
  <a href="nasabah.php" style="display:block;padding:9px 11px;border-radius:5px;text-decoration:none;font-weight:600;background:#153626;color:#e8f5ee;border-left:4px solid #2d6a4f;">Data Nasabah</a>
  <a href="petugas.php" style="display:block;padding:9px 11px;border-radius:5px;text-decoration:none;font-weight:600;background:#153626;color:#e8f5ee;border-left:4px solid #2d6a4f;">Data Petugas</a>
  <a href="hadiah.php" style="display:block;padding:9px 11px;border-radius:5px;text-decoration:none;font-weight:600;background:#153626;color:#e8f5ee;border-left:4px solid #2d6a4f;">Data Hadiah</a>
  <a href="jenis_sampah.php" style="display:block;padding:9px 11px;border-radius:5px;text-decoration:none;font-weight:600;background:#1e4d35;color:#ffd166;border-left:4px solid #f4c430;">Data Jenis Sampah</a>
  <a href="Setoran.php" style="display:block;padding:9px 11px;border-radius:5px;text-decoration:none;font-weight:600;background:#153626;color:#e8f5ee;border-left:4px solid #2d6a4f;">Data Setoran</a>
  <a href="penukaran.php" style="display:block;padding:9px 11px;border-radius:5px;text-decoration:none;font-weight:600;background:#153626;color:#e8f5ee;border-left:4px solid #2d6a4f;">Data Penukaran</a>
  <a href="detail_setoran.php" style="display:block;padding:9px 11px;border-radius:5px;text-decoration:none;font-weight:600;background:#153626;color:#e8f5ee;border-left:4px solid #2d6a4f;">Detail Setoran</a>
</aside>
        <div class="container" style="flex:1;min-width:260px;">
            <h2>Data Jenis Sampah</h2>
            <?php if ($message !== ''): ?><div class="alert error"><?= aman($message) ?></div><?php endif; ?>
            <form method="POST" action="jenis_sampah.php">
                <input type="hidden" name="csrf_token" value="<?= aman($_SESSION['csrf_token']) ?>">
                <input type="hidden" name="aksi" value="<?= $edit_data ? 'ubah' : 'tambah' ?>">
                <label>ID Sampah (PK):</label>
                <input type="text" name="id_sampah" maxlength="5" value="<?= aman($form['id_sampah']) ?>" placeholder="SP001" <?= $edit_data ? 'readonly' : '' ?> required>
                <label>Nama Sampah:</label>
                <input type="text" name="nama_sampah" maxlength="30" value="<?= aman($form['nama_sampah']) ?>" required>
                <label>Satuan:</label>
                <input type="text" name="satuan" maxlength="10" value="<?= aman($form['satuan']) ?>" required>
                <label>Harga per Satuan:</label>
                <input type="number" step="0.01" min="0.01" name="harga_per_satuan" value="<?= aman($form['harga_per_satuan']) ?>" required>
                <button type="submit"><?= $edit_data ? 'Update' : 'Tambah' ?></button>
                <?php if ($edit_data): ?><a href="jenis_sampah.php">Batal</a><?php endif; ?>
            </form>
            <table>
                <thead><tr><th>ID</th><th>Nama Sampah</th><th>Satuan</th><th>Harga</th><th>Aksi</th></tr></thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= aman($row['id_sampah']) ?></td>
                                <td><?= aman($row['nama_sampah']) ?></td>
                                <td><?= aman($row['satuan']) ?></td>
                                <td><?= aman($row['harga_per_satuan']) ?></td>
                                <td>
                                    <a href="jenis_sampah.php?edit=<?= urlencode($row['id_sampah']) ?>">Edit</a>
                                    <form method="POST" action="jenis_sampah.php" style="display:inline;">
                                        <input type="hidden" name="csrf_token" value="<?= aman($_SESSION['csrf_token']) ?>">
                                        <input type="hidden" name="aksi" value="hapus">
                                        <input type="hidden" name="id_sampah" value="<?= aman($row['id_sampah']) ?>">
                                        <button type="submit" onclick="return confirm('Hapus jenis sampah ini?');">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5">Belum ada data jenis sampah.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
<?php $koneksi->close(); ?>
