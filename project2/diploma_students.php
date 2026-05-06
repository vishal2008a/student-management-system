<?php
include_once('header.php');
include_once('sidebar.php');
include_once('auth.php');
include("dbconn/dbcconnection.php");

$sql = "SELECT * FROM details WHERE course='Diploma engineering'";
$result = mysqli_query($conn, $sql);
?>

<div class="container mt-4">
    <h3>Diploma Engineering Students</h3>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email</th>
                <th>Phone</th>
            </tr>
        </thead>

        <tbody>
            <?php 
            $i = 1;
            while($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><?= $row['first_name'] ?></td>
                    <td><?= $row['last_name'] ?></td>
                    <td><?= $row['email'] ?></td>
                    <td><?= $row['phone'] ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
