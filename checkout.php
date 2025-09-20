<?php
include 'db.php';

$cust_id = $_POST['cust_id'];
$selected_products = $_POST['products'] ?? [];
$quantities = $_POST['quantities'] ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Checkout</title>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap');

    body {
        background: #e8f5e9;
        font-family: 'Inter', Arial, sans-serif;
        padding: 40px 20px;
        margin: 0;
        color: #2e3a25;
        display: flex;
        justify-content: center;
        min-height: 100vh;
    }

    .container {
        background: #fff;
        max-width: 700px;
        width: 100%;
        border-radius: 12px;
        box-shadow: 0 14px 28px rgba(102, 187, 106, 0.3);
        padding: 30px 40px;
        transition: box-shadow 0.3s ease;
    }
    .container:hover {
        box-shadow: 0 18px 40px rgba(102, 187, 106, 0.45);
    }

    h2 {
        font-weight: 600;
        font-size: 2rem;
        margin-bottom: 30px;
        color: #388e3c;
        text-align: center;
        letter-spacing: 1px;
    }

    form {
        display: flex;
        flex-direction: column;
        gap: 30px;
    }

    table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 12px;
        font-size: 1rem;
        color: #2e3a25;
    }

    thead tr th {
        background-color: #81c784;
        color: #1b5e20;
        font-weight: 700;
        padding: 15px 10px;
        border-radius: 10px 10px 0 0;
        text-align: center;
        letter-spacing: 0.05em;
        user-select: none;
    }

    tbody tr {
        background: #f1f8e9;
        box-shadow: 0 4px 8px rgba(129, 199, 132, 0.3);
        border-radius: 10px;
        transition: background-color 0.3s ease;
    }
    tbody tr:hover {
        background-color: #dcedc8;
        box-shadow: 0 6px 14px rgba(102, 187, 106, 0.5);
    }

    tbody tr td {
        padding: 15px 10px;
        text-align: center;
        vertical-align: middle;
        font-weight: 500;
    }

    tbody tr td:first-child {
        font-weight: 600;
        text-align: left;
        padding-left: 25px;
    }

    tfoot tr th {
        text-align: center;
        padding: 15px 10px;
        font-size: 1.25rem;
        font-weight: 700;
        background: #a5d6a7;
        color: #2e7d32;
        border-radius: 0 0 10px 10px;
        letter-spacing: 0.1em;
        user-select: none;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0%, 100% { background-color: #a5d6a7; }
        50% { background-color: #81c784; }
    }

    button {
        padding: 14px 0;
        background: linear-gradient(90deg, #66bb6a 0%, #43a047 100%);
        color: white;
        font-size: 1.3rem;
        font-weight: 700;
        border: none;
        border-radius: 12px;
        cursor: pointer;
        box-shadow: 0 8px 20px rgba(67, 160, 71, 0.5);
        transition: background 0.3s ease, box-shadow 0.3s ease;
    }
    button:hover {
        background: linear-gradient(90deg, #81c784 0%, #66bb6a 100%);
        box-shadow: 0 12px 28px rgba(76, 175, 80, 0.7);
    }
    button:active {
        transform: scale(0.96);
    }

    /* Responsive */
    @media (max-width: 600px) {
        body {
            padding: 20px 10px;
        }
        .container {
            padding: 20px 20px;
        }
        table {
            font-size: 0.9rem;
        }
        thead tr th, tbody tr td {
            padding: 12px 6px;
        }
        button {
            font-size: 1.1rem;
        }
    }
</style>
</head>
<body>
    <div class="container">
        <h2>Check Your Order</h2>
        <form method="post" action="final.php">
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price (Rs.)</th>
                        <th>Quantity</th>
                        <th>Total (Rs.)</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $grand_total = 0;
                foreach ($selected_products as $p) {
                    list($name, $price) = explode(',', $p);
                    $qty = $quantities[$name] ?? 1;
                    $total = $price * $qty;
                    $grand_total += $total;
                ?>
                    <tr>
                        <td><?= htmlspecialchars($name) ?></td>
                        <td><?= number_format($price, 2) ?></td>
                        <td><?= (int)$qty ?></td>
                        <td><?= number_format($total, 2) ?></td>
                    </tr>
                    <input type="hidden" name="products[]" value="<?= htmlspecialchars($name) ?>">
                    <input type="hidden" name="prices[<?= htmlspecialchars($name) ?>]" value="<?= $price ?>">
                    <input type="hidden" name="quantities[<?= htmlspecialchars($name) ?>]" value="<?= (int)$qty ?>">
                <?php } ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3">Total</th>
                        <th><?= number_format($grand_total, 2) ?></th>
                    </tr>
                </tfoot>
            </table>

            <input type="hidden" name="cust_id" value="<?= htmlspecialchars($cust_id) ?>">
            <input type="hidden" name="grand_total" value="<?= $grand_total ?>">
            <button type="submit">Buy</button>
        </form>
    </div>
</body>
</html>
