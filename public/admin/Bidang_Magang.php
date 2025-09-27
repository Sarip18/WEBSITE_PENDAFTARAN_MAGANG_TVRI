<?php
session_start();
include(__DIR__ . "/connection.php");

// Cek akses admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
  header("Location: Login_Admin.php");
  exit;
}

$msg = "";

// Tambah bidang
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['tambah'])) {
  $nama = trim($_POST['nama_bidang']);
  $kuota = intval($_POST['kuota']);
  $deskripsi = trim($_POST['deskripsi']);
  $status = $_POST['status'];

  $stmt = $conn->prepare("INSERT INTO bidang_kerja (nama_bidang, kuota, deskripsi, status) VALUES (?, ?, ?, ?)");
  $stmt->bind_param("siss", $nama, $kuota, $deskripsi, $status);

  if ($stmt->execute()) {
    header("Location: Bidang_Magang.php?success=1");
    exit;
  } else {
    header("Location: Bidang_Magang.php?error=" . urlencode($conn->error));
    exit;
  }
}

// Update bidang
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
  $id = intval($_POST['bidang_id']);
  $nama = trim($_POST['nama_bidang']);
  $kuota = intval($_POST['kuota']);
  $deskripsi = trim($_POST['deskripsi']);
  $status = $_POST['status'];

  $stmt = $conn->prepare("UPDATE bidang_kerja SET nama_bidang=?, kuota=?, deskripsi=?, status=? WHERE bidang_id=?");
  $stmt->bind_param("sissi", $nama, $kuota, $deskripsi, $status, $id);

  if ($stmt->execute()) {
    header("Location: Bidang_Magang.php?updated=1");
    exit;
  } else {
    header("Location: Bidang_Magang.php?error=" . urlencode($conn->error));
    exit;
  }
}

// Hapus bidang
if (isset($_GET['hapus'])) {
  $id = intval($_GET['hapus']);
  $stmt = $conn->prepare("DELETE FROM bidang_kerja WHERE bidang_id=?");
  $stmt->bind_param("i", $id);
  if ($stmt->execute()) {
    header("Location: Bidang_Magang.php?deleted=1");
    exit;
  } else {
    header("Location: Bidang_Magang.php?error=" . urlencode($conn->error));
    exit;
  }
}

// Ambil semua bidang
$result = $conn->query("SELECT * FROM bidang_kerja ORDER BY bidang_id ASC");
$bidang = $result->fetch_all(MYSQLI_ASSOC);

