<?php
class QRcode {
    public static function png($text, $outfile = false, $level = 'L', $size = 3, $margin = 4) {
        $ch = curl_init();
        $url = "https://api.qrserver.com/v1/create-qr-code/?" . http_build_query([
            'data' => $text,
            'size' => ($size * 10) . 'x' . ($size * 10),
            'margin' => $margin
        ]);

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        $qrImage = curl_exec($ch);
        curl_close($ch);

        if ($outfile) {
            file_put_contents($outfile, $qrImage);
        } else {
            header('Content-Type: image/png');
            echo $qrImage;
        }
    }
}
