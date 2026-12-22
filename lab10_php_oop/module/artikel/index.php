<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Artikel - Lab10Web</title>
</head>
<body>
  <section class="container">
    <h2>Daftar Artikel</h2>
    <label for="keyword">Cari artikel</label>
    <input type="search" id="keyword" placeholder="Ketik judul artikel..." autocomplete="off">
    <p id="status" aria-live="polite"></p>
    <div id="article-list"></div>
    <nav id="pagination" aria-label="Navigasi halaman"></nav>
  </section>

  <script src="/Lab10Web/assets/js/artikel-list.js"></script>
</body>
</html>