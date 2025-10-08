<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Beranda</title>
  <style>
    body {font-family: system-ui, Arial, sans-serif; margin: 2rem; line-height: 1.6}
    h1 {margin-bottom: .25rem}
    .lead {color:#555}
    a.btn {display:inline-block; padding:.6rem 1rem; border:1px solid #222; text-decoration:none; margin-top:1rem}
    a.btn + a.btn { margin-left: .5rem; } /* jarak antar tombol */
  </style>
<body>
  <h1>Selamat datang 👋</h1>
  <p class="lead">Ini konten dari <code>beranda.blade.php</code>—ditampilkan lewat route <code>/</code>.</p>

  <ul>
    <li>Laravel sudah mengarahkan root ke view ini.</li>
    <li>Kamu bisa mulai ngisi komponen/layout nanti.</li>
  </ul>

  <a class="btn" href="/">Muat Ulang</a>
  <a class="btn" href="{{ route('profil') }}">Ke Profil</a>
  <a class="btn" href="{{ route('kontak') }}">Kontak</a>
</body>
</html>
