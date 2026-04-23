<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smash House</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<img class="logo" src="img/logo3.png" alt="" >

<?php

$lanches = [
    ["nome" => "X-Burger", "preco" => 15.00, "img" => "img/3.jpeg"],
    ["nome" => "X-Salada", "preco" => 18.00, "img" => "img/4.jpeg"],
    ["nome" => "X-Bacon", "preco" => 20.00, "img" => "img/2.jpeg"]
];

$acompanhamentos = [
    ["nome" => "Batata Frita", "preco" => 10.00, "img" => "img/acom (3).jpeg"],
    ["nome" => "Onion Rings", "preco" => 12.00, "img" => "img/acom (2).jpeg"],
    ["nome" => "Nuggets", "preco" => 14.00, "img" => "img/acom (1).jpeg"]
];

$refrigerantes = [
    ["nome" => "Coca-Cola", "preco" => 8.00, "img" => "img/gua.jpeg"],
    ["nome" => "Guaraná", "preco" => 7.00, "img" => "img/coca.jpeg"],
    ["nome" => "Fanta", "preco" => 7.50, "img" => "img/fanta.jpeg"]
];

echo "<h2>Lanches</h2>";
echo "<ul>";

foreach ($lanches as $item) {
    echo "<li>";
    echo "<img class='img-item' src='" . $item['img'] . "' width='100'><br>";
    echo "<strong>" . $item['nome'] . "</strong>";
    echo "<div class='preco'>R$ " . $item['preco'] . "</div>";
    echo "<button>Comprar</button>";
    echo "</li><br>";
}

echo "</ul>";

echo "<h2>Acompanhamentos</h2>";
echo "<ul>";

foreach ($acompanhamentos as $item) {
    echo "<li>";
    echo "<img class='img-item' src='" . $item['img'] . "' width='100'><br>";
    echo "<strong>" . $item['nome'] . "</strong>";
    echo "<div class='preco'>R$ " . $item['preco'] . "</div>";
    echo "<button>Comprar</button>";
    echo "</li><br>";
}

echo "</ul>";

echo "<h2>Refrigerantes</h2>";
echo "<ul>";

foreach ($refrigerantes as $item) {
    echo "<li>";
    echo "<img class='img-item' src='" . $item['img'] . "' width='100'><br>";
    echo "<strong>" . $item['nome'] . "</strong>";
    echo "<div class='preco'>R$ " . $item['preco'] . "</div>";
    echo "<button>Comprar</button>";
    echo "</li><br>";
}

echo "</ul>";

?>

</body>
</html>