<?php
include_once('dbconn/dbconnection.php');

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $course = $_POST['course'];

    // Use $mysqli (NOT $conn)
    $sql = "INSERT INTO `details`(`first_name`, `last_name`, `email`, `phone`, `course`)
             VALUES ('$first_name','$last_name','$email','$phone','$course')";

    $run = mysqli_query($mysqli, $sql); 

    if ($run) {
        echo "Student inserted successfully!";
    } else {
        echo "Error inserting: " . mysqli_error($mysqli);   
    }
}
?>
