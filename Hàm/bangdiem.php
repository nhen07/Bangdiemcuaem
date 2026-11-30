<?php
$hk1 = $hk2 = $year = "";
$diemTrungBinh = "";
$xepLoai = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $hk1 = (float)$_POST['semester1'];
    $hk2 = (float)$_POST['semester2'];
    $year = (int)$_POST['year'];

    if ($year === 1) {
        $diemTrungBinh = ($hk1 + $hk2) / 2;
    } elseif ($year === 2) {
        $diemTrungBinh = ($hk1 + ($hk2 * 2)) / 3;
    }

    $diemTrungBinh = round($diemTrungBinh, 2);

    switch (true) {
        case ($diemTrungBinh >= 9):
            $xepLoai = "Xuất sắc";
            break;
        case ($diemTrungBinh >= 8):
            $xepLoai = "Giỏi";
            break;
        case ($diemTrungBinh >= 7):
            $xepLoai = "Khá";
            break;
        case ($diemTrungBinh >= 5):
            $xepLoai = "Trung bình";
            break;
        default:
            $xepLoai = "Yếu";
            break;
    }
}
?>
