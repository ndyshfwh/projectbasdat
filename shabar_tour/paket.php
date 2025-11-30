<?php
include 'dbst.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

function flash($msg = '', $color = 'green', $to = 'paket.php') {
    $url = $to . '?msg=' . urlencode($msg) . '&c=' . urlencode($color);
    header("Location: $url");
    exit;
}

/* ===================== CREATE ===================== */
if (isset($_POST['add'])) {
    $query = "INSERT INTO paketperjalanan 
    (paketid, namapaket, deskripsi, harga, durasi, tanggalberangkat, tanggalpulang, kuota, slottersedia)
    VALUES ($1,$2,$3,$4,$5,$6,$7,$8,$9)";

    $params = [
        $_POST['paketid'],
        $_POST['namapaket'],
        $_POST['deskripsi'],
        $_POST['harga'],
        $_POST['durasi'],
        $_POST['tanggalberangkat'],
        $_POST['tanggalpulang'],
        $_POST['kuota'],
        $_POST['slottersedia']
    ];

    $res = pg_query_params($conn, $query, $params);
    if ($res) flash("Paket berhasil ditambahkan!", "green");
    else echo "<h3 style='color:red;'>Error INSERT: " . htmlspecialchars(pg_last_error($conn)) . "</h3>";
}

/* ===================== UPDATE ===================== */
if (isset($_POST['update'])) {
    $query = "UPDATE paketperjalanan SET
        namapaket=$1, deskripsi=$2, harga=$3, durasi=$4, 
        tanggalberangkat=$5, tanggalpulang=$6, 
        kuota=$7, slottersedia=$8
        WHERE paketid=$9";

    $params = [
        $_POST['namapaket'],
        $_POST['deskripsi'],
        $_POST['harga'],
        $_POST['durasi'],
        $_POST['tanggalberangkat'],
        $_POST['tanggalpulang'],
        $_POST['kuota'],
        $_POST['slottersedia'],
        $_POST['paketid']
    ];

    $res = pg_query_params($conn, $query, $params);
    if ($res) flash("Paket berhasil diperbarui!", "blue");
    else echo "<h3 style='color:red;'>Error UPDATE: " . htmlspecialchars(pg_last_error($conn)) . "</h3>";
}

/* ===================== DELETE ===================== */
if (isset($_GET['delete'])) {
    $res = pg_query_params($conn, "DELETE FROM paketperjalanan WHERE paketid=$1", [$_GET['delete']]);
    if ($res) flash("Paket berhasil dihapus!", "red");
    else echo "<h3 style='color:red;'>Error DELETE: " . htmlspecialchars(pg_last_error($conn)) . "</h3>";
}

/* ===================== EDIT MODE ===================== */
$edit = null;
if (isset($_GET['edit'])) {
    $result = pg_query_params($conn, "SELECT * FROM paketperjalanan WHERE paketid=$1", [$_GET['edit']]);
    $edit = pg_fetch_assoc($result);
}

$msg = $_GET['msg'] ?? '';
$color = $_GET['c'] ?? 'green';

