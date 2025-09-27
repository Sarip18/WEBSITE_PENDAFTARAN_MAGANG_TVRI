<?php
session_start();
include(__DIR__ . "/connection.php");

// Pastikan peserta sudah login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'peserta') {
  header("Location: Login.php");
  exit;
}

$msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $user_id       = $_SESSION['user_id'];
  $nama          = $_POST['nama'];
  $nim           = $_POST['nim'];
  $sekolah       = $_POST['sekolah'];
  $jurusan       = $_POST['jurusan'];
  $tempat_lahir  = $_POST['tempat_lahir'];
  $tanggal_lahir = $_POST['tanggal_lahir'];
  $mulai         = $_POST['mulai'];
  $akhir         = $_POST['akhir'];
  $hp            = $_POST['hp'];
  $alamat        = $_POST['alamat'];

  // === Upload folder ===
  $targetDir = "uploads/";
  if (!is_dir($targetDir)) mkdir($targetDir);

  // === Upload Surat Permohonan ===
  $fileSurat = time() . "_surat_" . basename($_FILES["surat"]["name"]);
  $pathSurat = $targetDir . $fileSurat;
  $extSurat = strtolower(pathinfo($pathSurat, PATHINFO_EXTENSION));

  // === Upload Foto Diri ===
  $fileFoto = time() . "_foto_" . basename($_FILES["foto"]["name"]);
  $pathFoto = $targetDir . $fileFoto;
  $extFoto = strtolower(pathinfo($pathFoto, PATHINFO_EXTENSION));

  if (in_array($extSurat, ["pdf","jpg","jpeg","png"]) && in_array($extFoto, ["jpg","jpeg","png"])) {
    if (move_uploaded_file($_FILES["surat"]["tmp_name"], $pathSurat) && move_uploaded_file($_FILES["foto"]["tmp_name"], $pathFoto)) {

      // === Simpan ke tabel permohonan ===
      $stmt = $conn->prepare("INSERT INTO permohonan (user_id, file_permohonan, status_permohonan, tanggal_upload) VALUES (?, ?, 'menunggu', NOW())");
      $stmt->bind_param("is", $user_id, $fileSurat);
      $stmt->execute();
      $permohonan_id = $stmt->insert_id;

      // === Simpan ke tabel peserta_detail ===
      $stmt2 = $conn->prepare("INSERT INTO peserta_detail 
      (user_id, permohonan_id, periode_id, nama_lengkap, asal_instansi, nim_nis, jurusan_prodi, tempat_lahir, tanggal_lahir, tanggal_mulai, tanggal_selesai, no_hp, alamat, foto_diri, status_magang, created_at, updated_at) 
      VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,'aktif',NOW(),NOW())");

      $periode_id = NULL; // biar default kosong dulu

      $stmt2->bind_param("iiisssssssssss",
        $user_id,
        $permohonan_id,
        $periode_id,
        $nama,
        $sekolah,
        $nim,
        $jurusan,
        $tempat_lahir,
        $tanggal_lahir,
        $mulai,
        $akhir,
        $hp,
        $alamat,
        $fileFoto
      );

      if ($stmt2->execute()) {
        $msg = "<span style='color:green;'>✅ Pendaftaran berhasil dikirim. Tunggu konfirmasi admin.</span>";
      } else {
        $msg = "<span style='color:red;'>❌ Gagal simpan ke database: " . $conn->error . "</span>";
      }

    } else {
      $msg = "<span style='color:red;'>❌ Gagal upload file.</span>";
    }
  } else {
    $msg = "<span style='color:red;'>❌ Format file tidak valid. Surat (pdf/jpg/png), Foto (jpg/png).</span>";
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Formulir Pendaftaran Magang - TVRI Kalteng</title>
  <style>
    body {font-family: Arial, sans-serif; background:#f5f5f5; margin:0; padding:0;}

    header {background:#0047AB; color:white; display:flex; align-items:center; justify-content:space-between; padding:10px 20px;}
    header .brand {display:flex; align-items:center;}
    header .brand img {height:40px; margin-right:10px;}
    header h1 {flex:1; text-align:center; font-size:20px; margin:0; font-weight:bold;}
    nav {display:flex; gap:15px;}
    nav a {color:white; text-decoration:none; font-weight:bold;}
    nav a:hover {text-decoration:underline;}

    form {max-width:600px; margin:30px auto; background:white; padding:20px; border-radius:8px; box-shadow:0 2px 5px rgba(0,0,0,0.1);}
    form h2 {margin-top:0; color:#0066cc;}
    label {display:block; margin-top:15px; font-weight:bold;}
    input, textarea, select {width:100%; padding:8px; margin-top:5px; border:1px solid #ccc; border-radius:5px; box-sizing:border-box;}
    input[type="file"] {padding:5px;}
    button {margin-top:20px; padding:10px 15px; background:#0066cc; color:white; border:none; border-radius:5px; cursor:pointer; font-size:16px;}
    button:hover {background:#004c99;}
    .error {color:red; font-size:14px; margin-top:5px; text-align:center;}

    footer {background:#0047AB; color:white; text-align:center; padding:15px 10px; margin-top:30px; font-size:14px;}
    footer a {color:#FFD700; text-decoration:none; margin:0 8px;}
    footer a:hover {text-decoration:underline;}
  </style>
</head>
<body>

<header>
  <div class="brand">
    <img src="Logo TVRI.png" alt="Logo TVRI">
    <h1>TVRI Kalteng - Form Pendaftaran Magang</h1>
  </div>
  <nav>
      <a href="Home.php">Beranda</a>
      <a href="Pendaftaran.php">Daftar</a>
      <a href="Pengumuman.php">Pengumuman</a>
      <a href="Alumni.php">Alumni</a>
      <a href="Logout.php">Logout</a>
  </nav>
</header>

<form method="POST" enctype="multipart/form-data">
  <h2>Data Diri Peserta</h2>

  <label for="nama">Nama Lengkap</label>
  <input type="text" id="nama" name="nama" required>

  <label for="nim">NIM/NIS</label>
  <input type="text" id="nim" name="nim" required>

  <label for="sekolah">Asal Sekolah / Universitas</label>
  <input type="text" id="sekolah" name="sekolah" required>

  <label for="jurusan">Jurusan / Program Studi</label>
  <input type="text" id="jurusan" name="jurusan">

  <label for="tempat_lahir">Tempat Lahir</label>
  <input type="text" id="tempat_lahir" name="tempat_lahir" required>

  <label for="tanggal_lahir">Tanggal Lahir</label>
  <input type="date" id="tanggal_lahir" name="tanggal_lahir" required>

  <label for="mulai">Tanggal Mulai Magang</label>
  <input type="date" id="mulai" name="mulai" required>

  <label for="akhir">Tanggal Berakhir Magang</label>
  <input type="date" id="akhir" name="akhir" required>

  <label for="hp">Nomor HP</label>
  <input type="tel" id="hp" name="hp" placeholder="08xxxxxxxxxx" required>

  <label for="alamat">Alamat Domisili</label>
  <textarea id="alamat" name="alamat" rows="3" required></textarea>

  <h2>Upload Dokumen</h2>
  <label for="surat">Surat Pengantar (PDF/JPG/PNG)</label>
  <input type="file" id="surat" name="surat" accept=".pdf,.jpg,.jpeg,.png" required>

  <label for="foto">Foto Diri (JPG/PNG)</label>
  <input type="file" id="foto" name="foto" accept=".jpg,.jpeg,.png" required>

  <button type="submit">Kirim Pendaftaran</button>
  <div id="msg"><?php echo $msg; ?></div>
</form>

<footer>
  <p>&copy; 2025 TVRI Kalimantan Tengah. Semua Hak Dilindungi.</p>
  <p>
    <a href="#">Tentang</a> | 
    <a href="#">Kontak</a> | 
    <a href="#">Kebijakan Privasi</a>
  </p>
</footer>

</body>
</html>
