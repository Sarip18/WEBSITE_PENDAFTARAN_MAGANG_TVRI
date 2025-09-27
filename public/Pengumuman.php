<?php
session_start();
include(__DIR__ . "/connection.php");

// Cek login peserta
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'peserta') {
  header("Location: Login.php");
  exit;
}

$user_id = $_SESSION['user_id'];

// Ambil data riwayat pendaftaran peserta
$sql = "SELECT p.permohonan_id, pd.nama_lengkap, u.username, p.tanggal_upload, 
               p.status_permohonan, sb.file_balasan, s.file_sertifikat
        FROM permohonan p
        JOIN users u ON p.user_id = u.user_id
        JOIN peserta_detail pd ON p.permohonan_id = pd.permohonan_id
        LEFT JOIN surat_balasan sb ON p.permohonan_id = sb.permohonan_id
        LEFT JOIN sertifikat s ON pd.peserta_id = s.peserta_id
        WHERE p.user_id = ?
        ORDER BY p.tanggal_upload DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Peserta - Status Pendaftaran</title>
  <style>
    body {font-family: Arial, sans-serif; margin:0; padding:0; background:#f9f9f9; display:flex; flex-direction:column; min-height:100vh;}
    header {background:#0066cc; color:white; padding:10px 20px; display:flex; align-items:center; justify-content:space-between;}
    header .brand {display:flex; align-items:center;}
    header img {height:40px; margin-right:10px;}
    header h1 {margin:0; font-size:20px;}
    nav a {color:white; margin-left:15px; text-decoration:none; font-weight:bold;}
    nav a:hover {text-decoration:underline;}

    main {flex:1; max-width:1000px; margin:20px auto; background:white; padding:20px; border-radius:8px; box-shadow:0 2px 5px rgba(0,0,0,0.2);}
    h2 {color:#003366; margin-top:0; text-align:center;}

    table {width:100%; border-collapse:collapse; margin-top:20px;}
    th, td {padding:12px; border:1px solid #ccc; text-align:center;}
    th {background:#0047AB; color:white;}
    .status-menunggu {color:orange; font-weight:bold;}
    .status-disposisi {color:blue; font-weight:bold;}
    .status-disetujui {color:green; font-weight:bold;}
    .status-ditolak {color:red; font-weight:bold;}
    a.btn {display:inline-block; padding:6px 12px; background:#0066cc; color:white; text-decoration:none; border-radius:4px;}
    a.btn:hover {background:#004c99;}

    footer {background:#0047AB; color:white; text-align:center; padding:15px 10px; font-size:14px; margin-top:auto;}
    footer a {color:#FFD700; text-decoration:none; margin:0 8px;}
    footer a:hover {text-decoration:underline;}
  </style>
</head>
<body>
  <header>
    <div class="brand">
      <img src="Logo TVRI.png" alt="Logo TVRI">
      <h1>Dashboard Peserta</h1>
    </div>
    <nav>
      <a href="Home.php">Beranda</a>
      <a href="Pendaftaran.php">Daftar</a>
      <a href="Pengumuman.php">Pengumuman</a>
      <a href="Alumni.php">Alumni</a>
      <a href="Logout.php">Logout</a>
    </nav>
  </header>

  <main>
    <h2>Status & Riwayat Pendaftaran</h2>
    <table>
      <tr>
        <th>No</th>
        <th>Nama Peserta</th>
        <th>Username</th>
        <th>Tanggal Daftar</th>
        <th>Status</th>
        <th>Surat Balasan</th>
        <th>Sertifikat</th>
      </tr>
      <?php 
      $no=1;
      while($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= $no++; ?></td>
          <td><?= htmlspecialchars($row['nama_lengkap']); ?></td>
          <td><?= htmlspecialchars($row['username']); ?></td>
          <td><?= $row['tanggal_upload']; ?></td>
          <td>
            <span class="status-<?= strtolower($row['status_permohonan']); ?>">
              <?= ucfirst($row['status_permohonan']); ?>
            </span>
          </td>
          <td>
            <?php if($row['file_balasan']): ?>
              <a class="btn" href="uploads/<?= $row['file_balasan']; ?>" target="_blank">Download</a>
            <?php else: ?>
              -
            <?php endif; ?>
          </td>
          <td>
            <?php if($row['file_sertifikat']): ?>
              <a class="btn" href="uploads/<?= $row['file_sertifikat']; ?>" target="_blank">Download</a>
            <?php else: ?>
              -
            <?php endif; ?>
          </td>
        </tr>
      <?php endwhile; ?>
    </table>
  </main>

  <footer>
    <p>&copy; 2025 TVRI Kalimantan Tengah. Semua Hak Dilindungi.</p>
    <p><a href="#">Tentang</a> | <a href="#">Kontak</a> | <a href="#">Kebijakan Privasi</a></p>
  </footer>
</body>
</html>
