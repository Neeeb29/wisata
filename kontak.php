<?php
$judul = "KONTAK";
$kontak = [
    "Email" => ["wisatakabupatenlahat@co.id", "IMG/email.png"],
    "Telepon" => ["0812-3456-7890", "IMG/telepon.png"],
    "Alamat" => [
        "Jl.Rd pjka bedeng bandar agung",
        "IMG/lokasi.png",
        "https://maps.google.com/?q=Jl.Rd+pjka+bedeng+bandar+agung"
    ],
    "Instagram" => ["@lahatpedia", "IMG/ig.jpg", "https://instagram.com/lahatpedia"]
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
      background-image: url('IMG/lahat.jpg');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      font-family: 'Segoe UI', Arial, sans-serif;
      margin: 0;
      padding: 0;
      color: #222;
    }
    .kontak-container {
      background: rgba(44, 62, 80, 0.88);
      padding: 40px 24px 24px 24px;
      margin: 50px auto 0 auto;
      border-radius: 16px;
      max-width: 500px;
      box-shadow: 0 0 24px rgba(0,0,0,0.4);
      backdrop-filter: blur(6px);
    }
    h2 {
      text-align: center;
      font-size: 2.2rem;
      color: #00eaff;
      margin-bottom: 18px;
      text-shadow: 2px 2px 8px #222;
      letter-spacing: 1px;
    }
    p {
      text-align: center;
      color: #eafcff;
      margin-bottom: 24px;
      font-size: 1.1rem;
      text-shadow: 1px 1px 2px #333;
    }
    ul {
      list-style: none;
      padding: 0;
      margin: 0;
    }
    li {
      display: flex;
      align-items: center;
      background: rgba(255,255,255,0.09);
      padding: 14px 16px;
      margin-bottom: 16px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(44,62,80,0.18);
      transition: transform 0.2s, box-shadow 0.2s;
    }
    li:hover {
      transform: scale(1.03);
      box-shadow: 0 8px 24px #00eaff44;
    }
    li img {
      width: 32px;
      height: 32px;
      margin-right: 14px;
      filter: drop-shadow(0 0 3px #131312ff);
      box-shadow: 0 0 8px rgba(10, 9, 9, 0.89);
      border-radius: 50%;
      background: #fff;
      padding: 3px;
    }
    li strong {
      margin-right: 8px;
      color: #00eaff;
      font-size: 1.08rem;
      letter-spacing: 0.5px;
      text-shadow: 1px 1px 4px #222;
      min-width: 80px;
      display: inline-block;
    }
    .info-bold {
      font-weight: bold;
      color: #00eaff;
      letter-spacing: 0.5px;
      text-decoration: none;
      transition: color 0.2s;
    }
    .info-bold:hover {
      color: #fff;
      text-decoration: underline;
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
      margin: 32px auto 0 auto;
      display: block;
      box-shadow: 0 2px 8px rgba(0,0,0,0.18);
      transition: background 0.2s, transform 0.2s;
    }
    .beranda-btn:hover {
      background-color: #00eaff;
      color: #222;
      transform: scale(1.05);
    }
    @media (max-width: 600px) {
      .kontak-container {
        padding: 16px 4px 12px 4px;
        margin: 18px 0 0 0;
        max-width: 98vw;
      }
      h2 {
        font-size: 1.3rem;
        padding: 10px 0;
      }
      li img {
        width: 24px;
        height: 24px;
        margin-right: 8px;
      }
      li strong {
        min-width: 60px;
        font-size: 1rem;
      }
      .beranda-btn {
        padding: 10px 18px;
        font-size: 1rem;
      }
    }
  </style>
</head>
<body>
  <div class="kontak-container">
    <h2><?= $judul ?></h2>
    <p>Hubungi kami melalui:</p>
    <ul>
      <?php foreach ($kontak as $label => $data): ?>
        <?php
          $info = $data[0];
          $icon = $data[1];
          $link = isset($data[2]) ? $data[2] : null;
        ?>
        <li>
          <img src="<?= $icon ?>" alt="<?= $label ?> Icon">
          <strong><?= $label ?>:</strong>
          <?php if ($link): ?>
            <a href="<?= $link ?>" class="info-bold" target="_blank"><?= $info ?></a>
          <?php else: ?>
            <span class="info-bold"><?= $info ?></span>
          <?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ul>
    <a href="index.php">
      <button class="beranda-btn">BERANDA</button>
    </a>
  </div>
</body>
</html>