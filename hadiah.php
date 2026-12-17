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
$form = ['id_hadiah' => '', 'nama_hadiah' => '', 'poin_tukar' => '', 'stok' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf_token'], (string)($_POST['csrf_token'] ?? ''))) {
        http_response_code(403);
        exit('Permintaan tidak valid.');
    }
    $aksi = $_POST['aksi'] ?? '';
    $form = [
        'id_hadiah'   => trim((string)($_POST['id_hadiah'] ?? '')),
        'nama_hadiah' => trim((string)($_POST['nama_hadiah'] ?? '')),
        'poin_tukar'  => trim((string)($_POST['poin_tukar'] ?? '')),
        'stok'        => trim((string)($_POST['stok'] ?? '')),
    ];

    if ($aksi === 'hapus' && $form['id_hadiah'] !== '') {
        $stmt = $koneksi->prepare('DELETE FROM tbl_hadiah_733 WHERE id_hadiah = ?');
        $stmt->bind_param('s', $form['id_hadiah']);
        if ($stmt->execute()) {
            header('Location: hadiah.php?success=hapus');
            exit;
        }
        $message = 'Gagal menghapus hadiah (dipakai di data penukaran).';
        $stmt->close();
    } elseif ($aksi === 'tambah' || $aksi === 'ubah') {
        $poin = (int)$form['poin_tukar'];
        $stok = (int)$form['stok'];
        if ($form['id_hadiah'] === '' || $form['nama_hadiah'] === '' || $poin <= 0 || $stok < 0) {
            $message = 'Lengkapi data hadiah dengan benar (poin > 0, stok >= 0).';
        } elseif ($aksi === 'tambah') {
            $stmt = $koneksi->prepare('INSERT INTO tbl_hadiah_733 (id_hadiah, nama_hadiah, poin_tukar, stok) VALUES (?, ?, ?, ?)');
            $stmt->bind_param('ssii', $form['id_hadiah'], $form['nama_hadiah'], $poin, $stok);
            if ($stmt->execute()) {
                header('Location: hadiah.php?success=tambah');
                exit;
            }
            $message = 'Gagal tambah hadiah: ' . $stmt->error;
            $stmt->close();
        } else {
            $stmt = $koneksi->prepare('UPDATE tbl_hadiah_733 SET nama_hadiah = ?, poin_tukar = ?, stok = ? WHERE id_hadiah = ?');
            $stmt->bind_param('siis', $form['nama_hadiah'], $poin, $stok, $form['id_hadiah']);
            if ($stmt->execute()) {
                header('Location: hadiah.php?success=ubah');
                exit;
            }
            $message = 'Gagal ubah hadiah: ' . $stmt->error;
            $stmt->close();
        }
        if ($aksi === 'ubah') {
            $edit_data = $form;
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' && isset($_GET['edit'])) {
    $stmt = $koneksi->prepare('SELECT * FROM tbl_hadiah_733 WHERE id_hadiah = ?');
    $stmt->bind_param('s', $_GET['edit']);
    $stmt->execute();
    $edit_data = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if ($edit_data) {
        $form = $edit_data;
    }
}

$result = $koneksi->query('SELECT * FROM tbl_hadiah_733 ORDER BY id_hadiah ASC');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Hadiah - Bank Sampah</title>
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
  <a href="hadiah.php" style="display:block;padding:9px 11px;border-radius:5px;text-decoration:none;font-weight:600;background:#1e4d35;color:#ffd166;border-left:4px solid #f4c430;">Data Hadiah</a>
  <a href="jenis_sampah.php" style="display:block;padding:9px 11px;border-radius:5px;text-decoration:none;font-weight:600;background:#153626;color:#e8f5ee;border-left:4px solid #2d6a4f;">Data Jenis Sampah</a>
  <a href="Setoran.php" style="display:block;padding:9px 11px;border-radius:5px;text-decoration:none;font-weight:600;background:#153626;color:#e8f5ee;border-left:4px solid #2d6a4f;">Data Setoran</a>
  <a href="penukaran.php" style="display:block;padding:9px 11px;border-radius:5px;text-decoration:none;font-weight:600;background:#153626;color:#e8f5ee;border-left:4px solid #2d6a4f;">Data Penukaran</a>
  <a href="detail_setoran.php" style="display:block;padding:9px 11px;border-radius:5px;text-decoration:none;font-weight:600;background:#153626;color:#e8f5ee;border-left:4px solid #2d6a4f;">Detail Setoran</a>
</aside>
        <div class="container" style="flex:1;min-width:260px;">
            <h2>Data Hadiah</h2>
            <?php if ($message !== ''): ?><div class="alert error"><?= aman($message) ?></div><?php endif; ?>
            <form method="POST" action="hadiah.php">
                <input type="hidden" name="csrf_token" value="<?= aman($_SESSION['csrf_token']) ?>">
                <input type="hidden" name="aksi" value="<?= $edit_data ? 'ubah' : 'tambah' ?>">
                <label>ID Hadiah (PK):</label>
                <input type="text" name="id_hadiah" maxlength="5" value="<?= aman($form['id_hadiah']) ?>" placeholder="HD001" <?= $edit_data ? 'readonly' : '' ?> required>
                <label>Nama Hadiah:</label>
                <input type="text" name="nama_hadiah" maxlength="30" value="<?= aman($form['nama_hadiah']) ?>" required>
                <label>Poin Tukar:</label>
                <input type="number" name="poin_tukar" min="1" value="<?= aman($form['poin_tukar']) ?>" required>
                <label>Stok:</label>
                <input type="number" name="stok" min="0" value="<?= aman($form['stok']) ?>" required>
                <button type="submit"><?= $edit_data ? 'Update' : 'Tambah' ?></button>
                <?php if ($edit_data): ?><a href="hadiah.php">Batal</a><?php endif; ?>
            </form>
            <table>
                <thead><tr><th>ID</th><th>Nama Hadiah</th><th>Poin</th><th>Stok</th><th>Aksi</th></tr></thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= aman($row['id_hadiah']) ?></td>
                                <td><?= aman($row['nama_hadiah']) ?></td>
                                <td><?= aman($row['poin_tukar']) ?></td>
                                <td><?= aman($row['stok']) ?></td>
                                <td>
                                    <a href="hadiah.php?edit=<?= urlencode($row['id_hadiah']) ?>">Edit</a>
                                    <form method="POST" action="hadiah.php" style="display:inline;">
                                        <input type="hidden" name="csrf_token" value="<?= aman($_SESSION['csrf_token']) ?>">
                                        <input type="hidden" name="aksi" value="hapus">
                                        <input type="hidden" name="id_hadiah" value="<?= aman($row['id_hadiah']) ?>">
                                        <button type="submit" onclick="return confirm('Hapus hadiah ini?');">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5">Belum ada data hadiah.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
<?php $koneksi->close(); ?>
