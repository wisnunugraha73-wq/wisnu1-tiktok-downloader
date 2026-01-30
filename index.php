index.php
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Wisnu TikTok Downloader</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(135deg, #000000, #1a1a1a);
      color: #ffffff;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }
    .container {
      background: #111;
      padding: 30px;
      border-radius: 12px;
      width: 100%;
      max-width: 420px;
      box-shadow: 0 0 20px rgba(0,0,0,0.6);
      text-align: center;
    }
    h1 { font-size: 26px; margin-bottom: 10px; }
    p { font-size: 14px; color: #ccc; }
    input {
      width: 100%;
      padding: 12px;
      margin-top: 15px;
      border-radius: 8px;
      border: none;
    }
    button {
      margin-top: 15px;
      width: 100%;
      padding: 12px;
      background: #ff0050;
      border: none;
      color: white;
      font-size: 16px;
      border-radius: 8px;
      cursor: pointer;
    }
    button:hover { background: #e60046; }
    .result { margin-top: 20px; }
    a.download {
      display: inline-block;
      margin-top: 10px;
      padding: 10px 15px;
      background: #00c853;
      color: #fff;
      border-radius: 6px;
      text-decoration: none;
    }
    footer { margin-top: 20px; font-size: 12px; color: #777; }
  </style>
</head>
<body>
<?php
$video = "";
if (isset($_POST['tiktok_url'])) {
  $url = urlencode($_POST['tiktok_url']);
  // Contoh API gratis (bisa diganti)
  $api = "https://tikwm.com/api/?url=$url";
  $json = @file_get_contents($api);
  if ($json) {
    $data = json_decode($json, true);
    if (isset($data['data']['play'])) {
      $video = $data['data']['play'];
    }
  }
}
?>
  <div class="container">
    <h1>Wisnu TikTok Downloader</h1>
    <p>Download video TikTok tanpa watermark</p>

    <form method="POST">
      <input type="text" name="tiktok_url" placeholder="Tempel link TikTok di sini" required>
      <button type="submit">Download</button>
    </form>

    <div class="result">
      <?php if ($video): ?>
        <a class="download" href="<?php echo $video; ?>" target="_blank">⬇ Download Video</a>
      <?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
        <p>Gagal mengambil video. Pastikan link benar.</p>
      <?php endif; ?>
    </div>

    <footer>© 2026 Wisnu TikTok Downloader</footer>
  </div>
</body>
</html>
