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
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf_token'], (string)($_POST['csrf_token'] ?? ''))) {
        http_response_code(403);
        exit('Permintaan tidak valid.');
    }
    $aksi = $_POST['aksi'] ?? '';
    if ($aksi === 'hapus') {
        $id_detail = trim((string)($_POST['id_detail'] ?? ''));
        $stmt = $koneksi->prepare('DELETE FROM tbl_detail_setoran_733 WHERE id_detail = ?');
        $stmt->bind_param('s', $id_detail);
        $stmt->execute();
        $stmt->close();
    } elseif ($aksi === 'tambah') {
        $id_detail  = trim((string)($_POST['id_detail'] ?? ''));
        $id_setoran = trim((string)($_POST['id_setoran'] ?? ''));
        $id_sampah  = trim((string)($_POST['id_sampah'] ?? ''));
        $berat      = (float)($_POST['berat'] ?? 0);

        $hStmt = $koneksi->prepare('SELECT harga_per_satuan FROM tbl_jenis_sampah_733 WHERE id_sampah = ?');
        $hStmt->bind_param('s', $id_sampah);
        $hStmt->execute();
        $hRow = $hStmt->get_result()->fetch_assoc();
        $hStmt->close();

        if (!$hRow || $berat <= 0) {
            $message = 'Pilih jenis sampah valid dan isi berat lebih dari 0.';
        } else {
            $subtotal = round($berat * (float)$hRow['harga_per_satuan'], 2);
            $stmt = $koneksi->prepare('INSERT INTO tbl_detail_setoran_733 (id_detail, id_setoran, id_sampah, berat, subtotal) VALUES (?, ?, ?, ?, ?)');
            $stmt->bind_param('sssdd', $id_detail, $id_setoran, $id_sampah, $berat, $subtotal);
            if (!$stmt->execute()) {
                $message = 'Gagal simpan detail setoran: ' . $stmt->error;
            }
            $stmt->close();
        }
    }
}

$setoran_list = $koneksi->query('SELECT id_setoran FROM tbl_setoran_733 ORDER BY id_setoran DESC');
$sampah_list  = $koneksi->query('SELECT id_sampah, nama_sampah, harga_per_satuan FROM tbl_jenis_sampah_733 ORDER BY id_sampah ASC');
$rows = $koneksi->query('
    SELECT d.id_detail, d.id_setoran, d.id_sampah, j.nama_sampah, d.berat, d.subtotal
    FROM tbl_detail_setoran_733 d
    JOIN tbl_jenis_sampah_733 j ON d.id_sampah = j.id_sampah
    ORDER BY d.id_detail DESC
');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Setoran - Bank Sampah</title>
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
  <a href="jenis_sampah.php" style="display:block;padding:9px 11px;border-radius:5px;text-decoration:none;font-weight:600;background:#153626;color:#e8f5ee;border-left:4px solid #2d6a4f;">Data Jenis Sampah</a>
  <a href="Setoran.php" style="display:block;padding:9px 11px;border-radius:5px;text-decoration:none;font-weight:600;background:#153626;color:#e8f5ee;border-left:4px solid #2d6a4f;">Data Setoran</a>
  <a href="penukaran.php" style="display:block;padding:9px 11px;border-radius:5px;text-decoration:none;font-weight:600;background:#153626;color:#e8f5ee;border-left:4px solid #2d6a4f;">Data Penukaran</a>
  <a href="detail_setoran.php" style="display:block;padding:9px 11px;border-radius:5px;text-decoration:none;font-weight:600;background:#1e4d35;color:#ffd166;border-left:4px solid #f4c430;">Detail Setoran</a>
</aside>
        <div class="container" style="flex:1;min-width:260px;">
            <h2>Detail Setoran</h2>
            <?php if ($message !== ''): ?><div class="alert error"><?= aman($message) ?></div><?php endif; ?>
            <form method="POST" action="detail_setoran.php">
                <input type="hidden" name="csrf_token" value="<?= aman($_SESSION['csrf_token']) ?>">
                <input type="hidden" name="aksi" value="tambah">
                <label>ID Detail (PK):</label>
                <input type="text" name="id_detail" maxlength="7" placeholder="DT00001" required>
                <label>ID Setoran (FK -> tbl_setoran_733):</label>
                <select name="id_setoran" required>
                    <option value="">-- Pilih Setoran --</option>
                    <?php while ($s = $setoran_list->fetch_assoc()): ?>
                        <option value="<?= aman($s['id_setoran']) ?>"><?= aman($s['id_setoran']) ?></option>
                    <?php endwhile; ?>
                </select>
                <label>Jenis Sampah (FK -> tbl_jenis_sampah_733):</label>
                <select name="id_sampah" required>
                    <option value="">-- Pilih Jenis Sampah --</option>
                    <?php while ($j = $sampah_list->fetch_assoc()): ?>
                        <option value="<?= aman($j['id_sampah']) ?>"><?= aman($j['id_sampah'] . ' - ' . $j['nama_sampah'] . ' (Rp ' . $j['harga_per_satuan'] . ')') ?></option>
                    <?php endwhile; ?>
                </select>
                <label>Berat / Jumlah:</label>
                <input type="number" step="0.01" min="0.01" name="berat" required>
                <button type="submit">Simpan Detail</button>
            </form>
            <table>
                <thead><tr><th>ID (PK)</th><th>ID Setoran (FK)</th><th>Jenis Sampah (FK)</th><th>Berat</th><th>Subtotal</th><th>Aksi</th></tr></thead>
                <tbody>
                    <?php if ($rows && $rows->num_rows > 0): ?>
                        <?php while ($r = $rows->fetch_assoc()): ?>
                            <tr>
                                <td><?= aman($r['id_detail']) ?></td>
                                <td><?= aman($r['id_setoran']) ?></td>
                                <td><?= aman($r['id_sampah'] . ' - ' . $r['nama_sampah']) ?></td>
                                <td><?= aman($r['berat']) ?></td>
                                <td><?= aman($r['subtotal']) ?></td>
                                <td>
                                    <form method="POST" action="detail_setoran.php" style="display:inline;">
                                        <input type="hidden" name="csrf_token" value="<?= aman($_SESSION['csrf_token']) ?>">
                                        <input type="hidden" name="aksi" value="hapus">
                                        <input type="hidden" name="id_detail" value="<?= aman($r['id_detail']) ?>">
                                        <button type="submit" onclick="return confirm('Hapus detail ini?');">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6">Belum ada data detail setoran.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
<?php $koneksi->close(); ?>
