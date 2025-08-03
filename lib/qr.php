<?php
require_once 'phpqrcode.php';

if (isset($_GET['text'])) {
    $text = $_GET['text'];
    QRcode::png($text);
}
