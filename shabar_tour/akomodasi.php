<?php
include 'dbst.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

// helper: flash message + redirect
function flash_and_redirect($msg = '', $color = 'green', $to = 'akomodasi.php') {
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
    $query = "INSERT INTO akomodasi
      (akomodasiid, paketid, namaakomodasi, jenisakomodasi, alamat, tipekamar, fasilitas)
      VALUES ($1, $2, $3, $4, $5, $6, $7)";
    $params = [
        $_POST['akomodasiid'],
        $_POST['paketid'],
        $_POST['namaakomodasi'],
        $_POST['jenisakomodasi'],
        $_POST['alamat'],
        $_POST['tipekamar'],
        $_POST['fasilitas']
    ];
    $res = pg_query_params($conn, $query, $params);
    if ($res) {
        flash_and_redirect('Data akomodasi berhasil ditambahkan!', 'green');
    } else {
        echo "<h3 style='color:red;'>Insert gagal: " . htmlspecialchars(pg_last_error($conn)) . "</h3>";
    }
}

// UPDATE
if (isset($_POST['update'])) {
    $query = "UPDATE akomodasi SET
        paketid = $1,
        namaakomodasi = $2,
        jenisakomodasi = $3,
        alamat = $4,
        tipekamar = $5,
        fasilitas = $6
      WHERE akomodasiid = $7";
    $params = [
        $_POST['paketid'],
        $_POST['namaakomodasi'],
        $_POST['jenisakomodasi'],
        $_POST['alamat'],
        $_POST['tipekamar'],
        $_POST['fasilitas'],
        $_POST['akomodasiid']
    ];
    $res = pg_query_params($conn, $query, $params);
    if ($res) {
        flash_and_redirect('Data akomodasi berhasil diperbarui!', 'blue');
    } else {
        echo "<h3 style='color:red;'>Update gagal: " . htmlspecialchars(pg_last_error($conn)) . "</h3>";
    }
}

// DELETE
if (isset($_GET['delete'])) {
    $res = pg_query_params($conn, "DELETE FROM akomodasi WHERE akomodasiid = $1", [$_GET['delete']]);
    if ($res) {
        flash_and_redirect('Data akomodasi berhasil dihapus!', 'red');
    } else {
        echo "<h3 style='color:red;'>Delete gagal: " . htmlspecialchars(pg_last_error($conn)) . "</h3>";
    }
}

// Ambil data untuk edit
$edit = null;
if (isset($_GET['edit'])) {
    $result = pg_query_params($conn, "SELECT * FROM akomodasi WHERE akomodasiid = $1", [$_GET['edit']]);
    $edit = pg_fetch_assoc($result);
}

// Ambil daftar paket untuk dropdown
$paket_list = pg_query($conn, "SELECT paketid, namapaket FROM paketperjalanan ORDER BY paketid ASC");

