<?php
// Data destinasi wisata
$judul = "DESTINASI WISATA";
$destinasi = [
  "Bukit Besak" => ["IMG/bukit.jpg", "https://maps.google.com/?q=Bukit+Besak+Lahat"],
  "Bukit putri" => ["IMG/bukit putri.jpg", "https://maps.google.com/?q=Bukit+Putri+Lahat"], 
  "Curug bidadari" => ["IMG/curug bidadari.jpg", "https://maps.google.com/?q=Curug+Bidadari+Lahat"], 
  "Curug maung" => ["IMG/curug maung.jpg", "https://maps.google.com/?q=Curug+Maung+Lahat"],
  "Curug senyawa" => ["IMG/curug senyawa.jpg", "https://maps.google.com/?q=Curug+Senyawa+Lahat"],
  "Curug panjang" => ["IMG/airterjun.jpg", "https://maps.google.com/?q=Curug+Panjang+Lahat"],
  "green canyon" => ["IMG/green canyon.jpg", "https://maps.google.com/?q=Green+Canyon+Lahat"],
  "Batu macan" => ["IMG/batu macan.jpg", "https://maps.google.com/?q=Batu+Macan+Lahat"],
  "Batu" => ["IMG/batu.jpg", "https://maps.google.com/?q=Batu+Lahat"],
  "Arca manusia" => ["IMG/megalitikum.jpg", "https://maps.google.com/?q=Arca+Manusia+Lahat"]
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
      background-image: url('IMG/lahat-bg.jpg');
      background-size: cover;
      background-position: center;
      color: #f1f1f1;
      margin: 0;
      padding: 0;
    }
    .wisata-container {
      background: rgba(44, 62, 80, 0.85);
      padding: 40px 24px 24px 24px;
      margin: 40px auto;
      border-radius: 16px;
      max-width: 1200px;
      box-shadow: 0 0 24px rgba(0,0,0,0.3);
    }
    h2 {
      text-align: center;
      font-size: 2.3rem;
      color: #00eaff;
      margin-bottom: 32px;
      text-shadow: 2px 2px 8px #222;
      background: rgba(255,255,255,0.07);
      border-radius: 10px;
      padding: 16px 0;
      box-shadow: 0 2px 8px rgba(0,0,0,0.2);
      letter-spacing: 1px;
    }
    .destinasi-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap: 28px;
      margin-bottom: 32px;
    }
    .destinasi-item {
      background: rgba(255,255,255,0.08);
      padding: 18px 12px 12px 12px;
      border-radius: 12px;
      text-align: center;
      box-shadow: 0 0 12px rgba(44,62,80,0.18);
      transition: transform 0.2s;
    }
    .destinasi-item:hover {
      transform: translateY(-6px) scale(1.03);
      box-shadow: 0 8px 24px rgba(0, 234, 255, 0.15);
    }
    .destinasi-item h3 {
      color: #00eaff;
      font-size: 1.2rem;
      margin-bottom: 12px;
      text-shadow: 1px 1px 4px #222;
      letter-spacing: 0.5px;
    }
    .destinasi-item a {
      display: block;
      border-radius: 10px;
      overflow: hidden;
      transition: box-shadow 0.2s;
    }
    .destinasi-item a:hover img {
      box-shadow: 0 0 24px #00eaff88;
      transform: scale(1.05);
    }
    .destinasi-item img {
      width: 100%;
      max-width: 260px;
      height: 170px;
      object-fit: cover;
      border-radius: 10px;
      box-shadow: 0 0 12px rgba(0, 234, 255, 0.18);
      background: #222;
      margin: 0 auto;
      transition: box-shadow 0.2s, transform 0.2s;
      display: block;
      cursor: pointer;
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
      margin: 0 auto;
      display: block;
      box-shadow: 0 2px 8px rgba(0,0,0,0.18);
      transition: background 0.2s, transform 0.2s;
    }
    .beranda-btn:hover {
      background-color: #00eaff;
      color: #222;
      transform: scale(1.05);
    }
    @media (max-width: 700px) {
      .wisata-container {
        padding: 18px 4px 12px 4px;
        margin: 18px 0;
      }
      h2 {
        font-size: 1.3rem;
        padding: 10px 0;
      }
      .destinasi-item img {
        height: 120px;
        max-width: 100%;
      }
    }
  </style>
</head>
<body>
  <div class="wisata-container">
    <h2><?= $judul ?></h2>
    <div class="destinasi-grid">
      <?php foreach ($destinasi as $nama => $data): ?>
        <div class="destinasi-item">
          <h3><?= htmlspecialchars($nama) ?></h3>
          <a href="<?= htmlspecialchars($data[1]) ?>" target="_blank">
            <img src="<?= htmlspecialchars($data[0]) ?>" alt="<?= htmlspecialchars($nama) ?>">
          </a>
        </div>
      <?php endforeach; ?>
    </div>
    <a href="index.php">
      <button class="beranda-btn">BERANDA</button>
    </a>
  </div>
</body>
</html>