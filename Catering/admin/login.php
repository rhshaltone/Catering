<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Elite Events Admin Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background:#f4f4f4;
            display:flex;
            align-items:center;
            justify-content:center;
            height:100vh;
            margin:0;
        }
        .login-box {
            background:#fff;
            padding:24px;
            border-radius:8px;
            box-shadow:0 2px 8px rgba(0,0,0,0.1);
            width:320px;
        }
        h2 {
            margin-top:0;
            margin-bottom:16px;
            text-align:center;
        }
        label {
            display:block;
            margin-bottom:4px;
            font-weight:bold;
        }
        input {
            width:100%;
            padding:8px;
            margin-bottom:12px;
            border:1px solid #ccc;
            border-radius:4px;
        }
        button {
            width:100%;
            padding:10px;
            border:none;
            border-radius:4px;
            background:#218D8D;
            color:#fff;
            font-weight:bold;
            cursor:pointer;
        }
        button:hover {
            background:#1a6f6f;
        }
        .error {
            color:#c01530;
            margin-bottom:12px;
            text-align:center;
        }
    </style>
</head>
<body>
<div class="login-box">
    <h2>Admin Login</h2>

    <?php if (!empty($_SESSION['error'])): ?>
        <div class="error">
            <?php
                echo htmlspecialchars($_SESSION['error']);
                unset($_SESSION['error']);
            ?>
        </div>
    <?php endif; ?>

    <form action="check_login.php" method="post" autocomplete="off">
        <label for="username">Username</label>
        <input id="username" name="username" type="text" required>

        <label for="password">Password</label>
        <input id="password" name="password" type="password" required>

        <input type="hidden" name="_csrf" value="<?php echo htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8'); ?>">
        <button type="submit">Login</button>
    </form>
</div>
</body>
</html>
