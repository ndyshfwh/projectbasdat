<?php
include 'dbst.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

// helper: tampilkan pesan dan redirect
function flash_and_redirect($msg = '', $color = 'green', $to = 'staff.php') {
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
    $query = "INSERT INTO staff (staffid, namastaff, jabatan, email, username, password)
              VALUES ($1, $2, $3, $4, $5, $6)";
    $params = array(
        $_POST['staffid'],
        $_POST['namastaff'],
        $_POST['jabatan'],
        $_POST['email'],
        $_POST['username'],
        $_POST['password'] // plaintext sesuai pilihan
    );

    $res = pg_query_params($conn, $query, $params);
    if ($res) {
        flash_and_redirect('Data staff berhasil ditambahkan!', 'green');
    } else {
        $err = pg_last_error($conn);
        echo "<h3 style='color:red;'>Insert gagal: " . htmlspecialchars($err) . "</h3>";
    }
}

// UPDATE
if (isset($_POST['update'])) {
    $query = "UPDATE staff SET namastaff=$1, jabatan=$2, email=$3, username=$4, password=$5
              WHERE staffid=$6";
    $params = array(
        $_POST['namastaff'],
        $_POST['jabatan'],
        $_POST['email'],
        $_POST['username'],
        $_POST['password'],
        $_POST['staffid']
    );
    $res = pg_query_params($conn, $query, $params);
    if ($res) {
        flash_and_redirect('Data staff berhasil diperbarui!', 'blue');
    } else {
        echo "<h3 style='color:red;'>Update gagal: " . htmlspecialchars(pg_last_error($conn)) . "</h3>";
    }
}

// DELETE
if (isset($_GET['delete'])) {
    $res = pg_query_params($conn, "DELETE FROM staff WHERE staffid=$1", array($_GET['delete']));
    if ($res) {
        flash_and_redirect('Data staff berhasil dihapus!', 'red');
    } else {
        echo "<h3 style='color:red;'>Delete gagal: " . htmlspecialchars(pg_last_error($conn)) . "</h3>";
    }
}

// Ambil data untuk edit
$edit = null;
if (isset($_GET['edit'])) {
    $result = pg_query_params($conn, "SELECT * FROM staff WHERE staffid=$1", array($_GET['edit']));
    $edit = pg_fetch_assoc($result);
}

// pesan flash sederhana via query string
$msg = $_GET['msg'] ?? '';
$color = $_GET['c'] ?? 'green';
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>CRUD Staff - Shabar Tour</title>
<style>
/* Simple modern-ish styling (keep consistent with jamaah.php) */
body { font-family: Arial, sans-serif; margin: 24px; background:#f8f9fb; color:#222; }
.container { max-width:1100px; margin:0 auto; background:white; padding:18px; border-radius:8px; box-shadow:0 6px 18px rgba(0,0,0,0.06); }
h1 { color:#2c3e50; margin-top:0; }
.notice { padding:8px 12px; margin-bottom:12px; border-radius:4px; color:white; display:inline-block;}
.form-grid { display:grid; grid-template-columns: 1fr 1fr; gap:12px; align-items:end; max-width:900px; }
label { font-size:13px; color:#333; display:block; margin-bottom:4px; }
input, select { padding:8px; width:100%; box-sizing:border-box; border:1px solid #dcdfe6; border-radius:4px; }
.button { padding:10px 14px; background:#007bff; color:white; border:none; border-radius:6px; cursor:pointer; }
.button.secondary { background:#6c757d; }
.table { width:100%; border-collapse:collapse; margin-top:14px; }
th, td { padding:10px 8px; border-bottom:1px solid #eef0f3; text-align:left; font-size:14px; }
th { background:#fafbfd; color:#333; }
.actions a { margin-right:8px; color:#007bff; text-decoration:none; }
.header-row { display:flex; justify-content:space-between; align-items:center; gap:12px; }
.search { margin-left:auto; }
.small-muted { color:#6b7280; font-size:13px; }
</style>
</head>
<body>
<div class="container">
  <div class="header-row">
    <h1>👥 Data Staff</h1>
    <div class="small-muted">Manage staff & akses</div>
  </div>

<?php if ($msg): ?>
  <div class="notice" style="background:<?=htmlspecialchars($color)?>"><?=htmlspecialchars($msg)?></div>
<?php endif; ?>

<h2 style="margin-top:8px;"><?= $edit ? "✏ Edit Staff" : "➕ Tambah Staff" ?></h2>

<form method="POST" style="margin-bottom:16px;">
  <div class="form-grid">
    <div>
      <label>ID Staff (unique)</label>
      <input type="text" name="staffid" placeholder="staffID" value="<?= htmlspecialchars($edit['staffid'] ?? '') ?>" <?= $edit ? 'readonly' : '' ?> required>
    </div>

    <div>
      <label>Nama Staff</label>
      <input type="text" name="namastaff" placeholder="Nama Staff" value="<?= htmlspecialchars($edit['namastaff'] ?? '') ?>" required>
    </div>

    <div>
      <label>Jabatan</label>
      <input type="text" name="jabatan" placeholder="Jabatan" value="<?= htmlspecialchars($edit['jabatan'] ?? '') ?>" required>
    </div>

    <div>
      <label>Email</label>
      <input type="email" name="email" placeholder="Email" value="<?= htmlspecialchars($edit['email'] ?? '') ?>" required>
    </div>

    <div>
      <label>Username</label>
      <input type="text" name="username" placeholder="Username" value="<?= htmlspecialchars($edit['username'] ?? '') ?>" required>
    </div>

    <div>
      <label>Password</label>
      <input type="text" name="password" placeholder="Password" value="<?= htmlspecialchars($edit['password'] ?? '') ?>" required>
    </div>

    <div style="grid-column:1 / -1; display:flex; gap:8px;">
      <button type="submit" name="<?= $edit ? 'update' : 'add' ?>" class="button"><?= $edit ? 'Update' : 'Simpan' ?></button>
      <?php if ($edit): ?>
        <a class="button secondary" href="staff.php" style="display:inline-block; text-align:center; text-decoration:none; padding:10px 14px;">Batal</a>
      <?php endif; ?>
    </div>
  </div>
</form>

<h2>📋 Daftar Staff</h2>
<table class="table">
<tr>
  <th>ID</th>
  <th>Nama</th>
  <th>Jabatan</th>
  <th>Email</th>
  <th>Username</th>
  <th>Aksi</th>
</tr>

<?php
// Ambil semua data
$result = pg_query($conn, "SELECT * FROM staff ORDER BY staffid DESC");
if (!$result) {
    echo "<tr><td colspan='6' style='color:red;'>Query gagal: " . htmlspecialchars(pg_last_error($conn)) . "</td></tr>";
} else {
    while ($row = pg_fetch_assoc($result)) {
        echo "<tr>
                <td>".htmlspecialchars($row['staffid'])."</td>
                <td>".htmlspecialchars($row['namastaff'])."</td>
                <td>".htmlspecialchars($row['jabatan'])."</td>
                <td>".htmlspecialchars($row['email'])."</td>
                <td>".htmlspecialchars($row['username'])."</td>
                <td class='actions'>
                    <a href='?edit=".urlencode($row['staffid'])."'>Edit</a> |
                    <a href='?delete=".urlencode($row['staffid'])."' onclick=\"return confirm('Hapus staff ini?')\">Delete</a>
                </td>
              </tr>";
    }
}
?>
</table>
</div>
</body>
</html>
