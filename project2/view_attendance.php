<?php
include("dbconn/dbcconnection.php");

$sql = "
SELECT 
    d.first_name, d.last_name,
    a.attendance_date,
    a.status,
    a.marked_by
FROM attendance a
JOIN details d ON a.student_id = d.id
ORDER BY a.attendance_date DESC
";

$result = mysqli_query($conn, $sql);
?>

