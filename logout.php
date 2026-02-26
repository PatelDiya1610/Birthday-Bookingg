<?php
session_start();

// Destroy all sessions
session_unset();
session_destroy();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .logout-box {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            max-width: 400px;
            width: 100%;
        }
        .logout-box h2 {
            color: #333;
            margin-bottom: 10px;
        }
        .logout-box p {
            color: #666;
            margin-bottom: 20px;
        }
        .logout-box a {
            display: inline-block;
            padding: 10px 20px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            transition: 0.3s;
        }
        .logout-box a:hover {
            background: #1d4ed8;
        }
    </style>
</head>
<body>
    <div class="logout-box">
        <h2>You have logged out</h2>
        <p>Thank you for using the Admin Panel.</p>
        <a href="login.html">Login Again</a>
    </div>
</body>
</html>