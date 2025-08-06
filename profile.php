<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);

    // Handle profile picture
    if (!empty($_FILES['profile_pic']['name'])) {
        $picName = time() . '_' . $_FILES['profile_pic']['name'];
        move_uploaded_file($_FILES['profile_pic']['tmp_name'], "images/$picName");
        $profilePic = "images/$picName";
    } else {
        $profilePic = $user['profile_pic'];
    }

    // Update database
    $stmt = $conn->prepare("UPDATE users SET username=?, email=?, profile_pic=? WHERE id=?");
    $stmt->execute([$username, $email, $profilePic, $user['id']]);

    // Update session
    $_SESSION['user']['username'] = $username;
    $_SESSION['user']['email'] = $email;
    $_SESSION['user']['profile_pic'] = $profilePic;

    $message = "Profile updated successfully.";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profile - MuseMist</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-5">
    <h2>Your Profile</h2>

    <?php if ($message): ?>
        <div class="alert alert-success"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Username:</label>
            <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Email:</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Profile Picture:</label><br>
            <img src="<?= $user['profile_pic'] ?? 'images/default.jpg' ?>" width="100" class="mb-2"><br>
            <input type="file" name="profile_pic" class="form-control">
        </div>
        <button class="btn btn-primary">Update Profile</button>
        <a href="main.php" class="btn btn-secondary">Back</a>
    </form>
</div>
</body>
</html>
