<?php
session_start();
include(__DIR__ . "/connection.php");

// Pastikan hanya admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: Login_Admin.php");
    exit;
}

if (isset($_GET['id']) && isset($_GET['status'])) {
    $permohonan_id = intval($_GET['id']);
    $status = $_GET['status'];

    // Validasi status
    $allowed = ['disetujui','ditolak','disposisi'];
    if (!in_array($status, $allowed)) {
        die("Status tidak valid!");
    }

    // Pastikan ID permohonan ada
    $cek = $conn->prepare("SELECT 1 FROM permohonan WHERE permohonan_id=?");
    $cek->bind_param("i", $permohonan_id);
    $cek->execute();
    $cek->store_result();

    if ($cek->num_rows > 0) {
        // Update status
        $stmt = $conn->prepare("UPDATE permohonan SET status_permohonan=? WHERE permohonan_id=?");
        $stmt->bind_param("si", $status, $permohonan_id);

        if ($stmt->execute()) {
            $_SESSION['msg'] = "✅ Status permohonan berhasil diperbarui.";
        } else {
            $_SESSION['msg'] = "❌ Gagal memperbarui status: " . $conn->error;
        }
    } else {
        $_SESSION['msg'] = "⚠️ Data permohonan tidak ditemukan.";
    }

    header("Location: Kelola_Pendaftar.php");
    exit;
} else {
    echo "Parameter tidak lengkap.";
}
