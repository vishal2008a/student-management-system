<?php
include_once('sidebar.php');
include_once('auth.php');
include("dbconn/dbcconnection.php"); // defines $conn
$inserted = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $course = $_POST['course'];

    $sql = "INSERT INTO `details`(`first_name`, `last_name`, `email`, `phone`, `course`)
             VALUES ('$first_name','$last_name','$email','$phone','$course')";

    $run = mysqli_query($conn, $sql); // use $conn

    if ($run) {
        $inserted = true;
    } else {
        $error_msg = "Error inserting: " . mysqli_error($conn); // use $conn
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New Admission</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/layout.js"></script>
</head>
<body>

<div class="main-content" id="main-content">
    <?php include_once('header.php'); ?>
    <h2 class="fw-bold mb-4">New Admission</h2>
    <div class="card shadow p-4">

        <?php if ($inserted): ?>
            <div class="alert alert-success">
                Student inserted successfully!
            </div>
        <?php else: ?>
            <?php if (!empty($error_msg)): ?>
                <div class="alert alert-danger"><?= $error_msg ?></div>
            <?php endif; ?>

            <form action="" method="post">
                <div class="mb-3">
                    <label class="form-label">First Name</label>
                    <input type="text" class="form-control" name="first_name" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Last Name</label>
                    <input type="text" class="form-control" name="last_name" required>
                </div>
                 <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" required>
                </div>
                 <div class="mb-3">
                    <label class="form-label">Phone</label>
                    <input type="text" class="form-control" name="phone" required>
                </div>
                 <div class="mb-3">
                    <label class="form-label">Course</label>
                    <select class="form-control" name="course">
                        <option selected>Select Course</option>
                        <option value="Diploma engineering">Diploma engineering</option>
                        <option value="B. tech eng.">B. tech eng.</option>
                        <option value="M. tech eng.">M. tech eng.</option>
                        <option value="BCA">BCA</option>
                        <option value="MCA">MCA</option>
                        <option value="BBA">BBA</option>
                        <option value="MBA">MBA</option>
                        
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Add Student</button>
            </form>
        <?php endif; ?>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
