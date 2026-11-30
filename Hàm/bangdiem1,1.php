<?php
    // Khai báo biến ban đầu
    $hk1 = "";
    $hk2 = "";
    $year = 1;
    $diemTrungBinh = "";
    $xepLoai = "";

    // Các biến chứa thông báo lỗi (rỗng = không có lỗi)
    $loiHk1 = "";
    $loiHk2 = "";

    // Chỉ chạy khi người dùng bấm nút OK
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        // Lấy dữ liệu từ form
        $hk1 = trim($_POST["semester1"]);
        $hk2 = trim($_POST["semester2"]);
        $year = (int)$_POST["year"];

        // Kiểm tra học kỳ 1
        if ($hk1 == "") {
            $loiHk1 = "Không được để trống";
        } elseif (!is_numeric($hk1)) {
            $loiHk1 = "Phải nhập số";
        } elseif ($hk1 < 0 || $hk1 > 10) {
            $loiHk1 = "Điểm phải từ 0 đến 10";
        }

        // Kiểm tra học kỳ 2
        if ($hk2 == "") {
            $loiHk2 = "Không được để trống";
        } elseif (!is_numeric($hk2)) {
            $loiHk2 = "Phải nhập số";
        } elseif ($hk2 < 0 || $hk2 > 10) {
            $loiHk2 = "Điểm phải từ 0 đến 10";
        }

        // Nếu cả 2 ô đều không có lỗi thì mới tính điểm
        if ($loiHk1 == "" && $loiHk2 == "") {
            $diemTrungBinh = round(($hk1 + $hk2 * 2) / 3, 2);

            if ($diemTrungBinh >= 8) {
                $xepLoai = "Giỏi";
            } elseif ($diemTrungBinh >= 6.5) {
                $xepLoai = "Khá";
            } elseif ($diemTrungBinh >= 5) {
                $xepLoai = "Trung bình";
            } else {
                $xepLoai = "Yếu";
            }
        }
    }
?>