<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ví dụ về mảng</title>
</head>
<body>
    <?php>
        $colors = array("red", "green", "blue", "yellow");
        foreach($colors as $color) {
            echo "<span style='color:$color'>$color</span><br>";
        }
    ?>
    <?php>
        $colors = array("red" => "Đỏ", "green" => "Xanh lá", "blue" => "Xanh dương", "yellow" => "Vàng");
        foreach($colors as $color => $value) {
            echo "<"$color is $value <br>";
        }
    ?>
</body>
</html>