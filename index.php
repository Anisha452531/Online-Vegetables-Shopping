<?php ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>GreenGrab - Welcome</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(to bottom right, #c8e6c9, #a5d6a7);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      color: #1b5e20;
      overflow: hidden;
      padding: 20px;
    }

    h1 {
      font-size: 3.5rem;
      color: #2e7d32;
      text-shadow: 2px 2px #c5e1a5;
      animation: popIn 1.2s ease-out;
    }

    #greeting {
      font-size: 1.6rem;
      margin-top: 10px;
      color: #33691e;
      font-weight: 500;
      animation: fadeIn 2s ease-in-out;
    }

    .intro {
      font-size: 1.2rem;
      max-width: 700px;
      margin: 30px auto;
      line-height: 1.6;
      color: #2e7d32;
      background: rgba(255, 255, 255, 0.3);
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      animation: slideUp 1.5s ease-out;
    }

    .btn {
      background: linear-gradient(145deg, #66bb6a, #43a047);
      color: white;
      padding: 15px 35px;
      text-decoration: none;
      border-radius: 12px;
      margin: 20px 15px;
      font-size: 20px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
      transition: all 0.3s ease;
      display: inline-block;
    }

    .btn:hover {
      background: linear-gradient(145deg, #43a047, #2e7d32);
      transform: scale(1.08);
      box-shadow: 0 12px 24px rgba(0, 0, 0, 0.3);
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @keyframes popIn {
      0% { opacity: 0; transform: scale(0.8); }
      100% { opacity: 1; transform: scale(1); }
    }

    @keyframes slideUp {
      from { opacity: 0; transform: translateY(40px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 600px) {
      h1 { font-size: 2.2rem; }
      #greeting { font-size: 1.2rem; }
      .intro { font-size: 1rem; padding: 15px; }
      .btn { font-size: 18px; padding: 12px 25px; }
    }
  </style>
</head>
<body>

  <h1>Welcome to GreenGrab</h1>
  <div id="greeting">Loading your personalized message...</div>

  <div class="intro">
    🌿 <strong>GreenGrab</strong> is your one-stop destination for farm-fresh, 100% organic vegetables — harvested with love and delivered with care.  
    <br><br>
    🍅🥦 Embrace healthy living, support local farmers, and taste the difference.  
    <br><br>
    🛒 Just one click away from nature's basket!
  </div>

  <a class="btn" href="login.php">User</a>
  <a class="btn" href="admin.php">Admin</a>

  <script>
    const greeting = document.getElementById("greeting");
    const hour = new Date().getHours();
    let greetText = "";

    if (hour < 12) greetText = "Good Morning 🌞 Start your day fresh with organic picks!";
    else if (hour < 18) greetText = "Good Afternoon 🌿 Let GreenGrab fuel your afternoon!";
    else greetText = "Good Evening 🌙 Unwind with wholesome organic goodness.";

    greeting.textContent = greetText;
  </script>

</body>
</html>
