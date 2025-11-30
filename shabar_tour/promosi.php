<?php
include 'dbst.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Helper redirect
function flash($msg = '', $color = 'green', $to = 'promosi.php') {
    $url = $to . '?msg=' . urlencode($msg) . '&c=' . urlencode($color);
    header("Location: $url");
    exit;
}

// CREATE
if (isset($_POST['add'])) {
    $query = "INSERT INTO promosi
      (promosiid, paketid, judulpromo, deskripsipromo, tglmulai, tglselesai, media)
      VALUES ($1, $2, $3, $4, $5, $6, $7)";
    $params = [
        $_POST['promosiid'],
        $_POST['paketid'],
        $_POST['judulpromo'],
        $_POST['deskripsipromo'],
        $_POST['tglmulai'],
        $_POST['tglselesai'],
        $_POST['media']
    ];
    $res = pg_query_params($conn, $query, $params);
    if ($res) flash("Promosi berhasil ditambahkan!", "green");
    else echo "<h3 style='color:red;'>Insert gagal: " . pg_last_error($conn) . "</h3>";
}

// UPDATE
if (isset($_POST['update'])) {
    $query = "UPDATE promosi SET
        paketid = $1,
        judulpromo = $2,
        deskripsipromo = $3,
        tglmulai = $4,
        tglselesai = $5,
        media = $6
      WHERE promosiid = $7";
    $params = [
        $_POST['paketid'],
        $_POST['judulpromo'],
        $_POST['deskripsipromo'],
        $_POST['tglmulai'],
        $_POST['tglselesai'],
        $_POST['media'],
        $_POST['promosiid']
    ];
    $res = pg_query_params($conn, $query, $params);
    if ($res) flash("Promosi berhasil diperbarui!", "blue");
    else echo "<h3 style='color:red;'>Update gagal: " . pg_last_error($conn) . "</h3>";
}

// DELETE
if (isset($_GET['delete'])) {
    $res = pg_query_params($conn, "DELETE FROM promosi WHERE promosiid = $1", [$_GET['delete']]);
    if ($res) flash("Promosi berhasil dihapus!", "red");
    else echo "<h3 style='color:red;'>Delete gagal: " . pg_last_error($conn) . "</h3>";
}

// EDIT
$edit = null;
if (isset($_GET['edit'])) {
    $result = pg_query_params($conn, "SELECT * FROM promosi WHERE promosiid = $1", [$_GET['edit']]);
    $edit = pg_fetch_assoc($result);
}

// Ambil daftar paket perjalanan
$paket = pg_query($conn, "SELECT paketid, namapaket FROM paketperjalanan ORDER BY paketid ASC");

$msg = $_GET['msg'] ?? '';
$color = $_GET['c'] ?? 'green';
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>CRUD Promosi</title>
  <style>
    body { font-family: Arial, sans-serif; background:#f3f5f7; margin: 24px; }
    .container { background:white; padding:20px; max-width:1000px; margin:auto; border-radius:10px; box-shadow:0 4px 14px rgba(0,0,0,0.08); }
    h1 { margin-top:0; }
    .alert { padding:10px 15px; border-radius:6px; color:white; display:inline-block; margin-bottom: 15px; }
    form { margin-bottom:30px; }
    label { display:block; margin-top:12px; font-size:14px; font-weight:bold; color:#222; }
    input, select, textarea { width:100%; padding:10px; border:1px solid #ccc; border-radius:6px; margin-top:5px; }
    textarea { height:70px; resize:vertical; }
    button { margin-top:15px; background:#007bff; color:white; border:none; border-radius:6px; padding:10px 20px; cursor:pointer; }
    table { width:100%; border-collapse:collapse; margin-top:20px; }
    th, td { padding:10px; border-bottom:1px solid #eee; text-align:left; }
    th { background:#f6f7f8; }
    a { color:#007bff; text-decoration:none; }
  </style>
</head>
<body>
<div class="container">

  <h1>🎉 Data Promosi</h1>

  <?php if ($msg): ?>
    <div class="alert" style="background:<?= htmlspecialchars($color) ?>"><?= htmlspecialchars($msg) ?></div>
  <?php endif; ?>

  <h2><?= $edit ? "✏ Edit Promosi" : "➕ Tambah Promosi" ?></h2>
  <form method="POST">

    <label>ID Promosi (unique)</label>
    <input type="text" name="promosiid" required
      value="<?= htmlspecialchars($edit['promosiid'] ?? '') ?>"
      <?= $edit ? 'readonly' : '' ?>>

    <label>Paket Perjalanan</label>
    <select name="paketid" required>
        <option value="">-- Pilih Paket --</option>
        <?php while ($p = pg_fetch_assoc($paket)): ?>
            <option value="<?= $p['paketid'] ?>"
              <?= (isset($edit) && $edit['paketid'] == $p['paketid']) ? 'selected' : '' ?>>
              <?= $p['paketid'] . " — " . $p['namapaket'] ?>
            </option>
        <?php endwhile; ?>
    </select>

    <label>Judul Promo</label>
    <input type="text" name="judulpromo" required
      value="<?= htmlspecialchars($edit['judulpromo'] ?? '') ?>">

    <label>Deskripsi Promo</label>
    <textarea name="deskripsipromo"><?= htmlspecialchars($edit['deskripsipromo'] ?? '') ?></textarea>

    <label>Tanggal Mulai</label>
    <input type="date" name="tglmulai" required
      value="<?= htmlspecialchars($edit['tglmulai'] ?? '') ?>">

    <label>Tanggal Selesai</label>
    <input type="date" name="tglselesai" required
      value="<?= htmlspecialchars($edit['tglselesai'] ?? '') ?>">

    <label>Media Promosi</label>
    <select name="media" required>
      <?php
        $media_list = ["Instagram", "Website", "Brosur", "WhatsApp"];
        foreach ($media_list as $m) {
            $sel = (isset($edit) && $edit['media'] == $m) ? "selected" : "";
            echo "<option value='$m' $sel>$m</option>";
        }
      ?>
    </select>

    <button type="submit" name="<?= $edit ? 'update' : 'add' ?>">
      <?= $edit ? 'Update' : 'Simpan' ?>
    </button>

    <?php if ($edit): ?>
      <a href="promosi.php" style="margin-left:10px;">Batal</a>
    <?php endif; ?>

  </form>

  <h2>📋 Daftar Promosi</h2>
  <table>
      <tr>
        <th>ID</th>
        <th>Paket</th>
        <th>Judul</th>
        <th>Tanggal</th>
        <th>Media</th>
        <th>Aksi</th>
      </tr>

      <?php
      $res = pg_query($conn,
        "SELECT pr.*, p.namapaket 
         FROM promosi pr
         LEFT JOIN paketperjalanan p ON pr.paketid = p.paketid
         ORDER BY promosiid ASC");

      while ($row = pg_fetch_assoc($res)) {
          echo "<tr>
              <td>{$row['promosiid']}</td>
              <td>{$row['paketid']} — {$row['namapaket']}</td>
              <td>{$row['judulpromo']}</td>
              <td>{$row['tglmulai']} → {$row['tglselesai']}</td>
              <td>{$row['media']}</td>
              <td>
                <a href='?edit={$row['promosiid']}'>Edit</a> |
                <a href='?delete={$row['promosiid']}' onclick=\"return confirm('Yakin hapus promosi ini?')\">Delete</a>
              </td>
            </tr>";
      }
      ?>
  </table>

</div>
</body>
</html>
