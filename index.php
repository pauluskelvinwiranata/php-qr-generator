<?php
$qr = null;

if (isset($_GET['text']) && !empty($_GET['text'])) {
    $text = urlencode($_GET['text']);
    $qr = "https://api.qrserver.com/v1/create-qr-code/?data={$text}&size=200x200";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>PHP QR Code Generator</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
  <div class="bg-white p-8 rounded shadow-md w-full max-w-md">
    <h1 class="text-2xl font-bold mb-4 text-center">QR Code Generator</h1>
    <form method="GET" action="">
      <input type="text" name="text" placeholder="Enter text or URL"
             class="w-full p-2 border rounded mb-4" required>
      <button type="submit"
              class="w-full bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2 px-4 rounded">
        Generate
      </button>
    </form>

    <?php if ($qr): ?>
      <div class="mt-6 text-center">
        <h2 class="text-lg font-semibold mb-2">QR Code:</h2>
        <img src="<?php echo $qr; ?>" alt="QR Code" class="mx-auto">
        <a href="download.php?url=<?php echo urlencode($qr); ?>"
           class="mt-4 inline-block bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">
          Download PNG
        </a>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>
