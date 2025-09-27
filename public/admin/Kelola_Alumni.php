<?php
session_start();
include(__DIR__ . "/connection.php");

// Pastikan admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
  header("Location: Login_Admin.php");
  exit;
}

$msg = "";
$edit_mode = false;
$edit_data = null;

// --- HANDLE POST (insert / update) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan'])) {
  $nama = trim($_POST['nama'] ?? '');
  $asal = trim($_POST['asal_sekolah'] ?? '');
  $periode = intval($_POST['periode'] ?? 0);
  $status = ($_POST['status'] ?? 'nonaktif') === 'aktif' ? 'aktif' : 'nonaktif';

  // Upload foto jika ada
  $foto_name = null;
  if (!empty($_FILES['foto']['name']) && is_uploaded_file($_FILES['foto']['tmp_name'])) {
    $allowed_ext = ['jpg','jpeg','png'];
    $max_size = 2 * 1024 * 1024; // 2MB
    $originalName = $_FILES['foto']['name'];
    $tmpName = $_FILES['foto']['tmp_name'];
    $size = $_FILES['foto']['size'];
    $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed_ext)) {
      $msg = "<div class='msg error'>❌ Format file tidak diperbolehkan. Gunakan jpg/jpeg/png.</div>";
    } elseif ($size > $max_size) {
      $msg = "<div class='msg error'>❌ Ukuran file terlalu besar (max 2MB).</div>";
    } elseif (!@getimagesize($tmpName)) {
      $msg = "<div class='msg error'>❌ File bukan gambar valid.</div>";
    } else {
      $upload_dir = __DIR__ . "/uploads/alumni/";
      if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
      $foto_name = time() . "_" . bin2hex(random_bytes(6)) . "." . $ext;
      if (!move_uploaded_file($tmpName, $upload_dir . $foto_name)) {
        $msg = "<div class='msg error'>❌ Gagal menyimpan foto.</div>";
        $foto_name = null;
      }
    }
  }

  // Jika edit (alumni_id dikirim)
  if (!empty($_POST['alumni_id'])) {
    $alumni_id = intval($_POST['alumni_id']);

    if ($foto_name) {
      // update termasuk foto baru
      $stmt = $conn->prepare("UPDATE alumni SET nama=?, asal_sekolah=?, periode=?, foto=?, status=? WHERE alumni_id=?");
      $stmt->bind_param("ssissi", $nama, $asal, $periode, $foto_name, $status, $alumni_id);
    } else {
      // update tanpa mengubah foto
      $stmt = $conn->prepare("UPDATE alumni SET nama=?, asal_sekolah=?, periode=?, status=? WHERE alumni_id=?");
      $stmt->bind_param("ssisi", $nama, $asal, $periode, $status, $alumni_id);
    }

    if ($stmt->execute()) {
      header("Location: Kelola_Alumni.php?updated=1");
      exit;
    } else {
      $msg = "<div class='msg error'>❌ Error update: " . htmlspecialchars($conn->error) . "</div>";
    }

  } else {
    // Insert baru
    $stmt = $conn->prepare("INSERT INTO alumni (nama, asal_sekolah, periode, foto, status) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssiss", $nama, $asal, $periode, $foto_name, $status);
    if ($stmt->execute()) {
      header("Location: Kelola_Alumni.php?success=1");
      exit;
    } else {
      $msg = "<div class='msg error'>❌ Error insert: " . htmlspecialchars($conn->error) . "</div>";
    }
  }
}

// --- HANDLE DELETE ---
if (isset($_GET['hapus'])) {
  $id = intval($_GET['hapus']);
  // Ambil nama file foto untuk dihapus (opsional)
  $r = $conn->query("SELECT foto FROM alumni WHERE alumni_id = " . $id);
  if ($r && $row = $r->fetch_assoc()) {
    $oldFoto = $row['foto'];
    if ($oldFoto) {
      $fpath = __DIR__ . "/uploads/alumni/" . $oldFoto;
      if (is_file($fpath)) @unlink($fpath);
    }
  }
  $stmt = $conn->prepare("DELETE FROM alumni WHERE alumni_id = ?");
  $stmt->bind_param("i", $id);
  if ($stmt->execute()) {
    header("Location: Kelola_Alumni.php?deleted=1");
    exit;
  } else {
    $msg = "<div class='msg error'>❌ Error hapus: " . htmlspecialchars($conn->error) . "</div>";
  }
}

