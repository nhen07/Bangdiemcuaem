<?php
    $hk1 = "";
    $hk2 = "";
    $year = 1;
    $diemTrungBinh = "";
    $xepLoai = "";

    $loi = false;
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $hk1  = trim($_POST["semester1"] ?? "");
        $hk2  = trim($_POST["semester2"] ?? "");
        $year = (int)($_POST["year"] ?? 1);
        if (
            $hk1 === "" || !is_numeric($hk1) || $hk1 < 0 || $hk1 > 10 ||
            $hk2 === "" || !is_numeric($hk2) || $hk2 < 0 || $hk2 > 10
        ) {
            $loi = true;
        }
        if (!$loi) {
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
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bảng Điểm</title>
</head>
<body>

<div class="container">
    <h2>Bảng Điểm</h2>
    <form method="post" action="">
        <div class="form-group">
            <label for="semester1">Học kỳ 1: </label>
            <input type="number" step="0.1" min="0" max="10" name="semester1" id="semester1" value="<?php echo htmlspecialchars($hk1); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="semester2">Học kỳ 2: </label>
            <input type="number" step="0.1" min="0" max="10" name="semester2" id="semester2" value="<?php echo htmlspecialchars($hk2); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="year">Năm</label>
            <select name="year" id="year">
                <option value="1" <?php if($year === 1) echo 'selected'; ?>>1</option>
                <option value="2" <?php if($year === 2) echo 'selected'; ?>>2</option>
            </select>
        </div>
        <div class="form-group">
            <label for="summarise">Điểm trung bình:</label>
            <input type="text" id="summarise" value="<?php echo $diemTrungBinh; ?>" readonly>
        </div>
        <?php if ($xepLoai !== ""): ?>
            <div class="result">Học sinh <?php echo $xepLoai; ?></div>
        <?php endif; ?>

        <div class="button-group">
            <button type="submit">OK</button>
            <button type="reset" onclick="window.location.href=window.location.pathname">Cancel</button>
        </div>
    </form>
</div>

</body>
</html>