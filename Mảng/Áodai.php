<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Áo dài Việt Nam</title>
    <style>
        body {
            margin: 20px;
        }
        .product-list {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }
        .product-card {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }
        .product-card img {
            width: 100%;
            height: 320px;
            object-fit: cover;
        }
        .product-card h3 {
            margin: 10px 0 5px;
            font-size: 16px;
            font-weight: normal;
        }
        .product-card p {
            margin: 0;
            font-size: 14px;
            color: #333;
        }
    </style>
</head>
<body>
<div class = "container py-5">
    <h2 class="mb-4">
        Sản phẩm bán chạy
    </h2>
    <div class = "row g-4">

    <?php
        $Product = array(
            "product1" => array(
                "id" => 1,
                "name" => array("Áo dài trắng"),
                "image" => array("https://i.pinimg.com/1200x/7b/f3/4a/7bf34a78950d1001a8a0d004bae0aa8e.jpg"),
                "price" => array(1700000)
            ),
            "product2" => array(
                "id" => 2,
                "name" => array("Áo dài truyền thống"),
                "image" => array("https://i.pinimg.com/1200x/2c/c4/57/2cc4575a68a2aad6699f39ebd75bf94b.jpg"),
                "price" => array(1200000)
            ),
            "product3" => array(
                "id" => 3,  
                "name" => array("Áo dài cách tân"),
                "image" => array("https://i.pinimg.com/1200x/2e/76/cb/2e76cba497fc30dd9775fdf25adf9677.jpg"),
                "price" => array(1500000)
            ),
            "product4" => array(
                "id" => 4,
                "name" => array("Áo dài cưới"),
                "image" => array("https://i.pinimg.com/736x/18/a5/1b/18a51b57052d56e4d86e5f90a559e71c.jpg"),
                "price" => array(2000000)
            )
        );
    ?>

    <div class="product-list">
        <?php
            foreach ($Product as $key => $value) {
                echo "<div class='product-card'>";
                    echo "<img src='".$value["image"][0]."' alt='".$value["name"][0]."'>";
                    echo "<h3>".$value["name"][0]."</h3>";
                    echo "<p>".$value["price"][0]."đ</p>";
                echo "</div>";
            }
        ?>
    </div>
    </div>
</div>
<table class="table">
    <thead>
    </thead>
    <tbody>
        <?php
            foreach ($Product as $key => $value) {
                echo "<tr>";
                echo "<td>".$value["id"]."</td>";
                echo "<td>".$value["name"][0]."</td>";
                echo "<td>".$value["price"][0]."đ</td>";
                echo "</tr>";
            }
        ?>
    </tbody>
</table>
</body>
</html>
