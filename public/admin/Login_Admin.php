<?php 
session_start();
include(__DIR__ . "/connection.php");

$msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = trim($_POST['username']);
  $password = $_POST['password'];

  // Cek admin saja
  $stmt = $conn->prepare("SELECT * FROM users WHERE username=? AND role='admin' LIMIT 1");
  $stmt->bind_param("s", $username);
  $stmt->execute();
  $result = $stmt->get_result();
  $row = $result->fetch_assoc();

  if ($row && password_verify($password, $row['password'])) {
    $_SESSION['user_id'] = $row['user_id'];
    $_SESSION['username'] = $row['username'];
    $_SESSION['role'] = $row['role'];

    header("Location: Dashboard_Admin.php");
    exit;
  } else {
    $msg = "<span style='color:red;'>⚠️ Username atau Password salah / bukan admin.</span>";
  }
}
?> 
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login Admin</title>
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

    /* Panel kiri (form login admin) */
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
      font-size: 20px;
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
      font-size: 14px;
      font-weight: bold;
    }

    .left-panel input {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 4px;
      font-size: 14px;
      box-sizing: border-box;
    }

    .left-panel button {
      width: 100%;
      padding: 14px;
      background: #1976d2;
      color: white;
      border: none;
      border-radius: 4px;
      margin-top: 18px;
      cursor: pointer;
      font-size: 15px;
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
      color: #666;
    }

    .left-panel a {
      color: #1976d2;
      text-decoration: none;
    }

    .left-panel a:hover {
      text-decoration: underline;
    }

/* Panel kanan (background + header) */
.right-panel {
  flex: 1;
  background: url('../image/halaman.jpg') no-repeat center center;
  background-size: cover;
  background-position: center;
  position: relative;
}


    .right-panel .header-text {
      position: absolute;
      top: 30px;
      left: 50%;
      transform: translateX(-50%);
      text-align: center;
      color: white;
    }

    .right-panel .header-text img {
      max-width: 150px;
      display: block;
      margin: 0 auto 15px;
    }

    .right-panel .header-text h1 {
      font-size: 50px;
      font-weight: bold;
      margin: 0;
      line-height: 1.2;
      text-shadow: 2px 2px 6px rgba(0,0,0,0.6);
    }

    .right-panel .header-text h3 {
      margin-top: 10px;
      font-size: 22px;
      font-weight: normal;
      color: #ffeb3b;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="left-panel">
      <img src="../image/Logo TVRI.png" alt="TVRI Kalteng" class="logo">
      <h2>Login Admin</h2>
      <form method="POST">
        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Login</button>
      </form>
      <div class="msg"><?php echo $msg; ?></div>
      <p><a href="Login.php">⬅ Kembali ke Login Peserta</a></p>
    </div>

    <div class="right-panel">
      <div class="header-text">
        <!-- <img src="../image/Logo TVRI.png" alt="TVRI"> -->
        <h1>Sistem Pendaftaran Magang<br>TVRI Kalimantan Tengah</h1>
        <h3>Khusus Administrator</h3>
      </div>
    </div>
  </div>
</body>
</html>
