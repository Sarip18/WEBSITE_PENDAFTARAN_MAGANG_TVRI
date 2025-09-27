<?php 
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
  header("Location: Login_Admin.php");
  exit;
}
require_once "connection.php";

// Statistik utama
$total_peserta = $conn->query("SELECT COUNT(*) AS jml FROM peserta_detail")->fetch_assoc()['jml'];
$total_permohonan = $conn->query("SELECT COUNT(*) AS jml FROM permohonan")->fetch_assoc()['jml'];
$total_alumni = $conn->query("SELECT COUNT(*) AS jml FROM alumni")->fetch_assoc()['jml'];
$total_bidang = $conn->query("SELECT COUNT(*) AS jml FROM bidang_kerja")->fetch_assoc()['jml'];

// Peserta aktif vs selesai
$peserta_status = $conn->query("
  SELECT status_magang, COUNT(*) AS total 
  FROM peserta_detail 
  GROUP BY status_magang
")->fetch_all(MYSQLI_ASSOC);

// Permohonan per status
$permohonan_status = $conn->query("
  SELECT status_permohonan, COUNT(*) AS total 
  FROM permohonan 
  GROUP BY status_permohonan
")->fetch_all(MYSQLI_ASSOC);

// Peserta per bidang
$peserta_per_bidang = $conn->query("
  SELECT b.nama_bidang, COUNT(p.peserta_id) AS total 
  FROM bidang_kerja b
  LEFT JOIN peserta_detail p ON p.bidang_id = b.bidang_id 
  GROUP BY b.nama_bidang
")->fetch_all(MYSQLI_ASSOC);

// Peserta per periode
$peserta_per_periode = $conn->query("
  SELECT DATE_FORMAT(tanggal_mulai, '%Y-%m') AS periode, COUNT(*) AS total 
  FROM peserta_detail 
  GROUP BY periode 
  ORDER BY periode DESC 
  LIMIT 5
")->fetch_all(MYSQLI_ASSOC);

// 5 permohonan terbaru
$permohonan_terbaru = $conn->query("
  SELECT p.permohonan_id, u.username, p.file_permohonan, p.status_permohonan, p.tanggal_upload
  FROM permohonan p
  JOIN users u ON p.user_id = u.user_id
  ORDER BY p.tanggal_upload DESC
  LIMIT 5
")->fetch_all(MYSQLI_ASSOC);

// Pengumuman terbaru
$pengumuman = $conn->query("SELECT judul, isi, tanggal_post FROM informasi ORDER BY tanggal_post DESC LIMIT 1")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin - TVRI Kalteng</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body {margin:0; font-family: 'Segoe UI', sans-serif; background:#f9f9f9; display:flex;}
    /* Sidebar */
    .sidebar {width:220px; background:#0047AB; color:white; min-height:100vh; padding:20px 0; position:fixed;}
    .sidebar h2 {text-align:center; margin:0 0 20px; font-size:18px;}
    .sidebar a {display:block; padding:12px 20px; color:white; text-decoration:none; font-size:14px;}
    .sidebar a:hover, .sidebar a.active {background:#003580; border-left:4px solid #ffcc00;}
    
    /* Main */
    .main {margin-left:220px; padding:20px; flex:1;}
    .topbar {display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;}
    .topbar h1 {font-size:20px; margin:0;}
    
    /* Cards */
    .cards {display:grid; grid-template-columns: repeat(auto-fit, minmax(200px,1fr)); gap:20px; margin-bottom:20px;}
    .card {background:white; padding:20px; border-radius:8px; box-shadow:0 2px 6px rgba(0,0,0,0.1);}
    .card h2 {margin:0 0 10px; font-size:16px; color:#0047AB;}
    .stat {font-size:22px; font-weight:bold; margin:5px 0;}
    
    /* Chart card */
    .big-card {grid-column: span 2;}
    canvas {max-width:100%;}
    
    /* Table */
    table {width:100%; border-collapse:collapse; margin-top:10px;}
    th, td {border:1px solid #ddd; padding:8px; text-align:center; font-size:13px;}
    th {background:#f2f2f2;}
    
    /* Pengumuman */
    .announcement {margin-top:20px;}
  </style>
</head>
<body>
  <!-- Sidebar -->
  <div class="sidebar">
    <h2>Admin Panel</h2>
    <a href="Dashboard_Admin.php" class="active">📊 Dashboard</a>
    <a href="Kelola_Pendaftar.php">📋 Kelola Pendaftar</a>
    <a href="Kelola_Berita.php">📰 Kelola Berita</a>
    <a href="Kelola_Alumni.php">🎓 Kelola Alumni</a>
    <a href="Bidang_Magang.php">🏢 Bidang Magang</a>
    <a href="Kelola_Periode.php">📅 Periode Magang</a>
    <a href="Logout.php">🚪 Logout</a>
  </div>
  
  <!-- Main Content -->
  <div class="main">
    <div class="topbar">
      <h1>Selamat Datang, <?php echo htmlspecialchars($_SESSION['username']); ?> 👋</h1>
    </div>
    
    <!-- Cards -->
    <div class="cards">
      <div class="card"><h2>Total Peserta</h2><p class="stat"><?php echo $total_peserta; ?></p></div>
      <div class="card"><h2>Permohonan</h2><p class="stat"><?php echo $total_permohonan; ?></p></div>
      <div class="card"><h2>Alumni</h2><p class="stat"><?php echo $total_alumni; ?></p></div>
      <div class="card"><h2>Total Bidang</h2><p class="stat"><?php echo $total_bidang; ?></p></div>
      <div class="card big-card">
        <h2>Jumlah Peserta Magang (Aktif vs Selesai)</h2>
        <canvas id="statusChart"></canvas>
      </div>
      <div class="card big-card">
        <h2>Status Permohonan</h2>
        <canvas id="permohonanChart"></canvas>
      </div>
    </div>
    
    <!-- Peserta per bidang -->
    <div class="card">
      <h2>Peserta Magang per Bidang</h2>
      <table>
        <tr><th>Bidang</th><th>Jumlah Peserta</th></tr>
        <?php foreach ($peserta_per_bidang as $bidang): ?>
        <tr>
          <td><?php echo htmlspecialchars($bidang['nama_bidang']); ?></td>
          <td><?php echo htmlspecialchars($bidang['total']); ?></td>
        </tr>
        <?php endforeach; ?>
      </table>
    </div>
    
    <!-- Peserta per periode -->
    <div class="card">
      <h2>Peserta Magang per Periode</h2>
      <table>
        <tr><th>Periode (Tahun-Bulan)</th><th>Jumlah Peserta</th></tr>
        <?php foreach ($peserta_per_periode as $periode): ?>
        <tr>
          <td><?php echo htmlspecialchars($periode['periode']); ?></td>
          <td><?php echo htmlspecialchars($periode['total']); ?></td>
        </tr>
        <?php endforeach; ?>
      </table>
    </div>
    
    <!-- Permohonan terbaru -->
    <div class="card">
      <h2>5 Permohonan Terbaru</h2>
      <table>
        <tr><th>ID</th><th>Peserta</th><th>Status</th><th>Tanggal</th></tr>
        <?php foreach ($permohonan_terbaru as $p): ?>
        <tr>
          <td><?php echo $p['permohonan_id']; ?></td>
          <td><?php echo htmlspecialchars($p['username']); ?></td>
          <td><?php echo htmlspecialchars($p['status_permohonan']); ?></td>
          <td><?php echo date("d-m-Y", strtotime($p['tanggal_upload'])); ?></td>
        </tr>
        <?php endforeach; ?>
      </table>
    </div>
    
    <!-- Pengumuman -->
    <div class="card announcement">
      <h2>📢 Pengumuman Terbaru</h2>
      <?php if ($pengumuman): ?>
        <h3><?php echo htmlspecialchars($pengumuman['judul']); ?></h3>
        <small><?php echo date("d M Y", strtotime($pengumuman['tanggal_post'])); ?></small>
        <p><?php echo nl2br(htmlspecialchars($pengumuman['isi'])); ?></p>
      <?php else: ?>
        <p>Belum ada pengumuman.</p>
      <?php endif; ?>
    </div>
  </div>
  
  <script>
    // Chart Peserta (Aktif vs Selesai)
    const statusChart = new Chart(document.getElementById('statusChart'), {
      type: 'bar',
      data: {
        labels: <?php echo json_encode(array_column($peserta_status, 'status_magang')); ?>,
        datasets:[{
          label:'Jumlah Peserta',
          data: <?php echo json_encode(array_column($peserta_status, 'total')); ?>,
          backgroundColor:['#0066cc','#ffcc00','#ff4444']
        }]
      },
      options:{responsive:true,plugins:{legend:{display:false}},scales:{y:{beginAtZero:true}}}
    });

    // Chart Permohonan per Status
    const permohonanChart = new Chart(document.getElementById('permohonanChart'), {
      type: 'pie',
      data: {
        labels: <?php echo json_encode(array_column($permohonan_status, 'status_permohonan')); ?>,
        datasets:[{
          data: <?php echo json_encode(array_column($permohonan_status, 'total')); ?>,
          backgroundColor:['#9999ff','#ffcc00','#66cc66','#ff6666']
        }]
      },
      options:{responsive:true}
    });
  </script>
</body>
</html>
