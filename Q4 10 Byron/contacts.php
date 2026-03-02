<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

/* Safe session values */
$username = $_SESSION['username'] ?? "set name";
$profile_image = $_SESSION['profile_image'] ?? "";

/* ============================= */
/* TEMPORARY CONTACT NOTES LOGIC */
/* ============================= */

if (!isset($_SESSION['contact_notes'])) {
    $_SESSION['contact_notes'] = [];
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Delete note
    if (isset($_POST['delete'])) {
        $index = $_POST['delete'];
        unset($_SESSION['contact_notes'][$index]);
        $_SESSION['contact_notes'] = array_values($_SESSION['contact_notes']);
    } 
    // Add new note
    else {

        $text = $_POST['note_text'] ?? "";
        $imagePath = "";

        if (!empty($_FILES['note_image']['name'])) {

            $uploadDir = "temp_uploads/";
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $fileName = time() . "_" . basename($_FILES["note_image"]["name"]);
            $imagePath = $uploadDir . $fileName;

            move_uploaded_file($_FILES["note_image"]["tmp_name"], $imagePath);
        }

        $_SESSION['contact_notes'][] = [
            "text" => $text,
            "image" => $imagePath
        ];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Contacts</title>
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

        .card textarea {
            width: 100%;
            height: 100px;
            padding: 10px;
            border-radius: 5px;
            border: none;
        }

        .card button {
            padding: 8px 15px;
            border-radius: 5px;
            border: none;
            cursor: pointer;
        }

        .delete-btn {
            background: #ff4d4d;
            color: white;
        }

        .delete-btn:hover {
            background: #d93636;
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
    <h2>Contacts</h2>

    <!-- Add Note -->
    <div class="card">
        <h3>Add Contact Info / Note</h3>

        <form method="POST" enctype="multipart/form-data">
            <textarea name="note_text" placeholder="Write email, phone number, social links, or notes..."></textarea>
            <br><br>
            <label>Optional Image:</label><br><br>
            <input type="file" name="note_image">
            <br><br>
            <button type="submit">Save</button>
        </form>
    </div>

    <!-- Display Notes -->
    <?php foreach ($_SESSION['contact_notes'] as $index => $note): ?>
        <div class="card">
            <p><?php echo nl2br(htmlspecialchars($note['text'])); ?></p>

            <?php if (!empty($note['image'])): ?>
                <img src="<?php echo $note['image']; ?>" 
                     style="max-width:100%; border-radius:8px; margin-top:10px;">
            <?php endif; ?>

            <form method="POST" style="margin-top:15px;">
                <button name="delete" value="<?php echo $index; ?>" class="delete-btn">
                    Delete
                </button>
            </form>
        </div>
    <?php endforeach; ?>

</div>

<script>
function toggleSidebar() {
    document.getElementById("sidebar").classList.toggle("open");
    document.getElementById("content").classList.toggle("shift");
}
</script>

</body>
</html>