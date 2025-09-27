<?php
include(__DIR__ . "/connection.php");

if (!isset($_GET['id'])) {
    die("ID peserta tidak ditemukan.");
}
$peserta_id = intval($_GET['id']);

// Query detail peserta
$query = "
    SELECT pd.*, u.username, u.email, u.no_hp as user_hp,
           p.file_permohonan, p.status_permohonan, p.tanggal_upload
    FROM peserta_detail pd
    JOIN users u ON pd.user_id = u.user_id
    LEFT JOIN permohonan p ON pd.permohonan_id = p.permohonan_id
    WHERE pd.peserta_id = ?
";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $peserta_id);
$stmt->execute();
$result = $stmt->get_result();
$peserta = $result->fetch_assoc();

if (!$peserta) {
    die("Data peserta tidak ditemukan.");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Detail Peserta</title>
  <style>
    body { font-family: Arial, sans-serif; padding: 20px; }
    h2 { color: #0047AB; }
    table { border-collapse: collapse; width: 100%; max-width: 800px; }
    td, th { border: 1px solid #ccc; padding: 10px; text-align: left; }
    .foto { max-width: 150px; }
  </style>
</head>
<body>
  <h2>Detail Peserta</h2>
  <table>
    <tr><th>Nama Lengkap</th><td><?= htmlspecialchars($peserta['nama_lengkap']) ?></td></tr>
    <tr><th>Asal Instansi</th><td><?= htmlspecialchars($peserta['asal_instansi']) ?></td></tr>
    <tr><th>NIM/NIS</th><td><?= htmlspecialchars($peserta['nim_nis']) ?></td></tr>
    <tr><th>Jurusan/Prodi</th><td><?= htmlspecialchars($peserta['jurusan_prodi']) ?></td></tr>
    <tr><th>Tempat, Tanggal Lahir</th><td><?= $peserta['tempat_lahir'] . ", " . $peserta['tanggal_lahir'] ?></td></tr>
    <tr><th>No. HP</th><td><?= htmlspecialchars($peserta['no_hp']) ?></td></tr>
    <tr><th>Email</th><td><?= htmlspecialchars($peserta['email']) ?></td></tr>
    <tr><th>Alamat</th><td><?= nl2br(htmlspecialchars($peserta['alamat'])) ?></td></tr>
    <tr><th>Tanggal Magang</th><td><?= $peserta['tanggal_mulai'] . " s/d " . $peserta['tanggal_selesai'] ?></td></tr>
    <tr><th>Status Magang</th><td><?= $peserta['status_magang'] ?></td></tr>
    <tr><th>Foto</th><td><img src="uploads/foto/<?= $peserta['foto_diri'] ?>" class="foto"></td></tr>
    <tr><th>Dokumen Tambahan</th><td><a href="uploads/dokumen/<?= $peserta['dokumen_tambahan'] ?>" target="_blank">Lihat Dokumen</a></td></tr>
    <tr><th>File Permohonan</th><td>
      <?php if ($peserta['file_permohonan']) { ?>
        <a href="uploads/permohonan/<?= $peserta['file_permohonan'] ?>" target="_blank">Download</a>
      <?php } else { echo "-"; } ?>
    </td></tr>
    <tr><th>Status Permohonan</th><td><?= $peserta['status_permohonan'] ?? '-' ?></td></tr>
  </table>
</body>
</html>
