<?php
include "BarcodeGenerator.php"; 
$pa = $_GET['pa'];
$tn = $_GET['tn'];
$am = $_GET['am'];
$upiLink = 'upi://pay?pa=' . urlencode($pa) . '&tn=' . urlencode($tn) . '&am=' . urlencode($am);

header('Content-Type: image/png');
QRcode::png($upiLink, false, QR_ECLEVEL_H, 6, 1);
