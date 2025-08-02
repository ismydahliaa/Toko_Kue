<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>ETS Pemograman Web</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      font-family: 'Georgia', serif;
      background-color: #fef9f4;
    }

    /* NAVBAR GAYA KLASIK */
    .navbar {
      background-color: #3e2c23;
      border-bottom: 4px double #d4af7f;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.5);
    }

    .navbar-brand, .nav-link {
      color: #d4af7f !important;
      font-weight: bold;
      font-size: 1.1rem;
      text-transform: uppercase;
    }

    .nav-link:hover {
      color: #ffffff !important;
    }

    header {
      background: linear-gradient(to right, #f3e5ab, #ecd9c6);
      padding: 5rem 1rem;
    }

    .produk img {
      border-radius: 1rem;
      transition: transform 0.3s;
    }

    .produk img:hover {
      transform: scale(1.05);
    }

    footer {
      background-color: #3e2c23;
      color: #d4af7f;
    }
  </style>
</head>
<body>

  <!-- Navbar Gaya Klasik -->
  <nav class="navbar navbar-expand-lg">
    <div class="container">
      <a class="navbar-brand fw-bold" href="header.php">Maison de Layera</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon bg-light"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav">
            <li class="nav-item"><a class="nav-link" href="tentang_kami.php">Tentang</a></li>
            <li class="nav-item"><a class="nav-link" href="produk.php">Produk</a></li>
            <li class="nav-item"><a class="nav-link" href="testimoni.php">Testimoni</a></li>
            <li class="nav-item"><a class="nav-link" href="pesan.php">Pesan</a></li>
            <li class="nav-item"><a class="nav-link" href="galeri.php">Galeri</a></li>
            <li class="nav-item"><a class="nav-link" href="kontak.php">Kontak</a></li>
        </ul>
      </div>
    </div>
  </nav>