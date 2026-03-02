<?php  
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

/* Default values */
if (!isset($_SESSION['username'])) {
    $_SESSION['username'] = "set name";
}
if (!isset($_SESSION['profile_image'])) {
    $_SESSION['profile_image'] = "";
}

/* Handle form submission */
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Update username
    if (!empty($_POST['username'])) {
        $_SESSION['username'] = htmlspecialchars($_POST['username']);
    }

    // Handle image upload
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] == 0) {

        $targetDir = "uploads/";
        $fileName = time() . "_" . basename($_FILES["profile_image"]["name"]);
        $targetFile = $targetDir . $fileName;
        $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

        // Allow only certain formats
        $allowed = ["jpg", "jpeg", "png", "gif"];

        if (in_array($imageFileType, $allowed)) {
            move_uploaded_file($_FILES["profile_image"]["tmp_name"], $targetFile);
            $_SESSION['profile_image'] = $targetFile;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Profile</title>
    <style>
        .gif-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url("skyfallblue.gif") center center / cover no-repeat;
            z-index: -2;
        }

        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(10, 26, 47, 0.75);
            z-index: -1;
        }

        body {
            margin: 0;
            font-family: Arial;
            color: white;
        }

        /* TOP RIGHT PROFILE */
        .top-profile {
            position: fixed;
            top: 15px;
            right: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            z-index: 20;
        }

        .profile-circle {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: black;
            overflow: hidden;
        }

        .profile-circle img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .menu-btn {
            position: fixed;
            top: 15px;
            left: 15px;
            font-size: 28px;
            cursor: pointer;
            z-index: 20;
            background: rgba(240, 245, 255, 0.95);
            color: #0a1a2f;
            padding: 8px 14px;
            border-radius: 6px;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: -240px;
            width: 240px;
            height: 100%;
            background: linear-gradient(180deg, #f4f8ff, #dde9ff);
            padding-top: 70px;
            transition: 0.35s ease;
        }

        .sidebar.open {
            left: 0;
        }

        .sidebar a {
            display: block;
            font-size: 20px;
            font-weight: bold;
            color: #0a1a2f;
            text-decoration: none;
            padding: 14px 24px;
            margin: 6px 12px;
            border-radius: 10px;
        }

        .sidebar a:hover {
            background: #1d9bf0;
            color: white;
        }

        .container {
            padding: 30px;
            text-align: center;
        }

        .card {
            background: rgba(16, 42, 77, 0.9);
            padding: 25px;
            width: 70%;
            margin: 30px auto;
            border-radius: 8px;
        }

        input {
            padding: 10px;
            margin: 10px;
            border-radius: 6px;
            border: none;
        }

        button {
            padding: 10px 15px;
            border: none;
            border-radius: 6px;
            background: #1d9bf0;
            color: white;
            cursor: pointer;
        }

        .logout {
            background: #ff4d4d;
            color: white !important;
            text-align: center;
        }
    </style>
</head>

<body>

<div class="gif-bg"></div>
<div class="overlay"></div>

<!-- TOP RIGHT PROFILE DISPLAY -->
<div class="top-profile">
    <div class="profile-circle">
        <?php if (!empty($_SESSION['profile_image'])): ?>
            <img src="<?php echo $_SESSION['profile_image']; ?>">
        <?php endif; ?>
    </div>
    <span><?php echo $_SESSION['username']; ?></span>
</div>

<div class="menu-btn" onclick="toggleSidebar()">☰</div>

<div class="sidebar" id="sidebar">
    <a href="dashboard.php">Home</a>
    <a href="contacts.php">Contacts</a>
    <a href="profile.php">Profile</a>
    <a href="gallery.php">Gallery</a>
    <a href="logout.php" class="logout">Logout</a>
</div>

<div class="container">
    <h2>Profile Settings</h2>
    <div class="card">
        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="username" placeholder="Enter your name"><br>
            <input type="file" name="profile_image" accept="image/*"><br>
            <button type="submit">Save Changes</button>
        </form>
    </div>
</div>

<script>
    function toggleSidebar() {
        document.getElementById("sidebar").classList.toggle("open");
    }
</script>

</body>
</html>
