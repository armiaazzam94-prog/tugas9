<?php
// fungsi.php
// Pastikan file ini dipanggil via method POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: form.html?err=' . urlencode('Akses tidak valid.'));
  exit;
}

// CSRF sangat sederhana (hanya contoh)
$expected = hash('sha256', 'token-rahasia');
if (!isset($_POST['csrf']) || $_POST['csrf'] !== $expected) {
  header('Location: form.html?err=' . urlencode('Token tidak valid.'));
  exit;
}

// Helper untuk mengamankan output (anti-XSS)
function e($str) { return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8'); }

// Ambil & validasi input
$nama  = trim($_POST['nama'] ?? '');
$email = trim($_POST['email'] ?? '');
$telp  = trim($_POST['telp'] ?? '');
$jk    = trim($_POST['jk'] ?? '');
$minat = $_POST['minat'] ?? [];
$pesan = trim($_POST['pesan'] ?? '');

$errors = [];

// Validasi wajib
if ($nama === '' || mb_strlen($nama) < 3) {
  $errors[] = 'Nama minimal 3 karakter.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  $errors[] = 'Email tidak valid.';
}
if ($jk !== 'Laki-laki' && $jk !== 'Perempuan') {
  $errors[] = 'Pilih jenis kelamin.';
}
if ($telp !== '' && !preg_match('/^0[0-9]{9,13}$/', $telp)) {
  $errors[] = 'Nomor telepon tidak sesuai format.';
}

// Jika error, kembali ke form dengan pesan
if ($errors) {
  header('Location: form.html?err=' . urlencode(implode(' ', $errors)));
  exit;
}

// (Opsional) Simpan ke file CSV sederhana
$folder = __DIR__ . '/data';
if (!is_dir($folder)) mkdir($folder, 0777, true);
$fp = fopen($folder . '/pendaftaran.csv', 'a');
fputcsv($fp, [date('c'), $nama, $email, $telp, $jk, implode('|', (array)$minat), $pesan]);
fclose($fp);

// Tampilkan hasil
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Data Terkirim</title>
  <style>
    body{font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,Arial,sans-serif;max-width:720px;margin:40px auto;padding:0 16px}
    .card{border:1px solid #ddd;border-radius:12px;padding:16px}
    .row{display:grid;grid-template-columns:160px 1fr;gap:8px}
    .row div{padding:6px 0;border-bottom:1px dashed #e5e5e5}
  </style>
</head>
<body>
  <h1>Terima kasih! 🎉</h1>
  <p>Berikut ringkasan data yang kamu kirim:</p>

  <div class="card">
    <div class="row"><strong>Nama</strong><div><?= e($nama) ?></div></div>
    <div class="row"><strong>Email</strong><div><?= e($email) ?></div></div>
    <div class="row"><strong>Telepon</strong><div><?= e($telp) ?: '-' ?></div></div>
    <div class="row"><strong>Jenis Kelamin</strong><div><?= e($jk) ?></div></div>
    <div class="row"><strong>Minat</strong><div><?= $minat ? e(implode(', ', $minat)) : '-' ?></div></div>
    <div class="row"><strong>Pesan</strong><div><?= nl2br(e($pesan)) ?: '-' ?></div></div>
  </div>

  <p style="margin-top:18px;">
    <a href="form.html">← Kembali ke Form</a>
  </p>
</body>
</html>

