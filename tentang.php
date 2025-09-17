<?php
// Data desa
$judul = "TENTANG KABUPATEN LAHAT";

$deskripsi = "Lahat adalah salah satu kabupaten di Provinsi Sumatera Selatan, Indonesia. Ibu kotanya adalah Kecamatan Lahat. Kabupaten Lahat terdiri dari 7 kecamatan induk yaitu Lahat, Kikim, Kota Agung, Jarai, Tanjung Sakti, Pulau Pinang, dan Merapi. Namun pasca pemekaran, jumlah Kecamatan di Kabupaten Lahat bertambah menjadi 24 kecamatan. Kabupaten ini terkenal dengan keindahan alam, situs megalitikum, air terjun, serta budaya yang masih terjaga.";
$tentang = [
  "Bukit Besak" => ["gambar" => "IMG/bukit.jpg", "deskripsi" => "Bukit Besak menawarkan pemandangan alam yang menakjubkan dan udara yang sejuk."],
  "Air Terjun" => ["gambar" => "IMG/airterjun.jpg", "deskripsi" => "Air Terjun Lahat memiliki aliran jernih dan suasana hutan yang asri."],
  "Situs Megalitikum" => ["gambar" => "IMG/megalitikum.jpg", "deskripsi" => "Situs Megalitikum menyimpan sejarah budaya kuno yang menarik untuk dikunjungi."]
];

$video = [
  [
    "src" => "VID/lahat.mp4",
    "link" => "https://www.youtube.com/watch?v=ePbJQfMFwlU",
    "poster" => "IMG/pemandanganlahat.jpg"
  ],
  [
    "src" => "VID/airterjun.mp4",
    "link" => "https://www.youtube.com/watch?v=jTv9wUS7l5Y",
    "poster" => "IMG/airterjunlahat.jpg"
  ]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title><?= $judul ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body {
      font-family: 'Segoe UI', Arial, sans-serif;
      color: #f1f1f1;
      background-image: url('IMG/lahat.jpg');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      margin: 0;
      padding: 0;
    }
    .header-tentang {
      background: rgba(44, 62, 80, 0.92);
      padding: 32px 0 18px 0;
      border-bottom-left-radius: 18px;
      border-bottom-right-radius: 18px;
      box-shadow: 0 2px 12px rgba(0,0,0,0.2);
      text-align: center;
      margin-bottom: 0;
    }
    .header-tentang h2 {
      color: #00eaff;
      font-size: 2.5rem;
      margin: 0;
      text-shadow: 2px 2px 8px #222;
      letter-spacing: 1px;
    }
    .galeri-container {
      background-color: rgba(44, 62, 80, 0.85);
      padding: 36px 24px 24px 24px;
      margin: 0 auto 40px auto;
      border-radius: 16px;
      max-width: 1100px;
      box-shadow: 0 0 24px rgba(0,0,0,0.3);
    }
    .deskripsi-box {
      background: rgba(255,255,255,0.09);
      border-radius: 10px;
      padding: 18px 20px;
      margin-bottom: 32px;
      font-size: 1.1rem;
      color: #eafcff;
      text-align: justify;
      box-shadow: 0 2px 8px rgba(0,0,0,0.12);
      letter-spacing: 0.5px;
      text-shadow: 1px 1px 2px #333;
    }
    .media-grid {
      display: flex;
      gap: 30px;
      justify-content: center;
      flex-wrap: wrap;
      margin-bottom: 20px;
    }
    .media-item {
      background: rgba(255,255,255,0.12);
      border-radius: 12px;
      padding: 15px 12px 12px 12px;
      width: 260px;
      text-align: center;
      box-shadow: 0 0 12px rgba(44,62,80,0.18);
      display: flex;
      flex-direction: column;
      align-items: center;
      transition: transform 0.2s, box-shadow 0.2s;
    }
    .media-item:hover {
      transform: translateY(-6px) scale(1.04);
      box-shadow: 0 8px 24px #00eaff44;
    }
    .media-item img, .media-item video {
      width: 230px;
      height: 150px;
      object-fit: cover;
      border-radius: 8px;
      margin-bottom: 12px;
      background: #222;
      box-shadow: 0 0 10px rgba(10, 166, 238, 0.3);
      transition: box-shadow 0.2s;
    }
    .media-item img:hover, .media-item video:hover {
      box-shadow: 0 0 24px #00eaff88;
    }
    .media-item h4 {
      font-size: 1.15rem;
      margin-bottom: 8px;
      color: #00eaff;
      text-shadow: 1px 1px 4px #222;
      letter-spacing: 0.5px;
    }
    .media-item p {
      font-size: 15px;
      line-height: 1.7;
      text-align: justify;
      margin-bottom: 8px;
      color: #eafcff;
      text-shadow: 1px 1px 2px #333;
    }
    .media-item a {
      color: #00eaff;
      text-decoration: underline;
      font-size: 14px;
      margin-top: 6px;
      word-break: break-all;
      transition: color 0.2s;
    }
    .media-item a:hover {
      color: #fff;
    }
    .beranda-btn {
      padding: 12px 32px;
      background-color: #007bff;
      border: none;
      border-radius: 7px;
      color: white;
      cursor: pointer;
      font-size: 1.1rem;
      font-weight: bold;
      margin: 30px auto 0 auto;
      display: block;
      box-shadow: 0 2px 8px rgba(0,0,0,0.18);
      transition: background 0.2s, transform 0.2s;
    }
    .beranda-btn:hover {
      background-color: #00eaff;
      color: #222;
      transform: scale(1.05);
    }
    @media (max-width: 900px) {
      .galeri-container {
        padding: 16px 4px 12px 4px;
        margin: 0 0 18px 0;
      }
      .header-tentang h2 {
        font-size: 1.5rem;
      }
      .media-item {
        width: 100%;
        min-width: 180px;
        padding: 10px 4px 8px 4px;
      }
      .media-item img, .media-item video {
        width: 100%;
        height: 110px;
      }
      .deskripsi-box {
        font-size: 1rem;
        padding: 10px 8px;
      }
    }
  </style>
</head>
<body>
  <div class="header-tentang">
    <h2><?= $judul ?></h2>
  </div>
  <div class="galeri-container">
    <div class="deskripsi-box"><?= $deskripsi ?></div>
    <div class="media-grid">
      <?php foreach ($tentang as $nama => $data): ?>
        <div class="media-item">
          <img src="<?= $data['gambar'] ?>" alt="<?= $nama ?>">
          <h4><?= $nama ?></h4>
          <p><?= $data['deskripsi'] ?></p>
        </div>
      <?php endforeach; ?>
      <?php foreach ($video as $vid): ?>
        <div class="media-item">
          <video controls poster="<?= $vid['poster'] ?>">
            <source src="<?= $vid['src'] ?>" type="video/mp4">
            Browser Anda tidak mendukung video.
          </video>
          <a href="<?= $vid['link'] ?>" target="_blank">Tonton di YouTube</a>
        </div>
      <?php endforeach; ?>
    </div>
    <a href="index.php">
      <button class="beranda-btn">BERANDA</button>
    </a>
  </div>
</body>
</html>