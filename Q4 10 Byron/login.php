<?php
session_start();

if (isset($_POST['login'])) {
    if (
        $_POST['username'] == ($_COOKIE['saved_user'] ?? "") &&
        $_POST['password'] == ($_COOKIE['saved_pass'] ?? "")
    ) {
        $_SESSION['user'] = $_POST['username'];
        header("Location: dashboard.php");
    } else {
        $err = "Invalid login!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            height: 100vh;
            overflow: hidden;
        }

        /* GIF Background */
        .gif-bg {
            position: fixed;
            inset: 0;
            background: url("skyfallblue.gif") center/cover no-repeat;
            z-index: -2;
        }

        /* Dark overlay */
        .overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.6);
            z-index: -1;
        }

        /* Center text */
        .center-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            color: white;
        }

        .center-text h1 {
            font-size: 48px;
            margin-bottom: 20px;
        }

        .center-text button {
            padding: 12px 25px;
            font-size: 16px;
            border: none;
            border-radius: 6px;
            background: #1f4fd8;
            color: white;
            cursor: pointer;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            right: -400px;
            width: 360px;
            height: 100%;
            background: white;
            padding: 40px;
            transition: 0.4s ease;
            box-shadow: -5px 0 15px rgba(0,0,0,0.3);
        }

        .sidebar.active {
            right: 0;
        }

        .sidebar h2 {
            color: #0a1a2f;
            margin-bottom: 20px;
        }

        input, button {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 6px;
            font-size: 15px;
        }

        input {
            border: 1px solid #ccc;
        }

        .login-btn {
            background: #1f4fd8;
            color: white;
            border: none;
            cursor: pointer;
        }

        .close-btn {
            background: #ddd;
            border: none;
            cursor: pointer;
        }

        .error {
            color: #e63946;
            margin-top: 10px;
        }

        a {
            color: #1f4fd8;
            text-decoration: none;
            display: inline-block;
            margin-top: 10px;
        }

        @media (max-width: 500px) {
            .sidebar {
                width: 100%;
            }
        }
    </style>
</head>
<body>

<div class="gif-bg"></div>
<div class="overlay"></div>

<!-- Center Text -->
<div class="center-text">
    <h1 style="font-size:80px;">Please Log In</h1>
    <button onclick="toggleSidebar()">Log In</button>
</div>

<!-- Collapsible Sidebar -->
<div class="sidebar" id="sidebar">
    <h2>Login</h2>
    <form method="post">
        <input name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button class="login-btn" name="login">Login</button>
    </form>

    <?php if (!empty($err)) { ?>
        <div class="error"><?= $err ?></div>
    <?php } ?>

    <button class="close-btn" onclick="toggleSidebar()">Close</button>
    <a href="index.html">← Back</a>
</div>

<script>
    function toggleSidebar() {
        document.getElementById("sidebar").classList.toggle("active");
    }
</script>

</body>
</html>