// Pesan notifikasi
if (isset($_GET['success'])) $msg = "<span style='color:green;'>✅ Bidang berhasil ditambahkan.</span>";
if (isset($_GET['updated'])) $msg = "<span style='color:green;'>✏️ Bidang berhasil diperbarui.</span>";
if (isset($_GET['deleted'])) $msg = "<span style='color:green;'>🗑️ Bidang berhasil dihapus.</span>";
if (isset($_GET['error'])) $msg = "<span style='color:red;'>❌ Error: " . htmlspecialchars($_GET['error']) . "</span>";
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Bidang Magang - Admin TVRI</title>
  <style>
    body {margin:0; font-family:'Segoe UI',sans-serif; background:#f5f7fa; display:flex;}
    .sidebar {width:220px; background:#0047AB; color:white; min-height:100vh; padding:20px 0; position:fixed;}
    .sidebar h2 {text-align:center; margin:0 0 20px; font-size:18px;}
    .sidebar a {display:block; padding:12px 20px; color:white; text-decoration:none; font-size:14px;}
    .sidebar a:hover, .sidebar a.active {background:#003580; border-left:4px solid #ffcc00;}
    .main {margin-left:220px; padding:20px; flex:1;}
    .main h1 {margin:0 0 20px; font-size:20px; color:#0047AB;}
    .card {background:white; padding:20px; border-radius:8px; box-shadow:0 2px 6px rgba(0,0,0,0.1); margin-bottom:20px;}
    label {display:block; margin-top:10px; font-weight:bold;}
    input, textarea, select {width:100%; padding:10px; margin-top:5px; border:1px solid #ccc; border-radius:5px;}
    textarea {height:80px;}
    button {margin-top:10px; padding:8px 14px; background:#0047AB; color:white; border:none; border-radius:5px; cursor:pointer;}
    button:hover {background:#0056c2;}
    .msg {margin:10px 0; text-align:center;}
    table {width:100%; border-collapse:collapse; margin-top:10px;}
    th, td {border:1px solid #ddd; padding:8px; font-size:13px; text-align:left; vertical-align:top;}
    th {background:#0047AB; color:white;}
    .btn-action {padding:6px 10px; margin:2px; font-size:12px; border:none; border-radius:4px; cursor:pointer;}
    .btn-edit {background:#1976d2; color:white;}
    .btn-save {background:green; color:white;}
    .btn-cancel {background:#777; color:white;}
    .btn-delete {background:red; color:white;}
    .actions {
display: flex;
gap: 6px;           /* jarak antar tombol */
flex-wrap: wrap;    /* kalau layar kecil, otomatis turun ke bawah */
align-items: center;
}

.btn-action {
  padding: 6px 12px;
  font-size: 13px;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  justify-content: center;
}

  </style>
  <script>
    function toggleEdit(id) {
      const row = document.getElementById("row-"+id);
      const inputs = row.querySelectorAll(".edit-field");
      const texts = row.querySelectorAll(".text-field");
      const btnEdit = row.querySelector(".btn-edit");
      const btnSave = row.querySelector(".btn-save");
      const btnCancel = row.querySelector(".btn-cancel");

      inputs.forEach(el => el.style.display = "block");
      texts.forEach(el => el.style.display = "none");
      btnEdit.style.display = "none";
      btnSave.style.display = "inline-block";
      btnCancel.style.display = "inline-block";
    }

    function cancelEdit(id) {
      const row = document.getElementById("row-"+id);
      const inputs = row.querySelectorAll(".edit-field");
      const texts = row.querySelectorAll(".text-field");
      const btnEdit = row.querySelector(".btn-edit");
      const btnSave = row.querySelector(".btn-save");
      const btnCancel = row.querySelector(".btn-cancel");

      inputs.forEach(el => el.style.display = "none");
      texts.forEach(el => el.style.display = "block");
      btnEdit.style.display = "inline-block";
      btnSave.style.display = "none";
      btnCancel.style.display = "none";
    }
  </script>
</head>
<body>
  <div class="sidebar">
    <h2>Admin Panel</h2>
    <a href="Dashboard_Admin.php">📊 Dashboard</a>
    <a href="Kelola_Pendaftar.php">📋 Kelola Pendaftar</a>
    <a href="Kelola_Berita.php">📰 Kelola Berita</a>
    <a href="Kelola_Alumni.php">🎓 Kelola Alumni</a>
    <a href="Bidang_Magang.php" class="active">🏢 Bidang Magang</a>
     <a href="Kelola_Periode.php">📅 Periode Magang</a>
    <a href="Logout.php">🚪 Logout</a>
  </div>

  <div class="main">
    <h1>🏢 Kelola Bidang Magang</h1>
    <div class="msg"><?= $msg ?></div>

    <!-- Tambah Bidang -->
    <div class="card">
      <h2>Tambah Bidang</h2>
      <form method="POST">
        <label>Nama Bidang</label>
        <input type="text" name="nama_bidang" required>
        <label>Kuota</label>
        <input type="number" name="kuota" min="1" required>
        <label>Deskripsi</label>
        <textarea name="deskripsi"></textarea>
        <label>Status</label>
        <select name="status" required>
          <option value="aktif">Aktif</option>
          <option value="nonaktif">Nonaktif</option>
        </select>
        <button type="submit" name="tambah">➕ Simpan Bidang</button>
      </form>
    </div>

    <!-- Daftar Bidang -->
    <div class="card">
      <h2>Daftar Bidang</h2>
      <table>
        <tr>
          <th>No</th>
          <th>Nama Bidang</th>
          <th>Kuota</th>
          <th>Status</th>
          <th>Deskripsi</th>
          <th>Aksi</th>
        </tr>
        <?php if (count($bidang) > 0): ?>
          <?php foreach ($bidang as $i => $b): ?>
          <tr id="row-<?= $b['bidang_id'] ?>">
            <form method="POST">
              <td><?= $i+1 ?></td>
              <td>
                <span class="text-field"><?= htmlspecialchars($b['nama_bidang']) ?></span>
                <input class="edit-field" type="text" name="nama_bidang" value="<?= htmlspecialchars($b['nama_bidang']) ?>" style="display:none;">
              </td>
              <td>
                <span class="text-field"><?= $b['kuota'] ?></span>
                <input class="edit-field" type="number" name="kuota" value="<?= $b['kuota'] ?>" style="display:none;">
              </td>
              <td>
                <span class="text-field"><?= htmlspecialchars($b['status']) ?></span>
                <select class="edit-field" name="status" style="display:none;">
                  <option value="aktif" <?= $b['status']=='aktif'?'selected':'' ?>>Aktif</option>
                  <option value="nonaktif" <?= $b['status']=='nonaktif'?'selected':'' ?>>Nonaktif</option>
                </select>
              </td>
              <td>
                <?php 
                  $desc = htmlspecialchars($b['deskripsi']);
                  echo "<span class='text-field'>".(strlen($desc) > 80 ? substr($desc,0,80)."..." : $desc)."</span>";
                ?>
                <textarea class="edit-field" name="deskripsi" style="display:none;"><?= htmlspecialchars($b['deskripsi']) ?></textarea>
              </td>
              <td>
                <div class="actions">
                <input type="hidden" name="bidang_id" value="<?= $b['bidang_id'] ?>">
                <button type="button" class="btn-action btn-edit" onclick="toggleEdit(<?= $b['bidang_id'] ?>)">✏️ Edit</button>
                <button type="submit" name="update" class="btn-action btn-save" style="display:none;">💾 Simpan</button>
                <button type="button" class="btn-action btn-cancel" style="display:none;" onclick="cancelEdit(<?= $b['bidang_id'] ?>)">❌ Batal</button>
                <a href="Bidang_Magang.php?hapus=<?= $b['bidang_id'] ?>" class="btn-action btn-delete" onclick="return confirm('Yakin hapus bidang ini?')">🗑️ Hapus</a>
                </div>
              </td>
            </form>
          </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="6" style="text-align:center;">Belum ada bidang.</td></tr>
        <?php endif; ?>
      </table>
    </div>
  </div>
</body>
</html>
