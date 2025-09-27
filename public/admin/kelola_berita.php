<?php
session_start();
include(__DIR__ . "/connection.php");

// Cek apakah sudah login sebagai admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: Login_Admin.php");
    exit;
}

$msg = "";

// Tambah berita
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['tambah'])) {
    $judul = trim($_POST['judul']);
    $isi = trim($_POST['isi']);
    $status = $_POST['status'];
    $admin_id = $_SESSION['user_id']; // ambil dari session admin

    $stmt = $conn->prepare("INSERT INTO informasi (judul, isi, tanggal_post, admin_id, status) VALUES (?, ?, NOW(), ?, ?)");
    $stmt->bind_param("ssis", $judul, $isi, $admin_id, $status);

    if ($stmt->execute()) {
        $msg = "<span style='color:green;'>✅ Berita berhasil ditambahkan.</span>";
    } else {
        $msg = "<span style='color:red;'>❌ Error: " . $conn->error . "</span>";
    }
}

// Hapus berita
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    $stmt = $conn->prepare("DELETE FROM informasi WHERE info_id=?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $msg = "<span style='color:green;'>🗑️ Berita berhasil dihapus.</span>";
    }
}

// Ambil semua berita
$result = $conn->query("SELECT i.*, u.username FROM informasi i 
                        LEFT JOIN users u ON i.admin_id = u.user_id 
                        ORDER BY i.tanggal_post DESC");
$berita = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Berita - Admin TVRI</title>
  <style>
    body {margin:0; font-family: 'Segoe UI', sans-serif; background:#f5f7fa; display:flex;}

    /* Sidebar */
    .sidebar {
      width:220px; background:#0047AB; color:white; min-height:100vh; padding:20px 0; position:fixed;
    }
    .sidebar h2 {text-align:center; margin:0 0 20px; font-size:18px;}
    .sidebar a {
      display:block; padding:12px 20px; color:white; text-decoration:none; font-size:14px;
    }
    .sidebar a:hover, .sidebar a.active {background:#003580; border-left:4px solid #ffcc00;}

    /* Main */
    .main {margin-left:220px; padding:20px; flex:1;}
    .main h1 {margin:0 0 20px; font-size:20px; color:#0047AB;}

    .card {
      background:white;
      padding:20px;
      margin-bottom:20px;
      border-radius:8px;
      box-shadow:0 2px 6px rgba(0,0,0,0.1);
    }

    .msg {margin:15px 0; text-align:center;}

    label {display:block; margin-top:10px; font-weight:bold;}
    input[type=text], textarea, select {
      width:100%; padding:10px; border:1px solid #ccc; border-radius:5px; margin-top:5px;
    }
    textarea {height:100px;}
    button {
      margin-top:15px; padding:10px 15px;
      border:none; border-radius:5px;
      background:#0047AB; color:white; cursor:pointer;
    }
    button:hover {background:#0056c2;}

    /* Table */
    table {width:100%; border-collapse:collapse; margin-top:10px;}
    th, td {border:1px solid #ccc; padding:10px; text-align:left;}
    th {background:#0047AB; color:white;}
    a.btn-hapus {color:red; text-decoration:none;}
    a.btn-hapus:hover {text-decoration:underline;}
  </style>
</head>
<body>
  <!-- Sidebar -->
  <div class="sidebar">
    <h2>Admin Panel</h2>
    <a href="Dashboard_Admin.php">📊 Dashboard</a>
    <a href="Kelola_Pendaftar.php">📋 Kelola Pendaftar</a>
    <a href="Kelola_Berita.php" class="active">📰 Kelola Berita</a>
    <a href="Kelola_Alumni.php">🎓 Kelola Alumni</a>
    <a href="Bidang_Magang.php">🏢 Bidang Magang</a>
      <a href="Kelola_Periode.php">📅 Periode Magang</a>
    <a href="Logout.php">🚪 Logout</a>
  </div>

  <!-- Main -->
  <div class="main">
    <h1>📰 Kelola Berita</h1>
    <div class="msg"><?= $msg ?></div>

    <!-- Form Tambah Berita -->
    <div class="card">
      <h2>Tambah Berita Baru</h2>
      <form method="POST">
        <label>Judul Berita</label>
        <input type="text" name="judul" required>

        <label>Isi Berita</label>
        <textarea name="isi" required></textarea>

        <label>Status</label>
        <select name="status" required>
          <option value="aktif">Aktif</option>
          <option value="nonaktif">Nonaktif</option>
        </select>

        <button type="submit" name="tambah">Simpan Berita</button>
      </form>
    </div>

    <!-- Daftar Berita -->
    <div class="card">
      <h2>Daftar Berita</h2>
      <table>
        <tr>
          <th>No</th>
          <th>Judul</th>
          <th>Isi</th>
          <th>Status</th>
          <th>Admin</th>
          <th>Tanggal Post</th>
          <th>Aksi</th>
        </tr>
        <?php if (count($berita) > 0): ?>
          <?php foreach ($berita as $i => $b): ?>
          <tr>
            <td><?= $i+1 ?></td>
            <td><?= htmlspecialchars($b['judul']) ?></td>
            <td><?= nl2br(substr($b['isi'],0,100)) ?>...</td>
            <td><?= $b['status'] ?></td>
            <td><?= $b['username'] ?></td>
            <td><?= $b['tanggal_post'] ?></td>
            <td>
              <a href="edit_berita.php?id=<?= $b['info_id'] ?>">✏️ Edit</a> | 
              <a href="Kelola_Berita.php?hapus=<?= $b['info_id'] ?>" class="btn-hapus" onclick="return confirm('Yakin hapus berita ini?')">🗑️ Hapus</a>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="7" style="text-align:center;">Belum ada berita.</td></tr>
        <?php endif; ?>
      </table>
    </div>
  </div>
</body>
</html>