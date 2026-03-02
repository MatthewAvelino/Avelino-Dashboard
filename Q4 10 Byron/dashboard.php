<?php  
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

/* Safe session values */
$username = $_SESSION['username'] ?? "set name";
$profile_image = $_SESSION['profile_image'] ?? "";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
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

        .top-profile {
            position: fixed;
            top: 15px;
            right: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            z-index: 25;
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
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            transition: 0.3s;
        }

        .menu-btn:hover {
            transform: scale(1.1);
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
            z-index: 10;
            box-shadow: 4px 0 15px rgba(0,0,0,0.25);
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
            transition: 0.3s ease;
        }

        .sidebar a:hover {
            background: #1d9bf0;
            color: white;
            transform: translateX(8px);
            box-shadow: 0 6px 15px rgba(29,155,240,0.6);
        }

        .container {
            padding: 30px;
            text-align: center;
            margin-left: 0;
            transition: 0.35s ease;
        }

        .container.shift {
            margin-left: 240px;
        }

        .card {
            background: rgba(16, 42, 77, 0.9);
            padding: 25px;
            width: 70%;
            margin: 30px auto;
            border-radius: 8px;
            text-align: left;
        }

        .card h3 {
            margin-top: 0;
        }

        .logout {
            margin-top: auto;
            background: #ff4d4d;
            color: white !important;
            text-align: center;
        }

        .logout:hover {
            background: #d93636;
            transform: translateX(8px);
            box-shadow: 0 6px 15px rgba(255, 77, 77, 0.6);
        }
    </style>
</head>

<body>

<div class="gif-bg"></div>
<div class="overlay"></div>

<div class="top-profile">
    <div class="profile-circle">
        <?php if (!empty($profile_image)): ?>
            <img src="<?php echo $profile_image; ?>">
        <?php endif; ?>
    </div>
    <span><?php echo htmlspecialchars($username); ?></span>
</div>

<div class="menu-btn" onclick="toggleSidebar()">☰</div>

<div class="sidebar" id="sidebar">
    <a href="dashboard.php">Home</a>
    <a href="contacts.php">Contacts</a>
    <a href="profile.php">Profile</a>
    <a href="gallery.php">Gallery</a>
    <a href="logout.php" class="logout">Logout</a>
</div>

<div class="container" id="content">
    <h2>Dashboard</h2>

    <!-- MAIN TEXT SECTION -->
<div class="card">
    <h3>Main Content</h3>

    <!-- Profile Image Placeholder -->
    <div style="text-align:center; margin-bottom:20px;">
        <?php if (!empty($profile_image)): ?>
            <img src="<?php echo $profile_image; ?>" 
                 style="width:120px; height:120px; border-radius:50%; object-fit:cover; border:3px solid #1d9bf0;">
        <?php else: ?>
            <div style="
                width:120px;
                height:120px;
                border-radius:50%;
                background:#1d9bf0;
                display:flex;
                align-items:center;
                justify-content:center;
                font-size:14px;
                font-weight:bold;
                margin:0 auto;
                border:3px solid white;">
                Profile Image
            </div>
        <?php endif; ?>
    </div>

    <p>
        <!-- PLACEHOLDER: Replace this text with your own dashboard introduction or important information -->
        Welcome to my dashboard, my name is Matthew Avelino & I am a grade 10-Byron student in STVEP, I live in Alta Tierra Jaro Iloilo City
        & I am a programming student and this is my code, feel free to explore.
    </p>
</div>

    <!-- ABOUT SECTION -->
    <div class="card">
        <h3>About</h3>
        <p>
            Welcome to my Dashboard, this code this is a coded project, you could select, edit, & add images in 'Gallery',
            change your profile in the profile section, & add your contacts in the 'Contacts'.
            This dashboard system is a secure, session-based user platform designed
            to provide personalized access to different sections of the website.
        </p>

        <p>
            It includes features such as:
        </p>

        <ul style="line-height: 1.8;">
            <li><strong>User Authentication:</strong> Secure login and session protection.</li>
            <li><strong>Profile Management:</strong> Custom profile image and username display.</li>
            <li><strong>Contacts Section:</strong> Temporary notes and image uploads.</li>
            <li><strong>Gallery:</strong> Customizable image upload and display system.</li>
        </ul>

        <p>
            The system is structured for expandability, allowing additional features
            and improvements to be added easily.
        </p>
    </div>

    <!-- CREDITS SECTION -->
    <div class="card">
        <h3>Credits</h3>
        <p>
            <!-- PLACEHOLDER CREDITS -->
            Developed, Deisgned, & Made by: [Matthew Edward Avelino] <br><br>
        </p>
    </div>

</div>

<script>
function toggleSidebar() {
    document.getElementById("sidebar").classList.toggle("open");
    document.getElementById("content").classList.toggle("shift");
}
</script>

</body>
</html>