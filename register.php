<?php
include 'db.php';
$msg = "";

if (isset($_POST['register'])) {
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $reg_no = mysqli_real_escape_string($conn, $_POST['reg_no']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $programme = mysqli_real_escape_string($conn, $_POST['programme']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    // Profile Image Logic Path
    $photo_path = 'uploads/default.png'; 
    if (!is_dir('uploads')) { mkdir('uploads', 0777, true); }

    if (!empty($_FILES['photo']['name'])) {
        $target_dir = "uploads/";
        $file_extension = pathinfo($_FILES["photo"]["name"], PATHINFO_EXTENSION);
        // Rename file using timestamp to guarantee unique image identities in database
        $photo_name = "student_" . time() . "." . $file_extension;
        $target_file = $target_dir . $photo_name;

        // Verify it's actually an image file type
        $check = getimagesize($_FILES["photo"]["tmp_name"]);
        if ($check !== false) {
            if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
                $photo_path = $target_file;
            }
        }
    }

    // Database safe transaction execute execution
    $stmt = $conn->prepare("INSERT INTO students (fullname, reg_no, gender, programme, username, password, photo_path) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $fullname, $reg_no, $gender, $programme, $username, $password, $photo_path);
    
    if ($stmt->execute()) {
        header("Location: login.php?success=1");
        exit();
    } else {
        $msg = "<div class='alert alert-danger shadow-sm'>System registration error. The Username or Registration Number is already taken.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Academic Portal — Create Account</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">
            <div class="card card-professional">
                <div class="card-header-premium text-center">
                    <h3 class="mb-1 fw-bold">Student Registration Portal</h3>
                    <p class="mb-0 text-white-50 small">Configure your academic account and dashboard settings</p>
                </div>
                <div class="card-body p-4 p-md-5">
                    <?php echo $msg; ?>
                    
                    <form action="" method="POST" enctype="multipart/form-data" autocomplete="off">
                        
                        <div class="text-center">
                            <label class="form-label d-block text-muted small fw-bold text-uppercase mb-2">Upload Profile Identification Photo</label>
                            <div class="profile-upload-wrapper">
                                <img src="uploads/default.png" id="avatar-preview" class="profile-preview-circle" alt="Preview Placeholder">
                                <label for="photo-input" class="file-overlay-btn" title="Upload Image File">📷</label>
                                <input type="file" id="photo-input" name="photo" class="d-none" accept="image/*">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-secondary small fw-bold">Full Identity Name</label>
                                <input type="text" name="fullname" class="form-control" placeholder="ruhi ibrahim" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-secondary small fw-bold">Registration Number</label>
                                <input type="text" name="reg_no" class="form-control" placeholder="e.g. NIT/BIT/2025/0001" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-secondary small fw-bold">Gender Select</label>
                                <select name="gender" class="form-select" required>
                                    <option value="" disabled selected>Select gender option</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-secondary small fw-bold">Academic Programme / Course Track</label>
                                <input type="text" name="programme" class="form-control" placeholder="Computer Science" required>
                            </div>
                        </div>

                        <hr class="text-muted my-4">

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-secondary small fw-bold">Portal Sign-in Username</label>
                                <input type="text" name="username" class="form-control" placeholder="username123" required autocomplete="off">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-secondary small fw-bold">Secure Account Password</label>
                                <input type="password" name="password" class="form-control" placeholder="••••••••" required autocomplete="new-password">
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" name="register" class="btn btn-premium w-100 shadow-sm">Complete Account Enrolment</button>
                        </div>
                    </form>
                    
                    <div class="text-center mt-4 pt-2 border-top">
                        <span class="text-muted small">Already verified or registered?</span> 
                        <a href="login.php" class="text-decoration-none small fw-bold text-primary ms-1">Access Identity Dashboard Log In</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Watch file uploader file trigger changes dynamically
    $('#photo-input').change(function(e) {
        let file = e.target.files[0];
        if (file) {
            let reader = new FileReader();
            reader.onload = function(event) {
                // Instantly inject stream string directly inside image display canvas layout
                $('#avatar-preview').attr('src', event.target.result);
            }
            reader.readAsDataURL(file);
        }
    });
});
</script>
</body>
</html>