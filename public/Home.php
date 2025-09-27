<?php
// Home.php
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>TVRI Kalteng - Magang</title>
  <link rel="stylesheet" href="public/asset/css/style.css"> <!-- nanti CSS global -->
</head>
<body>

<?php include(__DIR__ . "/includes/header.php"); ?>

<main>
  <!-- Banner Promosi -->
  <div class="banner">
    <img id="banner-img" src="https://via.placeholder.com/1200x400/0066cc/ffffff?text=Kegiatan+Magang+1" alt="Banner 1">
    <div class="caption" id="banner-caption">Kegiatan magang reporter lapangan</div>
  </div>

  <!-- Konten -->
  <div class="container">
    <!-- Kolom Berita -->
    <div class="news">
      <h2>📢 Berita & Informasi</h2>
      <div id="news-list"></div>
    </div>

    <!-- Kolom Petunjuk -->
    <div class="instructions">
      <h2>📝 Petunjuk Pendaftaran</h2>
      <ol>
        <li>Login atau buat akun baru.</li>
        <li>Upload surat permohonan dari sekolah/universitas.</li>
        <li>Tunggu surat balasan persetujuan dari TVRI.</li>
        <li>Isi formulir data pribadi & dokumen tambahan.</li>
        <li>Cek status pendaftaran di dashboard.</li>
        <li>Ikuti penempatan sesuai bidang jika diterima.</li>
        <li>Unduh sertifikat setelah magang selesai.</li>
      </ol>
    </div>
  </div>
</main>

<?php include(__DIR__ . "/includes/footer.php"); ?>

<script>
// Banner Slider
let banners = [
  {src:"https://via.placeholder.com/1200x400/0066cc/ffffff?text=Kegiatan+Magang+1", caption:"Kegiatan magang reporter lapangan"},
  {src:"https://via.placeholder.com/1200x400/cc0000/ffffff?text=Kegiatan+Magang+2", caption:"Peserta magang di studio TVRI"},
  {src:"https://via.placeholder.com/1200x400/009933/ffffff?text=Kegiatan+Magang+3", caption:"Pembekalan peserta oleh staff TVRI"}
];
let current = 0;
const bannerImg = document.getElementById("banner-img");
const bannerCaption = document.getElementById("banner-caption");

setInterval(()=>{
  current = (current + 1) % banners.length;
  bannerImg.src = banners[current].src;
  bannerCaption.textContent = banners[current].caption;
}, 4000);

// Berita / Informasi
const newsData = [
  {title:"Pendaftaran Gelombang 1 Dibuka", date:"10 Sept 2025", content:"Peserta dapat mendaftar mulai tanggal 15 September melalui sistem online."},
  {title:"Kuota Magang Teknik Penuh", date:"5 Sept 2025", content:"Bidang Teknik sudah mencapai kuota. Silakan pilih bidang lain."},
  {title:"Penyerahan Sertifikat Periode Juli", date:"30 Agustus 2025", content:"Peserta periode Juli dapat mengambil sertifikat di dashboard akun masing-masing."}
];

const newsList = document.getElementById("news-list");
newsData.forEach(n=>{
  const card = document.createElement("div");
  card.className = "card";
  card.innerHTML = `
    <h3>${n.title}</h3>
    <small>${n.date}</small>
    <p>${n.content}</p>
  `;
  newsList.appendChild(card);
});
</script>

</body>
</html>
