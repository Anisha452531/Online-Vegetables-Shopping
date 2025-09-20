<?php
include 'db.php';

$cust_id = $_POST['cust_id'];
$products = $_POST['products'] ?? [];
$prices = $_POST['prices'] ?? [];
$quantities = $_POST['quantities'] ?? [];
$grand_total = $_POST['grand_total'] ?? 0;

$stmt = $conn->prepare("INSERT INTO Orders (PName, Cust_Id, Price, Quantity, Total) VALUES (?, ?, ?, ?, ?)");

foreach ($products as $productName) {
    $price = $prices[$productName];
    $quantity = $quantities[$productName];
    $total = $price * $quantity;

    $stmt->bind_param("siddi", $productName, $cust_id, $price, $quantity, $total);
    $stmt->execute();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Order Confirmation</title>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

    body {
        background: linear-gradient(135deg, #009688 0%, #8bc34a 100%);
        font-family: 'Poppins', Arial, sans-serif;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        height: 100vh;
        margin: 0;
        color: #fff;
        text-align: center;
        padding: 20px;
    }

    .card {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(15px);
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.25);
        padding: 40px 60px;
        max-width: 450px;
        width: 100%;
        animation: fadeInUp 1s ease forwards;
    }

    @keyframes fadeInUp {
        0% {
            opacity: 0;
            transform: translateY(40px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    h2 {
        font-size: 2.5rem;
        margin-bottom: 10px;
        font-weight: 700;
        letter-spacing: 1.2px;
        text-shadow: 0 2px 4px rgba(0,0,0,0.3);
    }

    p {
        font-size: 1.2rem;
        margin-bottom: 30px;
        line-height: 1.5;
        text-shadow: 0 1px 3px rgba(0,0,0,0.25);
    }

    .total {
        font-weight: 600;
        font-size: 1.5rem;
        margin-bottom: 35px;
        color: #dcedc8;
        text-shadow: 0 1px 2px rgba(0,0,0,0.2);
    }

    .button {
        background: linear-gradient(135deg, #a4c639, #4caf50);
        color: #fff;
        font-weight: 600;
        font-size: 1.1rem;
        padding: 14px 40px;
        border-radius: 30px;
        text-decoration: none;
        box-shadow: 0 6px 20px rgba(76, 175, 80, 0.6);
        transition: background-color 0.3s ease, color 0.3s ease, transform 0.2s ease;
        display: inline-block;
        user-select: none;
    }
    .button:hover {
        background: linear-gradient(135deg, #4caf50, #81c784);
        box-shadow: 0 10px 30px rgba(129, 199, 132, 0.7);
        transform: scale(1.05);
    }
    .button:active {
        transform: scale(0.98);
    }

    .emoji {
        font-size: 3rem;
        margin-bottom: 20px;
        animation: bounce 2s infinite ease-in-out;
        user-select: none;
    }

    @keyframes bounce {
        0%, 100% {
            transform: translateY(0);
        }
        50% {
            transform: translateY(-15px);
        }
    }
</style>
</head>
<body>
    <div class="card">
        <div class="emoji">🎉🙏</div>
        <h2>Thank You for Your Order!</h2>
        <p>Your support means the world to us. We’re thrilled to have you as a customer and hope you love your purchase.</p>
        <p class="total">Total Paid: Rs. <?= number_format($grand_total, 2) ?></p>
        <p>Keep an eye out for your order confirmation email. Meanwhile, explore our latest collections and enjoy exclusive offers.</p>
        <a href="index.php" class="button">Shop More & Save More!</a>
    </div>
</body>
</html>
