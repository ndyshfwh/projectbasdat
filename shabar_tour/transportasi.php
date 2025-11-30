<?php
include 'dbst.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Helper redirect
function flash($msg = '', $color = 'green', $to = 'transportasi.php') {
    if ($msg !== '') {
        $url = $to . '?msg=' . urlencode($msg) . '&c=' . urlencode($color);
    } else {
        $url = $to;
    }
    header("Location: $url");
    exit;
}

// CREATE
if (isset($_POST['add'])) {
    $query = "INSERT INTO transportasi 
      (transportasiid, paketid, jenistransportasi, namatransportasi, kelas, fasilitas)
      VALUES ($1, $2, $3, $4, $5, $6)";
    $params = [
        $_POST['transportasiid'],
        $_POST['paketid'],
        $_POST['jenistransportasi'],
        $_POST['namatransportasi'],
        $_POST['kelas'],
        $_POST['fasilitas']
    ];
    $res = pg_query_params($conn, $query, $params);
    if ($res) flash("Transportasi berhasil ditambahkan!", "green");
    else echo "<h3 style='color:red;'>Insert gagal: " . pg_last_error($conn) . "</h3>";
}

// UPDATE
if (isset($_POST['update'])) {
    $query = "UPDATE transportasi SET
        paketid = $1,
        jenistransportasi = $2,
        namatransportasi = $3,
        kelas = $4,
        fasilitas = $5
      WHERE transportasiid = $6";
    $params = [
        $_POST['paketid'],
        $_POST['jenistransportasi'],
        $_POST['namatransportasi'],
        $_POST['kelas'],
        $_POST['fasilitas'],
        $_POST['transportasiid']
    ];
    $res = pg_query_params($conn, $query, $params);
    if ($res) flash("Transportasi berhasil diperbarui!", "blue");
    else echo "<h3 style='color:red;'>Update gagal: " . pg_last_error($conn) . "</h3>";
}

// DELETE
if (isset($_GET['delete'])) {
    $res = pg_query_params($conn, "DELETE FROM transportasi WHERE transportasiid = $1", [$_GET['delete']]);
    if ($res) flash("Transportasi berhasil dihapus!", "red");
    else echo "<h3 style='color:red;'>Delete gagal: " . pg_last_error($conn) . "</h3>";
}

// EDIT
$edit = null;
if (isset($_GET['edit'])) {
    $result = pg_query_params($conn, "SELECT * FROM transportasi WHERE transportasiid = $1", [$_GET['edit']]);
    $edit = pg_fetch_assoc($result);
}

// Dropdown paket perjalanan
$paket_list = pg_query($conn, "SELECT paketid, namapaket FROM paketperjalanan ORDER BY paketid ASC");

