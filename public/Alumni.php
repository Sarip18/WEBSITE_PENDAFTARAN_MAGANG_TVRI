<?php
include(__DIR__ . "/connection.php");

// Ambil alumni aktif dari DB
$sql = "SELECT nama, asal_sekolah, periode, foto 
        FROM alumni 
        WHERE status='aktif' 
        ORDER BY periode DESC, nama ASC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Alumni Magang - TVRI Kalteng</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin:0;
      padding:0;
      background:#f9f9f9;
      display:flex;
      flex-direction:column;
      min-height:100vh;
    }
    header {
      background:#0066cc;
      color:white;
      padding:10px 20px;
      display:flex;
      align-items:center;
      justify-content:space-between;
    }
    header .brand {display:flex; align-items:center;}
    header img {height:40px; margin-right:10px;}
    header h1 {margin:0; font-size:20px;}
    nav a {
      color:white;
      margin-left:15px;
      text-decoration:none;
      font-weight:bold;
    }
    nav a:hover {text-decoration:underline;}

    main {
      flex:1;
      max-width:1000px;
      margin:20px auto;
      padding:20px;
    }
    h2 {
      color:#003366;
      text-align:center;
      margin-bottom:25px;
    }

    .alumni-row {
      display:flex;
      flex-wrap:wrap;
      gap:20px;
      justify-content:center;
    }
    .alumni-card {
      width:220px;
      background:white;
      border-radius:8px;
      box-shadow:0 2px 5px rgba(0,0,0,0.2);
      text-align:center;
      padding:15px;
      transition:transform 0.2s;
    }
    .alumni-card:hover {transform:scale(1.05);}
    .alumni-card img {
      width:100%;
      height:200px;
      object-fit:cover;
      border-radius:6px;
    }
    .alumni-card h3 {
      margin:10px 0 5px;
      color:#0047AB;
    }
    .alumni-card p {
      margin:3px 0;
      color:#333;
      font-size:14px;
    }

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
    <div class="brand">
      <!-- Pastikan path logo sesuai -->
     <img src="../image/Logo TVRI.png" alt="TVRI Kalteng" class="logo">
      <h1>TVRI Kalimantan Tengah</h1>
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
    <h2>Daftar Alumni Magang</h2>
    <div class="alumni-row">
      <?php
      if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
          $foto = !empty($row['foto']) 
                  ? "uploads/alumni/" . htmlspecialchars($row['foto']) 
                  : "uploads/alumni/default.png";
          echo "
          <div class='alumni-card'>
            <img src='{$foto}' alt='Foto Alumni'>
            <h3>" . htmlspecialchars($row['nama']) . "</h3>
            <p>" . htmlspecialchars($row['asal_sekolah']) . "</p>
            <p>Periode: " . htmlspecialchars($row['periode']) . "</p>
          </div>";
        }
      } else {
        echo "<p style='text-align:center;'>Belum ada data alumni.</p>";
      }
      ?>
    </div>
  </main>

  <footer>
    <p>&copy; 2025 TVRI Kalimantan Tengah. Semua Hak Dilindungi.</p>
  </footer>
</body>
</html>
