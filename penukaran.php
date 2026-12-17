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
        $id_tukar = trim((string)($_POST['id_penukaran'] ?? ''));
        $stmt = $koneksi->prepare('DELETE FROM tbl_penukaran_733 WHERE id_penukaran = ?');
        $stmt->bind_param('s', $id_tukar);
        $stmt->execute();
        $stmt->close();
    } elseif ($aksi === 'tambah') {
        $id_tukar   = trim((string)($_POST['id_penukaran'] ?? ''));
        $id_nasabah = trim((string)($_POST['id_nasabah'] ?? ''));
        $id_hadiah  = trim((string)($_POST['id_hadiah'] ?? ''));
        $tgl_tukar  = trim((string)($_POST['tanggal_tukar'] ?? ''));
        $jml        = max(1, (int)($_POST['jumlah_tukar'] ?? 1));

        $stmt = $koneksi->prepare('INSERT INTO tbl_penukaran_733 (id_penukaran, id_nasabah, id_hadiah, tanggal_tukar, jumlah_tukar) VALUES (?, ?, ?, ?, ?)');
        $stmt->bind_param('ssssi', $id_tukar, $id_nasabah, $id_hadiah, $tgl_tukar, $jml);
        if (!$stmt->execute()) {
            $message = 'Gagal simpan penukaran: ' . $stmt->error;
        }
        $stmt->close();
    }
}

$nasabah_list = $koneksi->query('SELECT id_nasabah, nama_nasabah FROM tbl_nasabah_733 ORDER BY id_nasabah ASC');
$hadiah_list  = $koneksi->query('SELECT id_hadiah, nama_hadiah FROM tbl_hadiah_733 ORDER BY id_hadiah ASC');
$rows = $koneksi->query('
    SELECT k.id_penukaran, k.id_nasabah, n.nama_nasabah, k.id_hadiah, h.nama_hadiah, k.tanggal_tukar, k.jumlah_tukar
    FROM tbl_penukaran_733 k
    JOIN tbl_nasabah_733 n ON k.id_nasabah = n.id_nasabah
    JOIN tbl_hadiah_733 h ON k.id_hadiah = h.id_hadiah
    ORDER BY k.id_penukaran DESC
');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Penukaran - Bank Sampah</title>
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
  <a href="penukaran.php" style="display:block;padding:9px 11px;border-radius:5px;text-decoration:none;font-weight:600;background:#1e4d35;color:#ffd166;border-left:4px solid #f4c430;">Data Penukaran</a>
  <a href="detail_setoran.php" style="display:block;padding:9px 11px;border-radius:5px;text-decoration:none;font-weight:600;background:#153626;color:#e8f5ee;border-left:4px solid #2d6a4f;">Detail Setoran</a>
</aside>
        <div class="container" style="flex:1;min-width:260px;">
            <h2>Data Penukaran</h2>
            <?php if ($message !== ''): ?><div class="alert error"><?= aman($message) ?></div><?php endif; ?>
            <form method="POST" action="penukaran.php">
                <input type="hidden" name="csrf_token" value="<?= aman($_SESSION['csrf_token']) ?>">
                <input type="hidden" name="aksi" value="tambah">
                <label>ID Penukaran (PK):</label>
                <input type="text" name="id_penukaran" maxlength="7" placeholder="TK00001" required>
                <label>Nasabah (FK -> tbl_nasabah_733):</label>
                <select name="id_nasabah" required>
                    <option value="">-- Pilih Nasabah --</option>
                    <?php while ($n = $nasabah_list->fetch_assoc()): ?>
                        <option value="<?= aman($n['id_nasabah']) ?>"><?= aman($n['id_nasabah'] . ' - ' . $n['nama_nasabah']) ?></option>
                    <?php endwhile; ?>
                </select>
                <label>Hadiah (FK -> tbl_hadiah_733):</label>
                <select name="id_hadiah" required>
                    <option value="">-- Pilih Hadiah --</option>
                    <?php while ($h = $hadiah_list->fetch_assoc()): ?>
                        <option value="<?= aman($h['id_hadiah']) ?>"><?= aman($h['id_hadiah'] . ' - ' . $h['nama_hadiah']) ?></option>
                    <?php endwhile; ?>
                </select>
                <label>Tanggal Tukar:</label>
                <input type="date" name="tanggal_tukar" required>
                <label>Jumlah Tukar:</label>
                <input type="number" min="1" name="jumlah_tukar" value="1" required>
                <button type="submit">Simpan Penukaran</button>
            </form>
            <table>
                <thead><tr><th>ID (PK)</th><th>Nasabah (FK)</th><th>Hadiah (FK)</th><th>Tanggal</th><th>Jumlah</th><th>Aksi</th></tr></thead>
                <tbody>
                    <?php if ($rows && $rows->num_rows > 0): ?>
                        <?php while ($r = $rows->fetch_assoc()): ?>
                            <tr>
                                <td><?= aman($r['id_penukaran']) ?></td>
                                <td><?= aman($r['id_nasabah'] . ' - ' . $r['nama_nasabah']) ?></td>
                                <td><?= aman($r['id_hadiah'] . ' - ' . $r['nama_hadiah']) ?></td>
                                <td><?= aman($r['tanggal_tukar']) ?></td>
                                <td><?= aman($r['jumlah_tukar']) ?></td>
                                <td>
                                    <form method="POST" action="penukaran.php" style="display:inline;">
                                        <input type="hidden" name="csrf_token" value="<?= aman($_SESSION['csrf_token']) ?>">
                                        <input type="hidden" name="aksi" value="hapus">
                                        <input type="hidden" name="id_penukaran" value="<?= aman($r['id_penukaran']) ?>">
                                        <button type="submit" onclick="return confirm('Hapus penukaran ini?');">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6">Belum ada data penukaran.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
<?php $koneksi->close(); ?>
