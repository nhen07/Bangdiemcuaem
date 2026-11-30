<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        // $cars = array("Volvo", "BMW", "Toyota"); 
        // // echo $cars[0];
        // $cars [1] = "Mercedes"; 
        // echo $cars[1];
        // Lặp qua 1 mảng có chỉ số
        $cars = array("Volvo", "BMW", "Toyota");
        foreach ($cars as $x) {
        echo "$x <br>";
        }
    ?>

</body>
</html>