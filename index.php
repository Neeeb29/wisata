<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WISATA KABUPATEN LAHAT</title>
    <style>
        body {
            background-image: url('IMG/lahat.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            color: #222;
        }
        .header {
            background: rgba(44, 62, 80, 0.92);
            padding: 32px 0 18px 0;
            border-bottom-left-radius: 18px;
            border-bottom-right-radius: 18px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.2);
            text-align: center;
        }
        .header h1 {
            color: #00eaff;
            margin-bottom: 8px;
            text-shadow: 2px 2px 8px #222;
            font-size: 2.5rem;
            letter-spacing: 1px;
        }
        nav ul {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            justify-content: center;
            gap: 32px;
        }
        nav ul li a {
            color: #00eaff;
            text-decoration: none;
            font-weight: bold;
            font-size: 1.1rem;
            padding: 8px 18px;
            border-radius: 6px;
            transition: background 0.2s, color 0.2s;
        }
        nav ul li a:hover {
            background: #00eaff;
            color: #222;
        }
        main {
            max-width: 1100px;
            margin: 40px auto;
            background: rgba(255,255,255,0.85);
            border-radius: 16px;
            box-shadow: 0 0 24px rgba(0,0,0,0.15);
            padding: 32px 24px;
        }
        .img-grid {
            display: flex;
            gap: 24px;
            justify-content: center;
            margin-bottom: 32px;
            flex-wrap: wrap;
        }
        .img-grid img {
            border-radius: 12px;
            box-shadow: 0 0 12px rgba(44,62,80,0.25);
            width: 32%;
            min-width: 220px;
            max-width: 340px;
            height: 200px;
            object-fit: cover;
            background: #222;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .img-grid img:hover {
            transform: scale(1.05);
            box-shadow: 0 0 24px #00eaff88;
        }
        h2 {
            background: rgba(44, 62, 80, 0.85);
            color: #00eaff;
            padding: 14px 0;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 24px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
            font-size: 2rem;
            letter-spacing: 1px;
        }
        .video-grid {
            display: flex;
            gap: 24px;
            justify-content: center;
            flex-wrap: wrap;
        }
        .video-grid iframe {
            border-radius: 10px;
            box-shadow: 0 0 12px rgba(44,62,80,0.25);
            width: 320px;
            height: 180px;
            background: #222;
            transition: box-shadow 0.2s;
        }
        .video-grid iframe:hover {
            box-shadow: 0 0 24px #00eaff88;
        }
        footer {
            background: rgba(44, 62, 80, 0.92);
            color: #fff;
            text-align: center;
            padding: 18px 0;
            border-top-left-radius: 18px;
            border-top-right-radius: 18px;
            margin-top: 40px;
            box-shadow: 0 -2px 12px rgba(0,0,0,0.2);
            font-size: 1.1rem;
            letter-spacing: 1px;
        }
        .img-link img, .video-link iframe {
            cursor: pointer;
            transition: box-shadow 0.2s, transform 0.2s;
        }
        .img-link img:hover, .video-link iframe:hover {
            box-shadow: 0 0 24px #00eaff88;
            transform: scale(1.05);
        }
        @media (max-width: 900px) {
            main {
                padding: 18px 6px;
            }
            .img-grid img, .video-grid iframe {
                width: 100%;
                max-width: 100%;
                min-width: unset;
                height: 160px;
            }
            .img-grid, .video-grid {
                flex-direction: column;
                gap: 18px;
            }
            .header h1 {
                font-size: 1.5rem;
            }
            h2 {
                font-size: 1.2rem;
                padding: 10px 0;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <h1>WISATA KABUPATEN LAHAT</h1>
        <nav>
            <ul>
                <li><a href="index.php">BERANDA</a></li>
                <li><a href="tentang.php">TENTANG KABUPATEN LAHAT</a></li>
                <li><a href="destinasi.php">DESTINASI WISATA</a></li>
                <li><a href="kontak.php">KONTAK</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <div class="img-grid">
            <div>
                <a href="https://maps.google.com/?q=Bukit+Besak+Lahat" target="_blank" class="img-link">
                    <img src="IMG/bukit.jpg" alt="Bukit Besak">
                </a>
            </div>
            <div>
                <a href="https://maps.google.com/?q=Air+Terjun+Lahat" target="_blank" class="img-link">
                    <img src="IMG/airterjun.jpg" alt="Air Terjun">
                </a>
            </div>
            <div>
                <a href="https://maps.google.com/?q=Batu+Macan+Lahat" target="_blank" class="img-link">
                    <img src="IMG/batu macan.jpg" alt="Batu Macan">
                </a>
            </div>
        </div>
        <section>
            <h2>VIDEO WISATA KABUPATEN LAHAT</h2>
            <div class="video-grid">
                <div>
                    <a href="https://maps.google.com/?q=Bukit+Besak+Lahat" target="_blank" class="video-link">
                        <iframe src="https://www.youtube.com/embed/ePbJQfMFwlU" frameborder="0" allowfullscreen></iframe>
                    </a>
                </div>
                <div>
                    <a href="https://maps.google.com/?q=Air+Terjun+Lahat" target="_blank" class="video-link">
                        <iframe src="https://www.youtube.com/embed/jTv9wUS7l5Y" frameborder="0" allowfullscreen></iframe>
                    </a>
                </div>
                <div>
                    <a href="https://maps.google.com/?q=Batu+Macan+Lahat" target="_blank" class="video-link">
                        <iframe src="https://www.youtube.com/embed/FQLL79Ks3wA" frameborder="0" allowfullscreen></iframe>
                    </a>
                </div>
            </div>
        </section>
    </main>
    <footer>
        <p>&copy; SB</p>
    </footer>
</body>
</html>