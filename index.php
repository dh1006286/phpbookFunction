<?php
    declare(strict_types =1);
    $cards = [
        'trapinch' => ['price' => 5.10, 'stock' => 8, 'picture' => 'pictures\trapinch.png'],
        'pikachu' => ['price' => 7.99, 'stock' => 5, 'picture' => 'pictures\pikachu.png'],
        'mew' => ['price' => 12.50, 'stock' => 2, 'picture' => 'pictures\mew.png'],
    ];

    $tax = 20;

    function get_reorder_message(int $stock) : string 
    {
        return ($stock < 5) ? 'Yes' : 'N0';
    }

    function get_total_value(float $price, int $amount) : float 
    {
        return ($price * $amount);
    }

     function get_tax_due(float $price, int $amount, int $tax) : float 
    {
        return ($price * $amount) * ($tax /100);
    }
    ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="styles.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <h1>Pokemon Card Shop</h1>
    <h2>Stock Control</h2>
    <table class="table table-success table-striped-columns">
        <tr>
            <th>Pokemon</th><th>Stock</th><th>Re-Order</th><th>Total Value</th><th>Tax Due</th><th>Image</th>
        </tr>
        <?php foreach ($cards as $product_name => $data) {?>
        <tr>
            <td><?= $product_name ?></td>
            <td><?= $data['stock']?></td>
            <td><?= get_reorder_message($data['stock']) ?></td>
            <td>$<?= get_total_value($data['price'], $data['stock'])?></td>
            <td>$<?= get_tax_due($data['price'], $data['stock'], $tax)?></td>
            <td><img src=<?= $data['picture']?> alt=""></td>
        </tr>
        <?php } ?>
    </table>
    
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>