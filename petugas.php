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
$form = ['id_petugas' => '', 'nama_petugas' => '', 'jabatan' => '', 'no_hp' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf_token'], (string)($_POST['csrf_token'] ?? ''))) {
        http_response_code(403);
        exit('Permintaan tidak valid.');
    }
    $aksi = $_POST['aksi'] ?? '';
    $form = [
        'id_petugas'   => trim((string)($_POST['id_petugas'] ?? '')),
        'nama_petugas' => trim((string)($_POST['nama_petugas'] ?? '')),
        'jabatan'      => trim((string)($_POST['jabatan'] ?? '')),
        'no_hp'        => trim((string)($_POST['no_hp'] ?? '')),
    ];

    if ($aksi === 'hapus' && $form['id_petugas'] !== '') {
        $stmt = $koneksi->prepare('DELETE FROM tbl_petugas_733 WHERE id_petugas = ?');
        $stmt->bind_param('s', $form['id_petugas']);
        if ($stmt->execute()) {
            header('Location: petugas.php?success=hapus');
            exit;
        }
        $message = 'Gagal menghapus petugas (dipakai di data setoran).';
        $stmt->close();
    } elseif ($aksi === 'tambah' || $aksi === 'ubah') {
        if (in_array('', $form, true)) {
            $message = 'Semua field petugas wajib diisi!';
        } elseif (!preg_match('/^[0-9]{10,13}$/', $form['no_hp'])) {
            $message = 'Nomor HP harus 10-13 digit angka.';
        } elseif ($aksi === 'tambah') {
            $stmt = $koneksi->prepare('INSERT INTO tbl_petugas_733 (id_petugas, nama_petugas, jabatan, no_hp) VALUES (?, ?, ?, ?)');
            $stmt->bind_param('ssss', $form['id_petugas'], $form['nama_petugas'], $form['jabatan'], $form['no_hp']);
            if ($stmt->execute()) {
                header('Location: petugas.php?success=tambah');
                exit;
            }
            $message = 'Gagal tambah petugas: ' . $stmt->error;
            $stmt->close();
        } else {
            $stmt = $koneksi->prepare('UPDATE tbl_petugas_733 SET nama_petugas = ?, jabatan = ?, no_hp = ? WHERE id_petugas = ?');
            $stmt->bind_param('ssss', $form['nama_petugas'], $form['jabatan'], $form['no_hp'], $form['id_petugas']);
            if ($stmt->execute()) {
                header('Location: petugas.php?success=ubah');
                exit;
            }
            $message = 'Gagal ubah petugas: ' . $stmt->error;
            $stmt->close();
        }
        if ($aksi === 'ubah') {
            $edit_data = $form;
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' && isset($_GET['edit'])) {
    $stmt = $koneksi->prepare('SELECT * FROM tbl_petugas_733 WHERE id_petugas = ?');
    $stmt->bind_param('s', $_GET['edit']);
    $stmt->execute();
    $edit_data = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if ($edit_data) {
        $form = $edit_data;
    }
}

$result = $koneksi->query('SELECT * FROM tbl_petugas_733 ORDER BY id_petugas ASC');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Petugas - Bank Sampah</title>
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
  <a href="petugas.php" style="display:block;padding:9px 11px;border-radius:5px;text-decoration:none;font-weight:600;background:#1e4d35;color:#ffd166;border-left:4px solid #f4c430;">Data Petugas</a>
  <a href="hadiah.php" style="display:block;padding:9px 11px;border-radius:5px;text-decoration:none;font-weight:600;background:#153626;color:#e8f5ee;border-left:4px solid #2d6a4f;">Data Hadiah</a>
  <a href="jenis_sampah.php" style="display:block;padding:9px 11px;border-radius:5px;text-decoration:none;font-weight:600;background:#153626;color:#e8f5ee;border-left:4px solid #2d6a4f;">Data Jenis Sampah</a>
  <a href="Setoran.php" style="display:block;padding:9px 11px;border-radius:5px;text-decoration:none;font-weight:600;background:#153626;color:#e8f5ee;border-left:4px solid #2d6a4f;">Data Setoran</a>
  <a href="penukaran.php" style="display:block;padding:9px 11px;border-radius:5px;text-decoration:none;font-weight:600;background:#153626;color:#e8f5ee;border-left:4px solid #2d6a4f;">Data Penukaran</a>
  <a href="detail_setoran.php" style="display:block;padding:9px 11px;border-radius:5px;text-decoration:none;font-weight:600;background:#153626;color:#e8f5ee;border-left:4px solid #2d6a4f;">Detail Setoran</a>
</aside>
        <div class="container" style="flex:1;min-width:260px;">
            <h2>Data Petugas</h2>
            <?php if ($message !== ''): ?><div class="alert error"><?= aman($message) ?></div><?php endif; ?>
            <form method="POST" action="petugas.php">
                <input type="hidden" name="csrf_token" value="<?= aman($_SESSION['csrf_token']) ?>">
                <input type="hidden" name="aksi" value="<?= $edit_data ? 'ubah' : 'tambah' ?>">
                <label>ID Petugas (PK):</label>
                <input type="text" name="id_petugas" maxlength="5" value="<?= aman($form['id_petugas']) ?>" placeholder="PT001" <?= $edit_data ? 'readonly' : '' ?> required>
                <label>Nama Petugas:</label>
                <input type="text" name="nama_petugas" maxlength="25" value="<?= aman($form['nama_petugas']) ?>" required>
                <label>Jabatan:</label>
                <input type="text" name="jabatan" maxlength="20" value="<?= aman($form['jabatan']) ?>" required>
                <label>No. HP:</label>
                <input type="tel" name="no_hp" maxlength="13" minlength="10" pattern="[0-9]{10,13}" value="<?= aman($form['no_hp']) ?>" required>
                <button type="submit"><?= $edit_data ? 'Update' : 'Tambah' ?></button>
                <?php if ($edit_data): ?><a href="petugas.php">Batal</a><?php endif; ?>
            </form>
            <table>
                <thead><tr><th>ID</th><th>Nama Petugas</th><th>Jabatan</th><th>No. HP</th><th>Aksi</th></tr></thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= aman($row['id_petugas']) ?></td>
                                <td><?= aman($row['nama_petugas']) ?></td>
                                <td><?= aman($row['jabatan']) ?></td>
                                <td><?= aman($row['no_hp']) ?></td>
                                <td>
                                    <a href="petugas.php?edit=<?= urlencode($row['id_petugas']) ?>">Edit</a>
                                    <form method="POST" action="petugas.php" style="display:inline;">
                                        <input type="hidden" name="csrf_token" value="<?= aman($_SESSION['csrf_token']) ?>">
                                        <input type="hidden" name="aksi" value="hapus">
                                        <input type="hidden" name="id_petugas" value="<?= aman($row['id_petugas']) ?>">
                                        <button type="submit" onclick="return confirm('Hapus petugas ini?');">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5">Belum ada data petugas.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
<?php $koneksi->close(); ?>
