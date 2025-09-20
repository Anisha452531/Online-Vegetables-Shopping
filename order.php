<?php
include 'db.php';
$cust_id = $_GET['cust_id'] ?? 0;
$res = $conn->query("SELECT * FROM Products");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Order Products</title>
    <style>
        body {
            background: #f1f8e9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 40px;
        }

        h2 {
            text-align: center;
            color: #388e3c;
            margin-bottom: 30px;
        }

        form {
            max-width: 900px;
            margin: auto;
        }

        .products-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }

        .product-card {
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            padding: 20px;
            width: 220px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 16px rgba(0,0,0,0.15);
        }

        .product-card input[type="checkbox"] {
            margin-bottom: 10px;
            transform: scale(1.2);
        }

        .product-card label {
            font-size: 18px;
            margin-bottom: 10px;
            color: #2e7d32;
            text-align: center;
        }

        .product-card input[type="number"] {
            width: 70px;
            padding: 5px;
            font-size: 14px;
            text-align: center;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        button {
            display: block;
            margin: 30px auto 0;
            padding: 12px 30px;
            background: #66bb6a;
            color: white;
            font-size: 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        button:hover {
            background: #388e3c;
        }

        @media (max-width: 600px) {
            .product-card {
                width: 100%;
            }
        }
    </style>
</head>
<body>

    <h2>Select Products</h2>

    <form method="post" action="checkout.php">
        <div class="products-container">
            <?php while ($row = $res->fetch_assoc()): ?>
                <div class="product-card">
                    <input type="checkbox" name="products[]" value="<?= $row['ProductName'] ?>,<?= $row['Rate'] ?>" onchange="toggleQuantity(this)">
                    <label><?= $row['ProductName'] ?> <br> Rs.<?= number_format($row['Rate'], 2) ?> / kg</label>
                    Quantity: <input type="number" name="quantities[<?= $row['ProductName'] ?>]" min="1" value="1" disabled>
                </div>
            <?php endwhile; ?>
        </div>

        <input type="hidden" name="cust_id" value="<?= $cust_id ?>">
        <button type="submit">Buy Now</button>
    </form>

    <script>
        function toggleQuantity(checkbox) {
            const quantityInput = checkbox.closest('.product-card').querySelector('input[type="number"]');
            quantityInput.disabled = !checkbox.checked;
        }
    </script>

</body>
</html>
