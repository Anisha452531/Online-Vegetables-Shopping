<?php 
include 'db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $stmt = $conn->prepare("INSERT INTO Customers (Name, Phone_No) VALUES (?, ?)");
    $stmt->bind_param("ss", $name, $phone);
    $stmt->execute();
    $cust_id = $stmt->insert_id;
    header("Location: order.php?cust_id=$cust_id");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>GreenGrab - User Login</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            height: 100vh;
            background: linear-gradient(135deg, #a8e6cf, #81c784);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        .blur-bg {
            position: absolute;
            width: 100%;
            height: 100%;
            background: url('https://images.unsplash.com/photo-1501004318641-b39e6451bec6?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80') no-repeat center center/cover;
            filter: blur(8px);
            z-index: -1;
        }

        .login-container {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 40px 30px;
            width: 350px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.18);
            color: #fff;
            text-align: center;
            animation: fadeIn 1s ease-in-out;
        }

        .login-container h2 {
            color:rgb(4, 54, 7);
            margin-bottom: 25px;
            font-size: 28px;
        }

        .input-group {
            margin-bottom: 20px;
        }

        .input-group input {
            width: 100%;
            padding: 12px 15px;
            border: none;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            font-size: 16px;
            transition: 0.3s ease;
        }

        .input-group input:focus {
            outline: none;
            background: rgba(255, 255, 255, 0.3);
            box-shadow: 0 0 5px #66bb6a;
        }

        .login-btn {
            width: 100%;
            padding: 12px;
            background: linear-gradient(to right, #66bb6a, #43a047);
            border: none;
            color: white;
            font-size: 18px;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.4s ease;
        }

        .login-btn:hover {
            background: linear-gradient(to right, #43a047, #2e7d32);
            transform: scale(1.05);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 400px) {
            .login-container {
                width: 90%;
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>

<div class="blur-bg"></div>

<div class="login-container">
    <h2>GreenGrab User Login</h2>
    <form method="post">
        <div class="input-group">
            <input type="text" name="name" placeholder="Enter Name" required>
        </div>
        <div class="input-group">
            <input type="text" name="phone" placeholder="Enter Phone Number" required>
        </div>
        <button class="login-btn" type="submit">Login</button>
    </form>
</div>

</body>
</html>
