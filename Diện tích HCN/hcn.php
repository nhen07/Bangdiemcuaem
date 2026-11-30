<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tính diện tích hình chữ nhật</title>
</head>
<body>
    <?php
    $chieu_dai = "";
    $chieu_rong = "";
    $dien_tich = "";

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $chieu_dai = $_POST['chieu_dai'];
        $chieu_rong = $_POST['chieu_rong'];

        if($chieu_dai > 0 && $chieu_rong > 0) {
            $dien_tich = $chieu_dai * $chieu_rong;
        } 
        else {
            $dien_tich = "Không hợp lệ";
        }
        if($dien_tich > 50) {
            $kq = "lớn quá";
            // echo "<h1 style='color:red'>Diện tích hình chữ nhật lớn : $dien_tich</h1>";
        } 
        else {
            $kq = "nhỏ quá";
            // echo "<h1 style='color:green'>Diện tích hình chữ nhật nhỏ: $dien_tich</h1>";
        }
    }
?>
<?php
error_reporting(0);
?>

<div class="form-box">
    <form action="" method="POST">
        <div class="header">DIỆN TÍCH HÌNH CHỮ NHẬT</div>
        <table>
            <tr>
                <td>Chiều dài:</td>
                <td>
                    <input type="text" name="chieu_dai" value="<?php echo $chieu_dai; ?>" required>
                </td>
            </tr>
            <tr>
                <td>Chiều rộng:</td>
                <td>
                    <input type="text" name="chieu_rong" value="<?php echo $chieu_rong; ?>" required>
                </td>
            </tr>
            <tr>
                <td>Diện tích:</td>
                <td>
                    <input type="text" name="dien_tich" class="result-input" readonly value="<?php echo $dien_tich; ?>">
                </td>
            </tr>
            <tr>
                <td colspan="2" align="center">
                    <input type="submit" name="tinh" value="Tính" class="btn-submit">
                </td>
            </tr>
        </table>
    </form>
</div>

</body>
</html>
