<?php
$pass = "admin123";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST['password'] === $pass) {
        header("Location: admin_dashboard.php");
        exit();
    } else {
        $error = "Wrong Password!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <style>
        body {
            background: linear-gradient(135deg, #a8e6cf, #56ab2f);
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .login-box {
            background: white;
            padding: 30px 40px 40px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            width: 320px;
            text-align: center;
        }
        h2 {
            color: #2e7d32;
            margin-bottom: 25px;
            font-weight: 700;
            letter-spacing: 1.2px;
        }
        input[type="password"] {
            width: 100%;
            padding: 12px;
            font-size: 16px;
            border: 2px solid #81c784;
            border-radius: 8px;
            box-sizing: border-box;
            transition: border-color 0.3s ease;
        }
        input[type="password"]:focus {
            border-color: #388e3c;
            outline: none;
        }
        button[type="submit"] {
            margin-top: 30px;
            background: #4caf50;
            border: none;
            padding: 12px 0;
            width: 100%;
            color: white;
            font-size: 18px;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            box-shadow: 0 6px 15px rgba(76,175,80,0.5);
            transition: background 0.3s ease;
        }
        button[type="submit"]:hover {
            background: #388e3c;
        }
        .error {
            margin-top: 15px;
            color: #d32f2f;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Admin Login</h2>
        <form method="post" autocomplete="off">
            <input type="password" name="password" placeholder="Enter Password" required>
            <button type="submit">Login</button>
        </form>
        <?php if (isset($error)): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
    </div>
</body>
</html>
