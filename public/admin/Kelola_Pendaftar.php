<?php
session_start();
include(__DIR__ . "/connection.php");

// Pastikan hanya admin yang bisa akses
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
  header("Location: Login_admin.php");
  exit;
}

// Ambil daftar permohonan dari database
$sql = "
  SELECT p.permohonan_id, u.username, u.email, u.no_hp,
         d.nama_lengkap, d.asal_instansi, d.jurusan_prodi,
         p.status_permohonan, p.tanggal_upload
  FROM permohonan p
  JOIN users u ON p.user_id = u.user_id
  LEFT JOIN peserta_detail d ON p.permohonan_id = d.permohonan_id
  ORDER BY p.tanggal_upload DESC
";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Pendaftar - Admin TVRI</title>
  <style>
    body {margin:0; font-family: 'Segoe UI', sans-serif; background:#f9f9f9; display:flex;}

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

    /* Table */
    table {
      width:100%;
      border-collapse:collapse;
      margin-top:20px;
      background:white;
      box-shadow:0 2px 6px rgba(0,0,0,0.1);
    }
    th, td {
      border:1px solid #ddd;
      padding:10px;
      text-align:center;
      font-size:14px;
    }
    th {background:#0047AB; color:white;}
    tr:hover {background:#f1f1f1;}

    /* Button */
    .btn {
      padding:6px 12px;
      border:none;
      border-radius:4px;
      cursor:pointer;
      text-decoration:none;
      font-size:13px;
    }
    .btn-detail {background:#1976d2; color:white;}
    .btn-acc {background:green; color:white;}
    .btn-reject {background:red; color:white;}
    .btn:hover {opacity:0.8;}

    /* Badge Status */
    .badge {
      padding:4px 8px;
      border-radius:5px;
      font-size:12px;
      color:white;
    }
    .badge-menunggu {background:#f0ad4e;}
    .badge-disposisi {background:#5bc0de;}
    .badge-disetujui {background:green;}
    .badge-ditolak {background:red;}
  </style>
</head>
<body>
  <!-- Sidebar -->
  <div class="sidebar">
    <h2>Admin Panel</h2>
    <a href="Dashboard.php">📊 Dashboard</a>
    <a href="Kelola_Pendaftar.php" class="active">📋 Kelola Pendaftar</a>
    <a href="Kelola_Berita.php">📰 Kelola Berita</a>
    <a href="Kelola_Alumni.php">🎓 Kelola Alumni</a>
    <a href="Bidang_Magang.php">🏢 Bidang Magang</a>
    <a href="Kelola_Periode.php">📅 Periode Magang</a>
    <a href="Logout.php">🚪 Logout</a>
  </div>

  <!-- Main Content -->
  <div class="main">
    <h1>📋 Kelola Pendaftar Magang</h1>

    <table>
      <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Asal Instansi</th>
        <th>Jurusan/Prodi</th>
        <th>Username</th>
        <th>Email</th>
        <th>No HP</th>
        <th>Tanggal Daftar</th>
        <th>Status</th>
        <th>Aksi</th>
      </tr>
      <?php 
      $no=1;
      if ($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
          // Buat badge status
          $status = $row['status_permohonan'];
          $status_badge = "<span class='badge badge-".$status."'>".ucfirst($status)."</span>";

          echo "<tr>
                  <td>".$no++."</td>
                  <td>".($row['nama_lengkap'] ?? '-')."</td>
                  <td>".($row['asal_instansi'] ?? '-')."</td>
                  <td>".($row['jurusan_prodi'] ?? '-')."</td>
                  <td>".$row['username']."</td>
                  <td>".$row['email']."</td>
                  <td>".$row['no_hp']."</td>
                  <td>".$row['tanggal_upload']."</td>
                  <td>".$status_badge."</td>
                  <td>
                    <a href='detail_pendaftar.php?id=".$row['permohonan_id']."' class='btn btn-detail'>Detail</a>
                    <a href='disposisi.php?id=".$row['permohonan_id']."&status=disetujui' class='btn btn-acc'>Terima</a>
                    <a href='disposisi.php?id=".$row['permohonan_id']."&status=ditolak' class='btn btn-reject'>Tolak</a>
                  </td>
                </tr>";
        }
      } else {
        echo "<tr><td colspan='10'>Belum ada pendaftar</td></tr>";
      }
      ?>
    </table>
  </div>
</body>
</html>
