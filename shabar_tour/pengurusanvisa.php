<?php
include 'dbst.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

// FLASH MSG
function flash($msg = '', $c = 'green', $to = 'pengurusanvisa.php') {
    $url = $to . '?msg=' . urlencode($msg) . '&c=' . urlencode($c);
    header("Location: $url");
    exit;
}

/* ========================= CREATE ========================= */
if (isset($_POST['add'])) {
    $query = "INSERT INTO pengurusanvisa
    (visaid, jamaahid, staffid, tipevista, tglpengajuan, tgldisetujui, statusvisa)
    VALUES ($1,$2,$3,$4,$5,$6,$7)";

    $params = [
        $_POST['visaid'],
        $_POST['jamaahid'],
        $_POST['staffid'],
        $_POST['tipevista'],
        $_POST['tglpengajuan'],
        $_POST['tgldisetujui'] ?: null,
        $_POST['statusvisa']
    ];

    $res = pg_query_params($conn, $query, $params);
    if ($res) flash("Data visa berhasil ditambahkan!", "green");
    else echo "<h3 style='color:red;'>INSERT error: " . htmlspecialchars(pg_last_error($conn)) . "</h3>";
}

/* ========================= UPDATE ========================= */
if (isset($_POST['update'])) {
    $query = "UPDATE pengurusanvisa SET
        jamaahid=$1,
        staffid=$2,
        tipevista=$3,
        tglpengajuan=$4,
        tgldisetujui=$5,
        statusvisa=$6
        WHERE visaid=$7";

    $params = [
        $_POST['jamaahid'],
        $_POST['staffid'],
        $_POST['tipevista'],
        $_POST['tglpengajuan'],
        $_POST['tgldisetujui'] ?: null,
        $_POST['statusvisa'],
        $_POST['visaid']
    ];

    $res = pg_query_params($conn, $query, $params);
    if ($res) flash("Data visa berhasil diperbarui!", "blue");
    else echo "<h3 style='color:red;'>UPDATE error: " . htmlspecialchars(pg_last_error($conn)) . "</h3>";
}

/* ========================= DELETE ========================= */
if (isset($_GET['delete'])) {
    $res = pg_query_params($conn, "DELETE FROM pengurusanvisa WHERE visaid=$1", [$_GET['delete']]);
    if ($res) flash("Data visa berhasil dihapus!", "red");
    else echo "<h3 style='color:red;'>DELETE error: " . htmlspecialchars(pg_last_error($conn)) . "</h3>";
}

/* ========================= EDIT DATA ========================= */
$edit = null;
if (isset($_GET['edit'])) {
    $res = pg_query_params($conn, "SELECT * FROM pengurusanvisa WHERE visaid=$1", [$_GET['edit']]);
    $edit = pg_fetch_assoc($res);
}

/* ========================= DROPDOWN ========================= */
$jamaah_list = pg_query($conn, "SELECT jamaahid, namalengkap FROM jamaah ORDER BY jamaahid ASC");
$staff_list = pg_query($conn, "SELECT staffid, namastaff FROM staff ORDER BY staffid ASC");

