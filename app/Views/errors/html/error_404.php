<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>404 — Halaman Tidak Ditemukan — E-Asfarm</title>
  <link rel="icon" type="image/svg+xml" href="<?= base_url('favicon.svg') ?>">
  <style>
    :root {
      --bg: #FAF9F6;
      --surface: #FFFFFF;
      --accent: #0E7AE6;
      --accent-dark: #0A63BD;
      --ink: #13253A;
      --muted: #526071;
      --border: rgba(19, 37, 58, 0.12);
    }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 24px;
      background: var(--bg);
      color: var(--ink);
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
      line-height: 1.6;
    }
    .box {
      max-width: 460px;
      width: 100%;
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 24px;
      padding: 40px 30px;
      text-align: center;
    }
    .code {
      font-size: 3.5rem;
      font-weight: 800;
      color: var(--accent);
      line-height: 1;
      margin-bottom: 12px;
    }
    h1 { font-size: 1.4rem; margin-bottom: 10px; }
    p { color: var(--muted); font-size: 0.95rem; margin-bottom: 24px; }
    .btn {
      display: inline-block;
      background: var(--accent);
      color: #fff;
      text-decoration: none;
      font-weight: 700;
      padding: 12px 28px;
      border-radius: 12px;
    }
    .btn:hover { background: var(--accent-dark); }
  </style>
</head>
<body>
  <main class="box">
    <div class="code">404</div>
    <h1>Halaman Tidak Ditemukan</h1>
    <p>
      <?php if (ENVIRONMENT !== 'production' && !empty($message)): ?>
        <?= nl2br(esc($message)) ?>
      <?php else: ?>
        Halaman yang Anda cari mungkin sudah dipindahkan atau tidak tersedia.
      <?php endif; ?>
    </p>
    <a href="<?= base_url('/') ?>" class="btn">Kembali ke Beranda</a>
  </main>
</body>
</html>
