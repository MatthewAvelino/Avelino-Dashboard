<?php
if (isset($_POST['signup'])) {
    setcookie("saved_user", $_POST['username'], time()+86400);
    setcookie("saved_pass", $_POST['password'], time()+86400);
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sign Up</title>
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
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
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
            background: #1d9bf0;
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

        .signup-btn {
            background: #1d9bf0;
            color: white;
            border: none;
            cursor: pointer;
        }

        .close-btn {
            background: #ddd;
            border: none;
            cursor: pointer;
        }

        a {
            color: #1d9bf0;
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
    <h1 style="font-size:100px;">Sign Up</h1>
    <button onclick="toggleSidebar()">Create Account</button>
</div>

<!-- Collapsible Sidebar -->
<div class="sidebar" id="sidebar">
    <h2>Create Account</h2>
    <form method="post">
        <input name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button class="signup-btn" name="signup">Sign Up</button>
    </form>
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
