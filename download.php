<?php
if (isset($_GET['url'])) {
    $url = $_GET['url'];

    if (strpos($url, 'https://api.qrserver.com/') === 0) {
        $image = file_get_contents($url);
        if ($image !== false) {
            header('Content-Type: image/png');
            header('Content-Disposition: attachment; filename="qrcode.png"');
            echo $image;
            exit;
        }
    }
}
echo "Invalid or failed to download QR code.";
