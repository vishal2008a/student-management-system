<?php
include("dbconn/dbcconnection.php");
include_once('sidebar.php');
include_once('auth.php');


$marked_by = "admin";

// ALL COURSES (same as DB values)
$courses = [
    "Diploma engineering",
    "B. tech eng.",
    "M. tech eng.",
    "BCA",
    "MCA",
    "BBA",
    "MBA"
];


// 🔴 HANDLE FORM SUBMISSION (FOR ALL COURSES)
if (isset($_POST['save_attendance'])) {

    $date = $_POST['attendance_date'];
    $course = $_POST['course']; // which course submitted

    $students = mysqli_query(
        $conn,
        "SELECT id, first_name, last_name 
         FROM details 
         WHERE course = '$course'"
    );

    while ($row = mysqli_fetch_assoc($students)) {

       $student_id   = $row['id'];
$student_name = $row['first_name'] . " " . $row['last_name'];
$department   = $course;

$status = isset($_POST['present'][$student_id]) ? 'present' : 'absent';
        // prevent duplicate
        $check = mysqli_query(
            $conn,
            "SELECT id FROM attendance 
             WHERE student_id='$student_id' 
             AND attendance_date='$date'"
        );
mysqli_query(
    $conn,
    "INSERT INTO attendance 
    (student_id, student_name, attendance_date, department, status, marked_by)
    VALUES 
    ('$student_id','$student_name','$date','$department','$status','$marked_by')"
);
        }
    }

  

?>

<!DOCTYPE html>
<html>
<head>
   
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include_once('sidebar.php');?>
   
<div class="main-content p-4" id="main-content">
    <?php include_once('header.php');?>
    <h2>Attendance System</h2>

    <?php $i = 1; ?>

    <?php foreach ($courses as $course) { ?>

        <?php
        $students = mysqli_query(
            $conn,
            "SELECT id, first_name, last_name 
             FROM details 
             WHERE course = '$course'"
        );
        ?>
<div class="d-flex flex-column gap-3">
        <!-- BUTTON -->
        <button class="btn btn-primary mb-3" style="width: 25%;"
                data-bs-toggle="collapse"
                data-bs-target="#course<?= $i ?>">
            <?= $course ?> Attendance
        </button>

        <!-- COLLAPSE -->
        <div class="collapse" id="course<?= $i ?>">
            <div class="card p-3 mb-3">

                <form method="post">

                    <!-- hidden course -->
                    <input type="hidden" name="course" value="<?= $course ?>">

                    <label>Date</label>
                    <input type="date" name="attendance_date"
                           class="form-control mb-3" required>

                    <table class="table table-bordered">
                        <tr>
                            <th>Student Name</th>
                            <th class="text-center">Present</th>
                        </tr>

                        <?php while ($row = mysqli_fetch_assoc($students)) { ?>
                        <tr>
                            <td><?= $row['first_name'] . " " . $row['last_name'] ?></td>
                            <td class="text-center">
                                <input type="checkbox"
                                       name="present[<?= $row['id'] ?>]">
                            </td>
                        </tr>
                        <?php } ?>

                    </table>

                    <button type="submit"
                            name="save_attendance"
                            class="btn btn-primary">
                        Save Attendance
                    </button>

                </form>
                        </div>
            </div>
        </div>

    <?php $i++; } ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/layout.js"></script>

<?php include_once('footer.php'); ?>

</body>
</html>