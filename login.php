<?php
session_start();

$login_error    = $_SESSION['login_error']    ?? '';
$register_error = $_SESSION['register_error'] ?? '';
$register_ok    = $_SESSION['register_ok']    ?? '';

unset($_SESSION['login_error'], $_SESSION['register_error'], $_SESSION['register_ok']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login – Sitar Indian Restaurant</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
<header>
    <h1>Sitar Indian Restaurant</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="menu.php">Menu</a>
        <a href="order.php">Order</a>
        <a href="merch.php">Merchandise</a>
        <a href="reviews.php">Reviews</a>
    </nav>
</header>

<main>
    <h2>Login</h2>

    <?php if ($login_error): ?>
        <p style="color:#ff8080;"><?php echo htmlspecialchars($login_error); ?></p>
    <?php endif; ?>

    <form action="login_process.php" method="post" class="auth-form">
        <label>
            Username:<br>
            <input type="text" name="username" required>
        </label><br><br>

        <label>
            Password:<br>
            <input type="password" name="password" required>
        </label><br><br>

        <button type="submit">Login</button>
    </form>

    <hr style="margin: 40px 0;">

    <h2>Create an account</h2>

    <?php if ($register_error): ?>
        <p style="color:#ff8080;"><?php echo htmlspecialchars($register_error); ?></p>
    <?php endif; ?>

    <?php if ($register_ok): ?>
        <p style="color:#80ff80;"><?php echo htmlspecialchars($register_ok); ?></p>
    <?php endif; ?>

    <form action="register_process.php" method="post" class="auth-form">
        <label>
            Username:<br>
            <input type="text" name="username" required>
        </label><br><br>

        <label>
            Email:<br>
            <input type="email" name="email" required>
        </label><br><br>

        <label>
            Password:<br>
            <input type="password" name="password" required>
        </label><br><br>

        <button type="submit">Register</button>
    </form>
</main>
</body>
</html>
