<?php
    $chieu_dai = "";
    $chieu_rong = "";
    $dien_tich = "";

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $chieu_dai = $_POST['chieu_dai'];
        $chieu_rong = $_POST['chieu_rong'];
        $dien_tich = $chieu_dai * $chieu_rong;
    }
        if($dien_tich > 50) {
            $kq = "lớn quá";
        } 
        else {
            $kq = "nhỏ quá";
        }
?>
