<?php
include "db.php";

// Ambil daftar semua aplikasi yang sudah diverifikasi (diterima/ditolak)
$sql = "SELECT a.id, u.nama, u.email, a.tanggal_daftar, a.status 
        FROM applications a
        JOIN users u ON a.user_id = u.id
        WHERE a.status != 'pending'
        ORDER BY a.tanggal_daftar DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Pengumuman Pendaftaran Magang</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin:0;
      padding:0;
      background:#f5f7fa;
      display:flex;
      flex-direction:column;
      min-height:100vh;
    }
    header {
      background:#0047AB;
      color:white;
      padding:15px;
      text-align:center;
    }
    header h1 {margin:0; font-size:22px;}
    nav {
      background:#003366;
      text-align:center;
      padding:10px;
    }
    nav a {
      color:white;
      margin:0 12px;
      text-decoration:none;
      font-weight:bold;
    }
    nav a:hover {text-decoration:underline;}
    main {
      flex:1;
      max-width:900px;
      margin:20px auto;
      background:white;
      padding:20px;
      border-radius:8px;
      box-shadow:0 2px 5px rgba(0,0,0,0.2);
    }
    h2 {color:#003366; margin-top:0;}
    table {
      width:100%;
      border-collapse:collapse;
      margin-top:15px;
    }
    th, td {
      padding:10px;
      border:1px solid #ccc;
      text-align:center;
    }
    th {
      background:#0047AB;
      color:white;
    }
    .status-diterima {color:green; font-weight:bold;}
    .status-ditolak {color:red; font-weight:bold;}
    footer {
      background:#0047AB;
      color:white;
      text-align:center;
      padding:15px;
      font-size:14px;
      margin-top:auto;
    }
  </style>
</head>
<body>
  <header>
    <h1>TVRI Kalteng</h1>
    <p>Sistem Pendaftaran Magang</p>
  </header>

 <nav>
    <a href="Home.php">Beranda</a>
    <a href="Pendaftaran.php">Daftar</a>
    <a href="Login.php">Login</a>
    <a href="Status_pendaftaran.php">Pengumuman</a>
    <a href="Alumni.php">Alumni</a>
    <a href="Logout.php">Logout</a>
  </nav>


  <main>
    <h2>Daftar Pengumuman Pendaftaran Magang</h2>
    <?php if ($result->num_rows > 0): ?>
    <table>
      <tr>
        <th>No</th>
        <th>Nama Peserta</th>
        <th>Email</th>
        <th>Tanggal Daftar</th>
        <th>Status</th>
      </tr>
      <?php $no=1; while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?php echo $no++; ?></td>
        <td><?php echo htmlspecialchars($row['nama']); ?></td>
        <td><?php echo htmlspecialchars($row['email']); ?></td>
        <td><?php echo $row['tanggal_daftar']; ?></td>
        <td>
          <?php if ($row['status']=="diterima"): ?>
            <span class="status-diterima">Diterima</span>
          <?php else: ?>
            <span class="status-ditolak">Ditolak</span>
          <?php endif; ?>
        </td>
      </tr>
      <?php endwhile; ?>
    </table>
    <?php else: ?>
      <p>Belum ada pengumuman tersedia.</p>
    <?php endif; ?>
  </main>

  <footer>
    <p>&copy; 2025 TVRI Kalimantan Tengah. Semua Hak Dilindungi.</p>
  </footer>
</body>
</html>
