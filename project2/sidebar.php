<?php
// sidebar.php
?>

<div class="sidebar" id="sidebar">

    <!-- TOGGLE BUTTON -->
    <button class="toggle-btn" onclick="toggleSidebar()">☰</button>

    <!-- LOGO -->
    <div class="sidebar-header mt-3 mb-4">
        <span class="logo-text">
            <i class="fa fa-school me-2"></i> Admin Panel
        </span>
    </div>

    <!-- MENU -->
    <a href="index.php">
        <i class="fa fa-chart-bar"></i>
        <span class="link-text">Dashboard</span>
    </a>

    <a href="students.php">
        <i class="fa fa-users"></i>
        <span class="link-text">Students</span>
    </a>

    <a href="attendance.php">
        <i class="fa fa-calendar-check"></i>
        <span class="link-text">Attendance</span>
    </a>

    <a href="courses.php">
        <i class="fa fa-book"></i>
        <span class="link-text">Courses</span>
    </a>

    <a href="new_admission.php">
        <i class="fa fa-user-plus"></i>
        <span class="link-text">New Admission</span>
    </a>

    <a href="logout.php">
        <i class="fa fa-sign-out-alt"></i>
        <span class="link-text">Logout</span>
    </a>

</div>

<!-- SIDEBAR SCRIPT -->
<script>
function toggleSidebar() {
    document.getElementById("sidebar").classList.toggle("collapsed");
}
</script>
