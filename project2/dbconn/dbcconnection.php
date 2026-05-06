<?php 
if ($_SERVER['SERVER_NAME'] == "localhost") {
    // Local (XAMPP)
    $conn = new mysqli("localhost", "root", "", "student_db");
} else {
    // Live (InfinityFree)
    $conn = new mysqli("sqlXXX.infinityfree.com", "if0_XXXXXXX", "PASSWORD", "if0_XXXXXXX_student_db");
}

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>