$msg = $_GET['msg'] ?? '';
$color = $_GET['c'] ?? 'green';
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Pengurusan Visa - Shabar Tour</title>
  <style>
    body { font-family:Arial, sans-serif; background:#f5f6f8; margin:24px; }
    .container { background:white; padding:20px; max-width:1000px; margin:auto; border-radius:8px; box-shadow:0 4px 15px rgba(0,0,0,0.06);}
    h1 { margin-top:0; }
    .notice { padding:8px 12px; margin-bottom:12px; border-radius:4px; color:white; display:inline-block; }
    form { margin-bottom:24px; }
    label { display:block; margin-top:12px; font-size:14px; color:#333; }
    input, select { width:100%; padding:8px; border:1px solid #ccc; border-radius:4px; box-sizing:border-box; }
    button { padding:10px 16px; background:#007bff; color:white; border:none; border-radius:6px; cursor:pointer; }
    button.secondary { background:#6c757d; }
    table { width:100%; border-collapse:collapse; margin-top:16px; }
    th, td { padding:10px; border-bottom:1px solid #eee; text-align:left; }
    th { background:#f0f1f3; }
    a { color:#007bff; text-decoration:none; }
  </style>
</head>
<body>
<div class="container">
  <h1>🛂 Pengurusan Visa</h1>

  <?php if ($msg): ?>
      <div class="notice" style="background:<?= htmlspecialchars($color) ?>;">
        <?= htmlspecialchars($msg) ?>
      </div>
  <?php endif; ?>

  <h2><?= $edit ? "✏ Edit Data Visa" : "➕ Tambah Pengurusan Visa" ?></h2>
  
  <form method="POST">
    <label>ID Visa</label>
    <input type="text" name="visaid" required
      value="<?= htmlspecialchars($edit['visaid'] ?? '') ?>"
      <?= $edit ? 'readonly' : '' ?>>

    <label>Jamaah</label>
    <select name="jamaahid" required>
      <option value="">-- Pilih Jamaah --</option>
      <?php while ($j = pg_fetch_assoc($jamaah_list)): ?>
        <option value="<?= htmlspecialchars($j['jamaahid']) ?>"
          <?= ($edit && $edit['jamaahid'] == $j['jamaahid']) ? 'selected' : '' ?>>
          <?= htmlspecialchars($j['jamaahid'] . " — " . $j['namalengkap']) ?>
        </option>
      <?php endwhile; ?>
    </select>

    <label>Staff</label>
    <select name="staffid" required>
      <option value="">-- Pilih Staff --</option>
      <?php while ($s = pg_fetch_assoc($staff_list)): ?>
        <option value="<?= htmlspecialchars($s['staffid']) ?>"
          <?= ($edit && $edit['staffid'] == $s['staffid']) ? 'selected' : '' ?>>
          <?= htmlspecialchars($s['staffid'] . " — " . $s['namastaff']) ?>
        </option>
      <?php endwhile; ?>
    </select>

    <label>Tipe Visa</label>
    <select name="tipevista" required>
      <?php
        $tipe = ["Haji", "Umrah", "Kerja", "Kunjungan"];
        foreach ($tipe as $x) {
            $sel = ($edit && $edit['tipevista'] == $x) ? 'selected' : '';
            echo "<option value='$x' $sel>$x</option>";
        }
      ?>
    </select>

    <label>Tanggal Pengajuan</label>
    <input type="date" name="tglpengajuan" required
      value="<?= htmlspecialchars($edit['tglpengajuan'] ?? '') ?>">

    <label>Tanggal Disetujui (opsional)</label>
    <input type="date" name="tgldisetujui"
      value="<?= htmlspecialchars($edit['tgldisetujui'] ?? '') ?>">

    <label>Status Visa</label>
    <select name="statusvisa" required>
      <?php
        $stat = ["Menunggu","Disetujui","Ditolak"];
        foreach ($stat as $s) {
            $sel = ($edit && $edit['statusvisa'] == $s) ? 'selected' : '';
            echo "<option value='$s' $sel>$s</option>";
        }
      ?>
    </select>

    <br><button type="submit" name="<?= $edit ? 'update' : 'add' ?>">
      <?= $edit ? 'Update Data' : 'Simpan Data' ?>
    </button>

    <?php if ($edit): ?>
      <a href="pengurusanvisa.php" class="secondary" style="padding:10px 16px; border-radius:6px; background:#6c757d; color:white; margin-left:10px;">Batal</a>
    <?php endif; ?>
  </form>

  <h2>📋 Daftar Pengurusan Visa</h2>
  <table>
    <tr>
      <th>ID Visa</th>
      <th>Jamaah</th>
      <th>Staff</th>
      <th>Tipe</th>
      <th>Pengajuan</th>
      <th>Disetujui</th>
      <th>Status</th>
      <th>Aksi</th>
    </tr>

    <?php
    $res = pg_query($conn, "
      SELECT v.*, j.namalengkap, s.namastaff
      FROM pengurusanvisa v
      LEFT JOIN jamaah j ON j.jamaahid = v.jamaahid
      LEFT JOIN staff s ON s.staffid = v.staffid
      ORDER BY visaid ASC
    ");

    while ($row = pg_fetch_assoc($res)) {
      echo "<tr>
        <td>".htmlspecialchars($row['visaid'])."</td>
        <td>".htmlspecialchars($row['jamaahid'].' — '.$row['namalengkap'])."</td>
        <td>".htmlspecialchars($row['staffid'].' — '.$row['namastaff'])."</td>
        <td>".htmlspecialchars($row['tipevista'])."</td>
        <td>".htmlspecialchars($row['tglpengajuan'])."</td>
        <td>".htmlspecialchars($row['tgldisetujui'])."</td>
        <td>".htmlspecialchars($row['statusvisa'])."</td>
        <td>
          <a href='?edit=".urlencode($row['visaid'])."'>Edit</a> |
          <a href='?delete=".urlencode($row['visaid'])."' onclick=\"return confirm('Hapus data ini?')\">Delete</a>
        </td>
      </tr>";
    }
    ?>
  </table>
</div>
</body>
</html>
