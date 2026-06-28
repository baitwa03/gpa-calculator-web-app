<?php
session_start();
include 'db.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

// Fetch logged-in student's complete meta-profile
$student_query = $conn->query("SELECT * FROM students WHERE id = '$student_id'");
$student = $student_query->fetch_assoc();

// Handle Form Submission: Module Processing
if (isset($_POST['save_modules'])) {
    // Drop old entries to cleanly update with new dashboard states
    $conn->query("DELETE FROM modules WHERE student_id = '$student_id'");

    if (!empty($_POST['module_name'])) {
        $names = $_POST['module_name'];
        $codes = $_POST['module_code'];
        $marks = $_POST['marks'];
        $credits = $_POST['credits'];

        $stmt = $conn->prepare("INSERT INTO modules (student_id, module_name, module_code, marks, credits) VALUES (?, ?, ?, ?, ?)");
        
        for ($i = 0; $i < count($names); $i++) {
            if (!empty($names[$i])) {
                $stmt->bind_param("isssi", $student_id, $names[$i], $codes[$i], $marks[$i], $credits[$i]);
                $stmt->execute();
            }
        }
    }
    header("Location: dashboard.php?saved=1");
    exit();
}

// Fetch current saved database modules
$modules_query = $conn->query("SELECT * FROM modules WHERE student_id = '$student_id'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard & GPA Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        .profile-img { width: 120px; height: 120px; object-fit: cover; border-radius: 50%; border: 3px solid #0d6efd; }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container-fluid">
        <span class="navbar-brand mb-0 h1">GPA Management Portal</span>
        <a href="logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
    </div>
</nav>

<div class="container">
    <?php if(isset($_GET['saved'])) { echo "<div class='alert alert-success alert-dismissible fade show'>Data saved successfully to database!</div>"; } ?>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-2 text-center mb-3 mb-md-0">
                    <img src="<?php echo $student['photo_path']; ?>" class="profile-img" alt="Profile Photo">
                </div>
                <div class="col-md-5">
                    <h3><?php echo htmlspecialchars($student['fullname']); ?></h3>
                    <p class="text-muted mb-1"><strong>Registration No:</strong> <?php echo htmlspecialchars($student['reg_no']); ?></p>
                    <p class="text-muted mb-0"><strong>Programme:</strong> <?php echo htmlspecialchars($student['programme']); ?></p>
                </div>
                <div class="col-md-5 text-md-end">
                    <p class="text-muted mb-1"><strong>Gender:</strong> <?php echo htmlspecialchars($student['gender']); ?></p>
                    <div class="p-3 bg-primary text-white d-inline-block rounded shadow-sm text-center mt-2">
                        <span class="d-block small text-uppercase">Current Dashboard GPA</span>
                        <h2 class="mb-0 font-monospace" id="gpa-display">0.00</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Semester Modules Sheet</h5>
            <button type="button" id="add-row-btn" class="btn btn-light btn-sm">➕ Add Module Row</button>
        </div>
        <div class="card-body">
            <form id="gpa-form" action="" method="POST">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle" id="modules-table">
                        <thead class="table-dark">
                            <tr>
                                <th style="width: 5%;">#</th>
                                <th style="width: 35%;">Module Name</th>
                                <th style="width: 20%;">Module Code</th>
                                <th style="width: 15%;">Marks (0-100)</th>
                                <th style="width: 15%;">Credits</th>
                                <th style="width: 10%;" class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $count = 1;
                            if ($modules_query->num_rows > 0) {
                                while($row = $modules_query->fetch_assoc()) { ?>
                                    <tr>
                                        <td class="row-number"><?php echo $count++; ?></td>
                                        <td><input type="text" name="module_name[]" class="form-control" value="<?php echo htmlspecialchars($row['module_name']); ?>" required></td>
                                        <td><input type="text" name="module_code[]" class="form-control" value="<?php echo htmlspecialchars($row['module_code']); ?>" required></td>
                                        <td><input type="number" name="marks[]" class="form-control mark-input" min="0" max="100" value="<?php echo $row['marks']; ?>" required></td>
                                        <td><input type="number" name="credits[]" class="form-control credit-input" min="1" value="<?php echo $row['credits']; ?>" required></td>
                                        <td class="text-center"><button type="button" class="btn btn-danger btn-sm remove-row-btn">Delete</button></td>
                                    </tr>
                                <?php } 
                            } else { ?>
                                <tr>
                                    <td class="row-number">1</td>
                                    <td><input type="text" name="module_name[]" class="form-control" placeholder="e.g. Web Development" required></td>
                                    <td><input type="text" name="module_code[]" class="form-control" placeholder="e.g. ITU 07207" required></td>
                                    <td><input type="number" name="marks[]" class="form-control mark-input" min="0" max="100" placeholder="70" required></td>
                                    <td><input type="number" name="credits[]" class="form-control credit-input" min="1" placeholder="12" required></td>
                                    <td class="text-center"><button type="button" class="btn btn-danger btn-sm remove-row-btn">Delete</button></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="p-3 bg-light border rounded">
                            <strong>Grading Guide Used:</strong> A (70-100) = 5 | B+ (60-69) = 4 | B (50-59) = 3 | C (40-49) = 2 | D (35-39) = 1 | F (0-34) = 0
                        </div>
                    </div>
                    <div class="col-md-6 text-md-end d-flex align-items-center justify-content-md-end mt-3 mt-md-0">
                        <button type="submit" name="save_modules" class="btn btn-success btn-lg px-5 shadow">Save Profile Data & GPA</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {

    // Grading weights transformation system logic
    function getGradePoint(marks) {
        if (marks >= 70 && marks <= 100) return 5; // A
        if (marks >= 60 && marks <= 69)  return 4; // B+
        if (marks >= 50 && marks <= 59)  return 3; // B
        if (marks >= 40 && marks <= 49)  return 2; // C
        if (marks >= 35 && marks <= 39)  return 1; // D
        return 0;                                  // F
    }

    // Mathematical GPA Calculation Processing Engine
    function calculateGPA() {
        let totalCredits = 0;
        let weightedPointsSum = 0;

        $('#modules-table tbody tr').each(function() {
            let mark = parseFloat($(this).find('.mark-input').val());
            let credit = parseFloat($(this).find('.credit-input').val());

            if (!isNaN(mark) && !isNaN(credit)) {
                let gradePoint = getGradePoint(mark);
                weightedPointsSum += (gradePoint * credit);
                totalCredits += credit;
            }
        });

        let gpa = (totalCredits > 0) ? (weightedPointsSum / totalCredits) : 0.00;
        $('#gpa-display').text(gpa.toFixed(2));
    }

    // Recalculate values continuously on changes to inputs
    $(document).on('input', '.mark-input, .credit-input', function() {
        calculateGPA();
    });

    // Dynamic Row Insertion Structure
    $('#add-row-btn').click(function() {
        let rowCount = $('#modules-table tbody tr').length + 1;
        let newRow = `<tr>
            <td class="row-number">${rowCount}</td>
            <td><input type="text" name="module_name[]" class="form-control" required></td>
            <td><input type="text" name="module_code[]" class="form-control" required></td>
            <td><input type="number" name="marks[]" class="form-control mark-input" min="0" max="100" required></td>
            <td><input type="number" name="credits[]" class="form-control credit-input" min="1" required></td>
            <td class="text-center"><button type="button" class="btn btn-danger btn-sm remove-row-btn">Delete</button></td>
        </tr>`;
        $('#modules-table tbody').append(newRow);
    });

    // CRUD: Delete Table Row Interface Action
    $(document).on('click', '.remove-row-btn', function() {
        if ($('#modules-table tbody tr').length > 1) {
            $(this).closest('tr').remove();
            reorderRowNumbers();
            calculateGPA();
        } else {
            alert("At least one entry row must remain present.");
        }
    });

    // Renumber helper for clean dynamic adjustments
    function reorderRowNumbers() {
        $('#modules-table tbody tr').each(function(index) {
            $(this).find('.row-number').text(index + 1);
        });
    }

    // Compute the calculation automatically on data load
    calculateGPA();
});
</script>
</body>
</html>