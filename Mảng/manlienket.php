<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        $car = array("brand"=>"Ford", "model"=>"Mustang", "year"=>1964);
        // echo $car["model"];
        $car["year"] = 2024;
        var_dump($car);
    ?>
</body>
</html>