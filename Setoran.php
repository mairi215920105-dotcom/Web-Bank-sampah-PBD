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
        $id_setoran = trim((string)($_POST['id_setoran'] ?? ''));
        $stmt = $koneksi->prepare('DELETE FROM tbl_setoran_733 WHERE id_setoran = ?');
        $stmt->bind_param('s', $id_setoran);
        if (!$stmt->execute()) {
            $message = 'Gagal menghapus setoran (dipakai di detail setoran).';
        }
        $stmt->close();
    } elseif ($aksi === 'tambah') {
        $id_setoran = trim((string)($_POST['id_setoran'] ?? ''));
        $id_nasabah = trim((string)($_POST['id_nasabah'] ?? ''));
        $id_petugas = trim((string)($_POST['id_petugas'] ?? ''));
        $tgl_setor  = trim((string)($_POST['tanggal_setor'] ?? ''));
        $total      = (float)($_POST['total_harga'] ?? 0);

        $stmt = $koneksi->prepare('INSERT INTO tbl_setoran_733 (id_setoran, id_nasabah, id_petugas, tanggal_setor, total_harga) VALUES (?, ?, ?, ?, ?)');
        $stmt->bind_param('ssssd', $id_setoran, $id_nasabah, $id_petugas, $tgl_setor, $total);
        if (!$stmt->execute()) {
            $message = 'Gagal simpan setoran: ' . $stmt->error;
        }
        $stmt->close();
    }
}

$nasabah_list = $koneksi->query('SELECT id_nasabah, nama_nasabah FROM tbl_nasabah_733 ORDER BY id_nasabah ASC');
$petugas_list = $koneksi->query('SELECT id_petugas, nama_petugas FROM tbl_petugas_733 ORDER BY id_petugas ASC');
$rows = $koneksi->query('
    SELECT s.id_setoran, s.id_nasabah, n.nama_nasabah, s.id_petugas, p.nama_petugas, s.tanggal_setor, s.total_harga
    FROM tbl_setoran_733 s
    JOIN tbl_nasabah_733 n ON s.id_nasabah = n.id_nasabah
    JOIN tbl_petugas_733 p ON s.id_petugas = p.id_petugas
    ORDER BY s.id_setoran DESC
');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Setoran - Bank Sampah</title>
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
  <a href="Setoran.php" style="display:block;padding:9px 11px;border-radius:5px;text-decoration:none;font-weight:600;background:#1e4d35;color:#ffd166;border-left:4px solid #f4c430;">Data Setoran</a>
  <a href="penukaran.php" style="display:block;padding:9px 11px;border-radius:5px;text-decoration:none;font-weight:600;background:#153626;color:#e8f5ee;border-left:4px solid #2d6a4f;">Data Penukaran</a>
  <a href="detail_setoran.php" style="display:block;padding:9px 11px;border-radius:5px;text-decoration:none;font-weight:600;background:#153626;color:#e8f5ee;border-left:4px solid #2d6a4f;">Detail Setoran</a>
</aside>
        <div class="container" style="flex:1;min-width:260px;">
            <h2>Data Setoran</h2>
            <?php if ($message !== ''): ?><div class="alert error"><?= aman($message) ?></div><?php endif; ?>
            <form method="POST" action="Setoran.php">
                <input type="hidden" name="csrf_token" value="<?= aman($_SESSION['csrf_token']) ?>">
                <input type="hidden" name="aksi" value="tambah">
                <label>ID Setoran (PK):</label>
                <input type="text" name="id_setoran" maxlength="7" placeholder="ST00001" required>
                <label>Nasabah (FK -> tbl_nasabah_733):</label>
                <select name="id_nasabah" required>
                    <option value="">-- Pilih Nasabah --</option>
                    <?php while ($n = $nasabah_list->fetch_assoc()): ?>
                        <option value="<?= aman($n['id_nasabah']) ?>"><?= aman($n['id_nasabah'] . ' - ' . $n['nama_nasabah']) ?></option>
                    <?php endwhile; ?>
                </select>
                <label>Petugas (FK -> tbl_petugas_733):</label>
                <select name="id_petugas" required>
                    <option value="">-- Pilih Petugas --</option>
                    <?php while ($p = $petugas_list->fetch_assoc()): ?>
                        <option value="<?= aman($p['id_petugas']) ?>"><?= aman($p['id_petugas'] . ' - ' . $p['nama_petugas']) ?></option>
                    <?php endwhile; ?>
                </select>
                <label>Tanggal Setor:</label>
                <input type="date" name="tanggal_setor" required>
                <label>Total Harga:</label>
                <input type="number" step="0.01" min="0" name="total_harga" value="0" required>
                <button type="submit">Simpan Setoran</button>
            </form>
            <table>
                <thead><tr><th>ID (PK)</th><th>Nasabah (FK)</th><th>Petugas (FK)</th><th>Tanggal</th><th>Total</th><th>Aksi</th></tr></thead>
                <tbody>
                    <?php if ($rows && $rows->num_rows > 0): ?>
                        <?php while ($r = $rows->fetch_assoc()): ?>
                            <tr>
                                <td><?= aman($r['id_setoran']) ?></td>
                                <td><?= aman($r['id_nasabah'] . ' - ' . $r['nama_nasabah']) ?></td>
                                <td><?= aman($r['id_petugas'] . ' - ' . $r['nama_petugas']) ?></td>
                                <td><?= aman($r['tanggal_setor']) ?></td>
                                <td><?= aman($r['total_harga']) ?></td>
                                <td>
                                    <form method="POST" action="Setoran.php" style="display:inline;">
                                        <input type="hidden" name="csrf_token" value="<?= aman($_SESSION['csrf_token']) ?>">
                                        <input type="hidden" name="aksi" value="hapus">
                                        <input type="hidden" name="id_setoran" value="<?= aman($r['id_setoran']) ?>">
                                        <button type="submit" onclick="return confirm('Hapus setoran ini?');">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6">Belum ada data setoran.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
<?php $koneksi->close(); ?>
