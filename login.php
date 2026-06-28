<?php
session_start();
include 'db.php';
$msg = "";

if (isset($_GET['success'])) { $msg = "<div class='alert alert-success'>Account created! Please log in.</div>"; }

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM students WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['student_id'] = $row['id'];
            $_SESSION['fullname'] = $row['fullname'];
            header("Location: dashboard.php");
            exit();
        }
    }
    $msg = "<div class='alert alert-danger'>Invalid Username or Password.</div>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5 pt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-header bg-dark text-white text-center"><h4>Portal Login</h4></div>
                <div class="card-body p-4">
                    <?php echo $msg; ?>
                    <form action="" method="POST">
                        <div class="mb-3"><label>Username</label><input type="text" name="username" class="form-control" required></div>
                        <div class="mb-3"><label>Password</label><input type="password" name="password" class="form-control" required></div>
                        <button type="submit" name="login" class="btn btn-dark w-100">Login</button>
                    </form>
                    <p class="text-center mt-3">New Student? <a href="register.php">Register here</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>