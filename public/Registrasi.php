<?php
include(__DIR__ . "/connection.php");

$msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = trim($_POST['username']);
  $email    = trim($_POST['email']);
  $no_hp    = trim($_POST['no_hp']);
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

  if (!preg_match("/^[a-zA-Z0-9_]+$/", $username)) {
    $msg = "<span style='color:red;'>⚠️ Username hanya boleh mengandung huruf, angka, dan underscore.</span>";
  } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $msg = "<span style='color:red;'>⚠️ Format email tidak valid.</span>";
  } else if (!preg_match("/^[0-9]{10,15}$/", $no_hp)) {
    $msg = "<span style='color:red;'>⚠️ Nomor HP tidak valid.</span>";
  } else {
    $check = $conn->prepare("SELECT user_id FROM users WHERE username=? LIMIT 1");
    $check->bind_param("s", $username);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
      $msg = "<span style='color:red;'>⚠️ Username sudah digunakan, silakan pilih yang lain.</span>";
    } else {
      $stmt = $conn->prepare("INSERT INTO users (username, email, no_hp, password, role, created_at) 
                              VALUES (?, ?, ?, ?, 'peserta', NOW())");
      $stmt->bind_param("ssss", $username, $email, $no_hp, $password);

      if ($stmt->execute()) {
        $msg = "<span style='color:green;'>✅ Registrasi berhasil! Silakan <a href='Login.php'>Login</a></span>";
      } else {
        $msg = "<span style='color:red;'>❌ Terjadi kesalahan: " . $conn->error . "</span>";
      }
    }
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Registrasi Akun Peserta</title>
  <style>
        html, body {
      height: 100%;
      margin: 0;
      font-family: Arial, sans-serif;
    }

    .container {
      display: flex;
      height: 100vh;
    }

    /* Panel kiri */
    .left-panel {
      width: 25%;
      background: #fff;
      display: flex;
      flex-direction: column;
      justify-content: flex-start;
      align-items: center;
      padding: 50px 30px;
      box-sizing: border-box;
      box-shadow: 2px 0 8px rgba(0,0,0,0.1);
    }

    .left-panel img.logo {
      max-width: 180px;
      margin-top: -10px;
      margin-bottom: 15px;
    }

    .left-panel h2 {
      margin-bottom: 20px;
      color: #1976d2;
      font-size: 22px;
      font-weight: bold;
      text-align: center;
    }

    .left-panel form {
      width: 100%;
      max-width: 300px;
    }

    .left-panel label {
      display: block;
      margin: 12px 0 6px;
      font-size: 15px;
      font-weight: bold;
    }

    .left-panel input {
      width: 100%;
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 4px;
      font-size: 15px;
      box-sizing: border-box;
    }

    .left-panel button {
      width: 100%;
      padding: 16px;
      background: #1976d2;
      color: white;
      border: none;
      border-radius: 4px;
      margin-top: 20px;
      cursor: pointer;
      font-size: 16px;
      box-sizing: border-box;
    }

    .left-panel button:hover {
      background: #125ea5;
    }

    .left-panel .msg {
      margin-top: 10px;
      text-align: center;
    }

    .left-panel p {
      text-align: center;
      margin-top: 15px;
      font-size: 14px;
    }

    .left-panel a {
      color: #1976d2;
      text-decoration: none;
    }

    .left-panel a:hover {
      text-decoration: underline;
    }

    /* Panel kanan */
    .right-panel {
      flex: 1;
      background: url('halaman.jpg') no-repeat center center;
      background-size: cover;
      background-position: center;
      position: relative;
    }

    /* Overlay teks di tengah atas */
    .right-panel .header-text {
      position: absolute;
      top: 30px;
      left: 50%;
      transform: translateX(-50%);
      text-align: center;
      color: white;
    }

    .right-panel .header-text img {
      max-width: 150px; /* logo besar */
      display: block;
      margin: 0 auto 15px;
    }

    .right-panel .header-text h1 {
      font-size: 50px; /* teks besar */
      font-weight: bold;
      margin: 0;
      line-height: 1.2;
    }

  </style>
</head>
<body>
  <div class="container">
    <div class="left-panel">
      <img src="Logo TVRI.png" alt="TVRI Kalteng" class="logo">
      <h2>Registrasi Akun</h2>
      <form method="POST">
        <label>Username</label>
        <input type="text" name="username" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Nomor HP</label>
        <input type="tel" name="no_hp" placeholder="08xxxxxxxxxx" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Daftar</button>
      </form>
      <div class="msg"><?php echo $msg; ?></div>
      <p>Sudah punya akun? <a href="Login.php">Login</a></p>
    </div>

    <div class="right-panel">
      <div class="header-text">
        <img src="Logo TVRI.png" alt="TVRI">
        <h1>Sistem Pendaftaran Magang<br>TVRI Kalimantan Tengah</h1>
      </div>
    </div>
  </div>
</body>
</html>