$msg = $_GET['msg'] ?? '';
$color = $_GET['c'] ?? 'green';
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>CRUD Transportasi</title>
  <style>
    body { font-family: Arial, sans-serif; background:#f3f5f7; margin: 24px; }
    .container { background:white; padding:20px; max-width:1000px; margin:auto; border-radius:10px; box-shadow:0 4px 14px rgba(0,0,0,0.08); }
    h1 { margin-top:0; }
    .alert { padding:10px 15px; border-radius:6px; color:white; display:inline-block; margin-bottom: 15px; }
    form { margin-bottom:30px; }
    label { display:block; margin-top:12px; font-size:14px; font-weight:bold; color:#222; }
    input, select, textarea { width:100%; padding:10px; border:1px solid #ccc; border-radius:6px; margin-top:5px; }
    textarea { height:60px; resize:vertical; }
    button { margin-top:15px; background:#007bff; color:white; border:none; border-radius:6px; padding:10px 20px; cursor:pointer; }
    table { width:100%; border-collapse:collapse; margin-top:20px; }
    th, td { padding:10px; border-bottom:1px solid #eee; text-align:left; }
    th { background:#f6f7f8; }
    a { color:#007bff; text-decoration:none; }
  </style>
</head>
<body>
<div class="container">

  <h1>🚌 Data Transportasi</h1>

  <?php if ($msg): ?>
    <div class="alert" style="background:<?= htmlspecialchars($color) ?>"><?= htmlspecialchars($msg) ?></div>
  <?php endif; ?>

  <h2><?= $edit ? "✏ Edit Transportasi" : "➕ Tambah Transportasi" ?></h2>
  <form method="POST">

    <label>ID Transportasi (unique)</label>
    <input type="text" name="transportasiid" required
      value="<?= htmlspecialchars($edit['transportasiid'] ?? '') ?>"
      <?= $edit ? 'readonly' : '' ?>>

    <label>Paket Perjalanan</label>
    <select name="paketid" required>
        <option value="">-- Pilih Paket --</option>
        <?php while ($p = pg_fetch_assoc($paket_list)): ?>
            <option value="<?= $p['paketid'] ?>"
              <?= (isset($edit) && $edit['paketid'] == $p['paketid']) ? 'selected' : '' ?>>
              <?= $p['paketid'] . " — " . $p['namapaket'] ?>
            </option>
        <?php endwhile; ?>
    </select>

    <label>Jenis Transportasi</label>
    <select name="jenistransportasi" required>
      <?php
        $jenis = ["Pesawat", "Bus", "Kereta", "Kapal"];
        foreach ($jenis as $j) {
            $sel = (isset($edit) && $edit['jenistransportasi'] == $j) ? "selected" : "";
            echo "<option value='$j' $sel>$j</option>";
        }
      ?>
    </select>

    <label>Nama Transportasi</label>
    <input type="text" name="namatransportasi" required
      value="<?= htmlspecialchars($edit['namatransportasi'] ?? '') ?>">

    <label>Kelas</label>
    <select name="kelas" required>
      <?php
        $kelas = ["Ekonomi", "Bisnis", "First Class", "VIP"];
        foreach ($kelas as $k) {
            $sel = (isset($edit) && $edit['kelas'] == $k) ? "selected" : "";
            echo "<option value='$k' $sel>$k</option>";
        }
      ?>
    </select>

    <label>Fasilitas (opsional)</label>
    <textarea name="fasilitas"><?= htmlspecialchars($edit['fasilitas'] ?? '') ?></textarea>

    <button type="submit" name="<?= $edit ? 'update' : 'add' ?>">
      <?= $edit ? 'Update' : 'Simpan' ?>
    </button>

    <?php if ($edit): ?>
      <a href="transportasi.php" style="margin-left:10px;">Batal</a>
    <?php endif; ?>

  </form>

  <h2>📋 Daftar Transportasi</h2>
  <table>
      <tr>
        <th>ID</th>
        <th>Paket</th>
        <th>Jenis</th>
        <th>Nama</th>
        <th>Kelas</th>
        <th>Fasilitas</th>
        <th>Aksi</th>
      </tr>

      <?php
      $res = pg_query($conn,
        "SELECT t.*, p.namapaket 
         FROM transportasi t
         LEFT JOIN paketperjalanan p ON t.paketid = p.paketid
         ORDER BY transportasiid ASC");

      while ($row = pg_fetch_assoc($res)) {
          echo "<tr>
              <td>{$row['transportasiid']}</td>
              <td>{$row['paketid']} — {$row['namapaket']}</td>
              <td>{$row['jenistransportasi']}</td>
              <td>{$row['namatransportasi']}</td>
              <td>{$row['kelas']}</td>
              <td>{$row['fasilitas']}</td>
              <td>
                <a href='?edit={$row['transportasiid']}'>Edit</a> |
                <a href='?delete={$row['transportasiid']}' onclick=\"return confirm('Yakin hapus?')\">Delete</a>
              </td>
            </tr>";
      }
      ?>
  </table>

</div>
</body>
</html>