$msg = $_GET['msg'] ?? '';
$color = $_GET['c'] ?? 'green';
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>CRUD Akomodasi - Shabar Tour</title>
  <style>
    body { font-family:Arial, sans-serif; background:#f8f9fb; margin:24px; }
    .container { background:white; padding:20px; max-width:1000px; margin:auto; border-radius:8px; box-shadow:0 4px 15px rgba(0,0,0,0.06); }
    h1 { margin-top:0; }
    .notice { padding:8px 12px; margin-bottom:12px; border-radius:4px; color:white; display:inline-block; }
    form { margin-bottom:24px; }
    label { display:block; margin-top:12px; font-size:14px; color:#333; }
    input, select, textarea { width:100%; padding:8px; box-sizing:border-box; border:1px solid #ccc; border-radius:4px; }
    textarea { resize: vertical; height:60px; }
    button { padding:10px 16px; background:#007bff; color:white; border:none; border-radius:6px; cursor:pointer; }
    button.secondary { background:#6c757d; }
    table { width:100%; border-collapse:collapse; margin-top:16px; }
    th, td { padding:10px; border-bottom:1px solid #eee; text-align:left; }
    th { background:#f5f6f8; }
    a { color:#007bff; text-decoration:none; }
  </style>
</head>
<body>
  <div class="container">
    <h1>🏨 Data Akomodasi</h1>

    <?php if ($msg): ?>
      <div class="notice" style="background:<?= htmlspecialchars($color) ?>">
        <?= htmlspecialchars($msg) ?>
      </div>
    <?php endif; ?>

    <h2><?= $edit ? "✏ Edit Akomodasi" : "➕ Tambah Akomodasi" ?></h2>
    <form method="POST">
      <label>ID Akomodasi (unique)</label>
      <input type="text" name="akomodasiid" required
        value="<?= htmlspecialchars($edit['akomodasiid'] ?? '') ?>"
        <?= $edit ? 'readonly' : '' ?>>

      <label>Paket Perjalanan</label>
      <select name="paketid" required>
        <option value="">-- Pilih Paket --</option>
        <?php while ($p = pg_fetch_assoc($paket_list)): ?>
          <option value="<?= htmlspecialchars($p['paketid']) ?>"
            <?= (isset($edit) && $edit['paketid'] == $p['paketid']) ? 'selected' : '' ?>>
            <?= htmlspecialchars($p['paketid'] . " — " . $p['namapaket']) ?>
          </option>
        <?php endwhile; ?>
      </select>

      <label>Nama Akomodasi</label>
      <input type="text" name="namaakomodasi" required
        value="<?= htmlspecialchars($edit['namaakomodasi'] ?? '') ?>">

      <label>Jenis Akomodasi</label>
      <select name="jenisakomodasi" required>
        <option value="">-- Pilih Jenis --</option>
        <?php
          $jenis_list = ['Hotel', 'Apartemen', 'Guest House'];
          foreach ($jenis_list as $j) {
            $sel = (isset($edit) && $edit['jenisakomodasi'] == $j) ? 'selected' : '';
            echo "<option value=\"$j\" $sel>$j</option>";
          }
        ?>
      </select>

      <label>Alamat</label>
      <textarea name="alamat" required><?= htmlspecialchars($edit['alamat'] ?? '') ?></textarea>

      <label>Tipe Kamar</label>
      <select name="tipekamar" required>
        <option value="">-- Pilih Tipe --</option>
        <?php
          $tipe_list = ['Single', 'Double', 'Suite'];
          foreach ($tipe_list as $t) {
            $sel = (isset($edit) && $edit['tipekamar'] == $t) ? 'selected' : '';
            echo "<option value=\"$t\" $sel>$t</option>";
          }
        ?>
      </select>

      <label>Fasilitas (opsional)</label>
      <textarea name="fasilitas"><?= htmlspecialchars($edit['fasilitas'] ?? '') ?></textarea>

      <br><button type="submit" name="<?= $edit ? 'update' : 'add' ?>">
        <?= $edit ? 'Update Akomodasi' : 'Simpan Akomodasi' ?>
      </button>
      <?php if ($edit): ?>
        <a href="akomodasi.php" class="secondary" style="display:inline-block; margin-left:10px; text-decoration:none; padding:10px 16px; color:white; background:#6c757d; border-radius:6px;">Batal</a>
      <?php endif; ?>
    </form>

    <h2>📋 Daftar Akomodasi</h2>
    <table>
      <tr>
        <th>ID</th><th>Paket</th><th>Nama</th><th>Jenis</th><th>Alamat</th><th>Tipe Kamar</th><th>Fasilitas</th><th>Aksi</th>
      </tr>
      <?php
      $res = pg_query($conn,
        "SELECT a.*, p.namapaket FROM akomodasi a
         LEFT JOIN paketperjalanan p ON a.paketid = p.paketid
         ORDER BY a.akomodasiid ASC");

      while ($row = pg_fetch_assoc($res)) {
        echo "<tr>
          <td>".htmlspecialchars($row['akomodasiid'])."</td>
          <td>".htmlspecialchars($row['paketid'] . " — " . $row['namapaket'])."</td>
          <td>".htmlspecialchars($row['namaakomodasi'])."</td>
          <td>".htmlspecialchars($row['jenisakomodasi'])."</td>
          <td>".htmlspecialchars($row['alamat'])."</td>
          <td>".htmlspecialchars($row['tipekamar'])."</td>
          <td>".htmlspecialchars($row['fasilitas'])."</td>
          <td>
            <a href='?edit=".urlencode($row['akomodasiid'])."'>Edit</a> |
            <a href='?delete=".urlencode($row['akomodasiid'])."' onclick=\"return confirm('Hapus akomodasi ini?')\">Delete</a>
          </td>
        </tr>";
      }
      ?>
    </table>
  </div>
</body>
</html>
