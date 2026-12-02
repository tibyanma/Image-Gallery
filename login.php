<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        body {
            background: #a3c4d4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        * {
            font-family: sans-serif;
            box-sizing: border-box;
        }
        form {
            width: 500px;
            border: 2px solid #ccc;
            padding: 30px;
            background: #fff;
            border-radius: 15px;
        }
        h2 {
            text-align: center;
            margin-bottom: 40px;
        }
        input {
            display: block;
            border: 2px solid #ccc;
            width: 95%;
            padding: 10px;
            margin: 10px auto;
            border-radius: 5px;
        }
        label {
            color: #888;
            font-size: 18px;
            padding: 10px;
        }
        button {
            float: right;
            background: #555;
            padding: 10px 15px;
            color: #fff;
            border-radius: 5px;
            margin-right: 10px;
            border: none;
        }
        button:hover {
            opacity: .7;
        }
        .error {
            background: #f2dede;
            color: #a94442;
            padding: 10px;
            width: 95%;
            border-radius: 5px;
            margin: 20px auto;
        }
    </style>
</head>
<body>
    <form action="auth.php" method="post">
        <h2>Login</h2>
        <?php if (isset($_GET['error'])): ?>
            <div class="error">
                <?php echo htmlspecialchars($_GET['error']); ?>
            </div>
        <?php endif; ?>
        <p>
            <label>Username</label>
            <input type="text" name="user" required>
        </p>
        <p>
            <label>Password</label>
            <input type="password" name="pass" required>
        </p>
        <button type="submit">Login</button>
    </form>
</body>
</html>