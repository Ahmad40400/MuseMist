<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $profile_pic = '';

    // Optional profile picture
    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === UPLOAD_ERR_OK) {
        $targetDir = "images/";
        $filename = basename($_FILES['profile_pic']['name']);
        $profile_pic = $targetDir . time() . '_' . $filename;
        move_uploaded_file($_FILES['profile_pic']['tmp_name'], $profile_pic);
    }
    try {
    $stmt = $conn->prepare("INSERT INTO users (username, email, password, profile_pic) VALUES (?, ?, ?, ?)");
    $stmt->execute([$username, $email, $password, $profile_pic]);

    header("Location: login.php");
    exit();
} catch (PDOException $e) {
    echo "Registration failed: " . $e->getMessage();
}


    $stmt = $conn->prepare("INSERT INTO users (username, email, password, profile_pic) VALUES (?, ?, ?, ?)");
    $stmt->execute([$username, $email, $password, $profile_pic]);

    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Sign Up - MuseMist</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body, html {
            height: 100%;
        }
        .form-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .form-box {
            width: 100%;
            max-width: 450px;
            padding: 30px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body class="bg-light">

<div class="form-container">
    <form method="POST" enctype="multipart/form-data" class="form-box" onsubmit="return validatePasswords();">
        <h3 class="text-center mb-4">Sign Up to MuseMist</h3>

        <input type="text" name="username" class="form-control mb-3" placeholder="Username" required>
        <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
        <input type="password" name="password" id="password" class="form-control mb-3" placeholder="Password" required>
        <input type="password" id="confirm_password" class="form-control mb-3" placeholder="Confirm Password" required>

        <label class="form-label">Upload Profile Picture (optional):</label>
        <input type="file" name="profile_pic" class="form-control mb-4">

        <button type="submit" class="btn btn-success w-100">Sign Up</button>
        <p class="text-center mt-3">Already have an account? <a href="login.php">Login</a></p>
    </form>
</div>

<script>
function validatePasswords() {
    const pass = document.getElementById("password").value;
    const confirm = document.getElementById("confirm_password").value;
    if (pass !== confirm) {
        alert("Passwords do not match!");
        return false;
    }
    return true;
}
</script>

</body>
</html>