// --- HANDLE EDIT MODE (ambil data) ---
if (isset($_GET['edit'])) {
  $edit_mode = true;
  $id = intval($_GET['edit']);
  $stmt = $conn->prepare("SELECT alumni_id, nama, asal_sekolah, periode, foto, status FROM alumni WHERE alumni_id = ?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $res = $stmt->get_result();
  $edit_data = $res->fetch_assoc();
  if (!$edit_data) {
    $edit_mode = false;
    $msg = "<div class='msg error'>❌ Data alumni tidak ditemukan.</div>";
  }
}

// Ambil semua alumni
$alumni = $conn->query("SELECT alumni_id, nama, asal_sekolah, periode, foto, status FROM alumni ORDER BY periode DESC, nama ASC");

// Flash messages dari redirect
if (isset($_GET['success'])) $msg = "<div class='msg success'>✅ Alumni berhasil ditambahkan.</div>";
if (isset($_GET['updated'])) $msg = "<div class='msg success'>✏️ Alumni berhasil diperbarui.</div>";
if (isset($_GET['deleted'])) $msg = "<div class='msg success'>🗑️ Alumni berhasil dihapus.</div>";
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Kelola Alumni - Admin TVRI</title>
  <style>
    body {margin:0; font-family:Arial, Helvetica, sans-serif; background:#f5f7fa; display:flex;}
    .sidebar {width:220px; background:#0047AB; color:white; min-height:100vh; padding:20px 0; position:fixed;}
    .sidebar h2 {text-align:center; margin:0 0 20px; font-size:18px;}
    .sidebar a {display:block; padding:12px 20px; color:white; text-decoration:none; font-size:14px;}
    .sidebar a:hover, .sidebar a.active {background:#003580; border-left:4px solid #ffcc00;}
    .main {margin-left:220px; padding:20px; flex:1;}
    h1 {margin:0 0 10px; color:#0047AB;}
    .container {display:flex; gap:20px; align-items:flex-start;}
    .card {background:white; padding:18px; border-radius:8px; box-shadow:0 2px 6px rgba(0,0,0,0.08);}
    .form-box {width:340px;}
    label {display:block; margin-top:10px; font-weight:600; font-size:14px;}
    input[type=text], input[type=number], select, textarea {width:100%; padding:10px; margin-top:6px; border:1px solid #ccc; border-radius:6px; box-sizing:border-box;}
    button {margin-top:14px; width:100%; padding:12px; background:#0047AB; color:white; border:none; border-radius:6px; cursor:pointer;}
    .msg {margin:10px 0; padding:10px; border-radius:6px; text-align:center;}
    .success {background:#e6ffea; color:#166534; border:1px solid #b7f2c9;}
    .error {background:#ffe6e6; color:#7a1f1f; border:1px solid #f3baba;}
    .alumni-list {flex:1;}
    .alumni-grid {display:flex; flex-wrap:wrap; gap:16px; margin-top:10px;}
    .alumni-card {width:200px; background:#fff; border:1px solid #eee; border-radius:8px; padding:10px; text-align:center; box-shadow:0 1px 4px rgba(0,0,0,0.06);}
    .alumni-card img {width:100%; height:140px; object-fit:cover; border-radius:6px;}
    .alumni-card h3{color:#0047AB; font-size:15px; margin:8px 0 4px;}
    .alumni-card p{margin:3px 0; font-size:13px; color:#333;}
    .alumni-actions {margin-top:8px;}
    .btn {display:inline-block; padding:6px 8px; font-size:13px; border-radius:6px; text-decoration:none; margin:3px;}
    .btn-edit {background:#1976d2; color:#fff;}
    .btn-delete {background:#d32f2f; color:#fff;}
  </style>
</head>
<body>
  <div class="sidebar">
    <h2>Admin Panel</h2>
    <a href="Dashboard_Admin.php">📊 Dashboard</a>
    <a href="Kelola_Pendaftar.php">📋 Kelola Pendaftar</a>
    <a href="Kelola_Berita.php">📰 Kelola Berita</a>
    <a href="Kelola_Alumni.php" class="active">🎓 Kelola Alumni</a>
    <a href="Bidang_Magang.php">🏢 Bidang Magang</a>
    <a href="Kelola_Periode.php">📅 Periode Magang</a>
    <a href="Logout.php">🚪 Logout</a>
  </div>

  <div class="main">
    <h1>🎓 Kelola Alumni</h1>
    <?php if ($msg) echo $msg; ?>

    <div class="container">
      <!-- Form -->
      <div class="card form-box">
        <h2><?= $edit_mode ? 'Edit Alumni' : 'Tambah Alumni' ?></h2>
        <form method="post" enctype="multipart/form-data">
          <input type="hidden" name="alumni_id" value="<?= $edit_mode ? intval($edit_data['alumni_id']) : '' ?>">
          <label>Nama Lengkap</label>
          <input type="text" name="nama" required value="<?= $edit_mode ? htmlspecialchars($edit_data['nama']) : '' ?>">

          <label>Asal Sekolah / Universitas</label>
          <input type="text" name="asal_sekolah" required value="<?= $edit_mode ? htmlspecialchars($edit_data['asal_sekolah']) : '' ?>">

          <label>Periode (Tahun)</label>
          <input type="number" name="periode" min="2000" max="2100" required value="<?= $edit_mode ? intval($edit_data['periode']) : '' ?>">

          <label>Foto <?= $edit_mode ? '(kosongkan jika tidak diubah)' : '' ?></label>
          <input type="file" name="foto" accept=".jpg,.jpeg,.png">

          <label>Status</label>
          <select name="status" required>
            <option value="aktif" <?= ($edit_mode && $edit_data['status']=='aktif') ? 'selected' : '' ?>>Aktif</option>
            <option value="nonaktif" <?= ($edit_mode && $edit_data['status']=='nonaktif') ? 'selected' : '' ?>>Nonaktif</option>
          </select>

          <button type="submit" name="simpan"><?= $edit_mode ? 'Update Alumni' : 'Simpan Alumni' ?></button>
        </form>
      </div>

      <!-- List -->
      <div class="card alumni-list">
        <h2>Daftar Alumni</h2>
        <div class="alumni-grid">
          <?php
          $rows = $alumni ? $alumni->fetch_all(MYSQLI_ASSOC) : [];
          if (count($rows) === 0) {
            echo "<p>Tidak ada data alumni.</p>";
          } else {
            foreach ($rows as $row) {
              $foto = !empty($row['foto']) ? htmlspecialchars($row['foto']) : 'default.png';
              // public path to image (relative)
              $imgPath = "uploads/alumni/" . $foto;
              echo "<div class='alumni-card'>";
              echo "<img src='" . htmlspecialchars($imgPath) . "' alt='Foto Alumni'>";
              echo "<h3>" . htmlspecialchars($row['nama']) . "</h3>";
              echo "<p>" . htmlspecialchars($row['asal_sekolah']) . "</p>";
              echo "<p>Periode: " . htmlspecialchars($row['periode']) . "</p>";
              echo "<p>Status: " . ucfirst(htmlspecialchars($row['status'])) . "</p>";
              echo "<div class='alumni-actions'>";
              echo "<a class='btn btn-edit' href='Kelola_Alumni.php?edit=" . intval($row['alumni_id']) . "'>✏️ Edit</a> ";
              echo "<a class='btn btn-delete' href='Kelola_Alumni.php?hapus=" . intval($row['alumni_id']) . "' onclick=\"return confirm('Yakin hapus alumni ini?')\">🗑️ Hapus</a>";
              echo "</div>";
              echo "</div>";
            }
          }
          ?>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