?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>CRUD Paket Perjalanan</title>
<style>
body { font-family: Arial, sans-serif; background:#f8f9fb; padding:24px; }
.container { background:#fff; padding:20px; max-width:1200px; margin:auto; border-radius:8px; box-shadow:0 4px 15px rgba(0,0,0,0.08); }
h1 { margin-top:0; }
.notice { padding:8px 12px; border-radius:4px; margin-bottom:12px; color:#fff; display:inline-block; }
.form-grid { display:grid; grid-template-columns: repeat(2, 1fr); gap:12px; }
label { font-size:14px; }
input, textarea { padding:8px; border:1px solid #ccc; border-radius:4px; width:100%; }
textarea { height:80px; resize:vertical; }
button { padding:10px 16px; border:none; border-radius:6px; color:white; cursor:pointer; }
.primary { background:#007bff; }
.secondary { background:#6c757d; }
.table { width:100%; border-collapse:collapse; margin-top:16px; }
th, td { padding:10px; border-bottom:1px solid #eee; }
th { background:#f5f6f8; }
a { color:#007bff; text-decoration:none; }
</style>
</head>
<body>

<div class="container">
<h1>🧭 Data Paket Perjalanan</h1>

<?php if ($msg): ?>
    <div class="notice" style="background:<?=htmlspecialchars($color)?>"><?=htmlspecialchars($msg)?></div>
<?php endif; ?>

<h2><?= $edit ? "Edit Paket" : "Tambah Paket" ?></h2>

<form method="POST">
<div class="form-grid">

    <div>
        <label>ID Paket</label>
        <input type="text" name="paketid" required
            value="<?= htmlspecialchars($edit['paketid'] ?? '') ?>" <?= $edit ? "readonly" : "" ?>>
    </div>

    <div>
        <label>Nama Paket</label>
        <input type="text" name="namapaket" required
            value="<?= htmlspecialchars($edit['namapaket'] ?? '') ?>">
    </div>

    <div style="grid-column: 1 / -1;">
        <label>Deskripsi</label>
        <textarea name="deskripsi"><?= htmlspecialchars($edit['deskripsi'] ?? '') ?></textarea>
    </div>

    <div>
        <label>Harga</label>
        <input type="number" name="harga" required
            value="<?= htmlspecialchars($edit['harga'] ?? '') ?>">
    </div>

    <div>
        <label>Durasi (hari)</label>
        <input type="number" name="durasi"
            value="<?= htmlspecialchars($edit['durasi'] ?? '') ?>">
    </div>

    <div>
        <label>Tanggal Berangkat</label>
        <input type="date" name="tanggalberangkat" required
            value="<?= htmlspecialchars($edit['tanggalberangkat'] ?? '') ?>">
    </div>

    <div>
        <label>Tanggal Pulang</label>
        <input type="date" name="tanggalpulang"
            value="<?= htmlspecialchars($edit['tanggalpulang'] ?? '') ?>">
    </div>

    <div>
        <label>Kuota</label>
        <input type="number" name="kuota" required
            value="<?= htmlspecialchars($edit['kuota'] ?? '') ?>">
    </div>

    <div>
        <label>Slot Tersedia</label>
        <input type="number" name="slottersedia" required
            value="<?= htmlspecialchars($edit['slottersedia'] ?? '') ?>">
    </div>

</div>

<br>
<button class="primary" type="submit" name="<?= $edit ? "update" : "add" ?>">
    <?= $edit ? "Update Paket" : "Simpan Paket" ?>
</button>

<?php if ($edit): ?>
    <a href="paket.php" class="secondary" style="padding:10px 16px; color:white;">Batal</a>
<?php endif; ?>
</form>

<h2>📋 Daftar Paket</h2>

<table class="table">
<tr>
    <th>ID</th>
    <th>Nama</th>
    <th>Harga</th>
    <th>Berangkat</th>
    <th>Pulang</th>
    <th>Kuota</th>
    <th>Slot</th>
    <th>Aksi</th>
</tr>

<?php
$result = pg_query($conn, "SELECT * FROM paketperjalanan ORDER BY paketid ASC");

while ($row = pg_fetch_assoc($result)) {
    echo "<tr>
        <td>{$row['paketid']}</td>
        <td>{$row['namapaket']}</td>
        <td>Rp " . number_format($row['harga'], 0, ',', '.') . "</td>
        <td>{$row['tanggalberangkat']}</td>
        <td>{$row['tanggalpulang']}</td>
        <td>{$row['kuota']}</td>
        <td>{$row['slottersedia']}</td>
        <td>
            <a href='?edit={$row['paketid']}'>Edit</a> |
            <a href='?delete={$row['paketid']}' onclick=\"return confirm('Hapus paket ini?')\">Delete</a>
        </td>
    </tr>";
}
?>
</table>

</div>
</body>
</html>
