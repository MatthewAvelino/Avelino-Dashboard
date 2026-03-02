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
    <title>Gallery</title>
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

        /* ✅ TOP RIGHT PROFILE */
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

<!-- ✅ PROFILE DISPLAY -->
<div class="top-profile">
    <div class="profile-circle">
        <?php if (!empty($profile_image)): ?>
            <img src="<?php echo $profile_image; ?>">
        <?php endif; ?>
    </div>
    <span><?php echo $username; ?></span>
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
    <h2>Gallery</h2>

    <!-- Upload Section -->
    <div class="card">
        <h3>Upload Photo</h3>
        <form action="upload.php" method="POST" enctype="multipart/form-data">
            <input type="file" name="gallery_image" required><br><br>
            <input type="text" name="image_title" placeholder="Image Title"><br><br>
            <textarea name="image_desc" placeholder="Image Description"></textarea><br><br>
            <button type="submit">Upload</button>
        </form>
    </div>

    <!-- Customization Section -->
    <div class="card">
        <h3>Customize Gallery</h3>

        <label>Layout Style:</label>
        <select id="layoutSelect" onchange="changeLayout()">
            <option value="grid">Grid</option>
            <option value="masonry">Masonry</option>
            <option value="list">List</option>
        </select>

        <br><br>

        <label>Image Size:</label>
        <input type="range" id="sizeRange" min="150" max="400" value="250" oninput="changeSize()">
    </div>

    <script>
function changeLayout() {
    let gallery = document.getElementById("gallery");
    let layout = document.getElementById("layoutSelect").value;

    gallery.classList.remove("grid-layout", "masonry-layout", "list-layout");

    if(layout === "grid") gallery.classList.add("grid-layout");
    if(layout === "masonry") gallery.classList.add("masonry-layout");
    if(layout === "list") gallery.classList.add("list-layout");
}

function changeSize() {
    let size = document.getElementById("sizeRange").value;
    let images = document.querySelectorAll(".gallery-item img");

    images.forEach(img => {
        img.style.height = size + "px";
        img.style.objectFit = "cover";
    });
}
</script>

    <!-- Gallery Display -->
    <div id="gallery" class="gallery grid-layout">
        <?php
        $images = glob("uploads/*");
        foreach ($images as $img):
        ?>
            <div class="gallery-item">
                <img src="<?php echo $img; ?>">
                <div class="caption">
                    <strong>Title</strong>
                    <p>Description goes here.</p>
                </div>
            </div>
        <?php endforeach; ?>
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