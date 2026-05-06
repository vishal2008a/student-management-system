<?php
include_once('auth.php');
include_once('dbconn/dbcconnection.php');

// 🔹 TOTAL STUDENTS
$totalStudents = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM details")
)['total'];

// 🔹 TOTAL COURSES
$totalCourses = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(DISTINCT course) AS total FROM details")
)['total'];

// 🔹 TODAY DATE
$today = date('Y-m-d');

// 🔹 PRESENT TODAY
$presentToday = mysqli_fetch_assoc(
    mysqli_query($conn,
        "SELECT COUNT(*) AS total 
         FROM attendance 
         WHERE attendance_date='$today' AND status='present'"
    )
)['total'];

// 🔹 ABSENT TODAY
$absentToday = mysqli_fetch_assoc(
    mysqli_query($conn,
        "SELECT COUNT(*) AS total 
         FROM attendance 
         WHERE attendance_date='$today' AND status='absent'"
    )
)['total'];

// 🔹 ATTENDANCE PERCENTAGE
$totalToday = $presentToday + $absentToday;
$attendancePercent = ($totalToday > 0) ? round(($presentToday / $totalToday) * 100) : 0;

// 🔹 COURSE-WISE DATA (for chart)
$courseData = mysqli_query($conn,
    "SELECT course, COUNT(*) as total 
     FROM details 
     GROUP BY course"
);

$courseNames = [];
$courseCounts = [];

while ($row = mysqli_fetch_assoc($courseData)) {
    $courseNames[] = $row['course'];
    $courseCounts[] = $row['total'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Management Dashboard</title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include_once('sidebar.php'); ?>

<div class="main-content" id="main-content">

    <?php include_once('header.php'); ?>

    <div class="container-fluid">
        <h2 class="fw-bold mb-4">Dashboard</h2>

        <!-- CARDS -->
        <div class="row g-4">

            <div class="col-md-3">
                <div class="card shadow p-3 text-center">
                    <h5>Total Students</h5>
                    <h3 class="text-primary"><?= $totalStudents ?></h3>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow p-3 text-center">
                    <h5>Total Courses</h5>
                    <h3 class="text-success"><?= $totalCourses ?></h3>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow p-3 text-center">
                    <h5>Attendance Today</h5>
                    <h3 class="text-warning"><?= $attendancePercent ?>%</h3>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow p-3 text-center">
                    <h5>Present Today</h5>
                    <h3 class="text-info"><?= $presentToday ?></h3>
                </div>
            </div>

        </div>

        <!-- CHART -->
        <div class="card shadow p-4 mt-5">
            <h4>Students per Course</h4>
            <canvas id="studentChart"></canvas>
        </div>

    </div>
</div>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('studentChart');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode($courseNames) ?>,
        datasets: [{
            label: 'Students',
            data: <?= json_encode($courseCounts) ?>,
            borderWidth: 1
        }]
    }
});
</script>

<?php include_once('footer.php'); ?>

</body>
</html>