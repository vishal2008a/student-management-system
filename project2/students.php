<?php
include_once('auth.php');
include("dbconn/dbcconnection.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <title>Students</title>
</head>
<body>
    <?php include_once('sidebar.php'); ?>
<div class="main-content" id="main-content">
    <?php include_once('header.php'); ?>
    <h2 class="mb-4">All Departments</h2>

<div class="section mb-4">
    <button class="btn btn-primary mb-auto" style="width: 25%;"
        type="button" 
        data-bs-toggle="collapse" 
        data-bs-target="#Table1"
        aria-expanded="false">
        Diploma Engineering
    </button>

    <div class="collapse mt-3" id="Table1">
        <div class="card card-body shadow">
            <h5 class="mb-3px">Computer Engineering</h5>
                <?php
                    $conn = mysqli_connect("localhost", "root", "", "student_db");
                    $query = "SELECT first_name, last_name, email, phone 
                            FROM details 
                            WHERE course = 'Diploma engineering'";
                            $result = mysqli_query($conn, $query);
                ?>
            <table class="table table-bordered table ">
                <thead class="thead">
                    <tr>
                        <th>first name</th>
                        <th>last name</th>
                        <th>email</th>
                        <th>phone</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?php echo $row['first_name']; ?></td>
                        <td><?php echo $row['last_name']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['phone']; ?></td>
                    </tr>
                <?php } ?> 
                </tbody>
            </table>
         </div>
    </div>
</div> 

<div class="section mb-4">

        <button class="btn btn-primary mb-auto" style="width: 25%;"
        type="button" 
        data-bs-toggle="collapse" 
        data-bs-target="#Table2"
        aria-expanded="false">
        B.Tech Engineering
    </button>

    <div class="collapse mt-3" id="Table2">
        <div class="card card-body shadow">
            <h5 class="mb-3px">B.Tech Engineering</h5>
                <?php
                    $conn = mysqli_connect("localhost", "root", "", "student_db");
                    $query = "SELECT first_name, last_name, email, phone 
                            FROM details 
                            WHERE course = 'B. tech eng.'";
                            $result = mysqli_query($conn, $query);
                ?>
            <table class="table table-bordered table">
                <thead class="thead">
                    <tr>
                        <th>first name</th>
                        <th>last name</th>
                        <th>email</th>
                        <th>phone</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?php echo $row['first_name']; ?></td>
                        <td><?php echo $row['last_name']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['phone']; ?></td>
                    </tr>
                <?php } ?> 
                </tbody>
            </table>
         </div>
    </div>

</div>

<div class="section mb-4">

        <button class="btn btn-primary mb-auto" style="width: 25%;"
        type="button" 
        data-bs-toggle="collapse" 
        data-bs-target="#Table3"
        aria-expanded="false">
        M.Tech Engineering
    </button>

    <div class="collapse mt-3" id="Table3">
        <div class="card card-body shadow">
            <h5 class="mb-3px">M.Tech Engineering</h5>
                <?php
                    $conn = mysqli_connect("localhost", "root", "", "student_db");
                    $query = "SELECT first_name, last_name, email, phone 
                            FROM details 
                            WHERE course = 'M. tech eng.'";
                            $result = mysqli_query($conn, $query);
                ?>
            <table class="table table-bordered table">
                <thead class="thead">
                    <tr>
                        <th>first name</th>
                        <th>last name</th>
                        <th>email</th>
                        <th>phone</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?php echo $row['first_name']; ?></td>
                        <td><?php echo $row['last_name']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['phone']; ?></td>
                    </tr>
                <?php } ?> 
                </tbody>
            </table>
         </div>
    </div>

</div>

<div class="section mb-4">

        <button class="btn btn-primary mb-auto" style="width: 25%;"
        type="button" 
        data-bs-toggle="collapse" 
        data-bs-target="#Table4"
        aria-expanded="false">
        BCA
    </button>

    <div class="collapse mt-3" id="Table4">
        <div class="card card-body shadow">
            <h5 class="mb-3px">Bachlor of Computer Applications</h5>
                <?php
                    $conn = mysqli_connect("localhost", "root", "", "student_db");
                    $query = "SELECT first_name, last_name, email, phone 
                            FROM details 
                            WHERE course = 'BCA'";
                            $result = mysqli_query($conn, $query);
                ?>
            <table class="table table-bordered table">
                <thead class="thead">
                    <tr>
                        <th>first name</th>
                        <th>last name</th>
                        <th>email</th>
                        <th>phone</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?php echo $row['first_name']; ?></td>
                        <td><?php echo $row['last_name']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['phone']; ?></td>
                    </tr>
                <?php } ?> 
                </tbody>
            </table>
         </div>
    </div>

</div>

<div class="section mb-4">

        <button class="btn btn-primary mb-auto" style="width: 25%;"
        type="button" 
        data-bs-toggle="collapse" 
        data-bs-target="#Table5"
        aria-expanded="false">
        MCA
    </button>

    <div class="collapse mt-3" id="Table5">
        <div class="card card-body shadow">
            <h5 class="mb-3px">Master of Computer Applications</h5>
                <?php
                    $conn = mysqli_connect("localhost", "root", "", "student_db");
                    $query = "SELECT first_name, last_name, email, phone 
                            FROM details 
                            WHERE course = 'MCA'";
                            $result = mysqli_query($conn, $query);
                ?>
            <table class="table table-bordered table">
                <thead class="thead">
                    <tr>
                        <th>first name</th>
                        <th>last name</th>
                        <th>email</th>
                        <th>phone</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?php echo $row['first_name']; ?></td>
                        <td><?php echo $row['last_name']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['phone']; ?></td>
                    </tr>
                <?php } ?> 
                </tbody>
            </table>
         </div>
    </div>

</div>

<div class="section mb-4">

        <button class="btn btn-primary mb-auto" style="width: 25%;"
        type="button" 
        data-bs-toggle="collapse" 
        data-bs-target="#Table6"
        aria-expanded="false">
        BBA
    </button>

    <div class="collapse mt-3" id="Table6">
        <div class="card card-body shadow">
            <h5 class="mb-3px">Bachelor of Business Administration</h5>
                <?php
                    $conn = mysqli_connect("localhost", "root", "", "student_db");
                    $query = "SELECT first_name, last_name, email, phone 
                            FROM details 
                            WHERE course = 'BBA'";
                            $result = mysqli_query($conn, $query);
                ?>
            <table class="table table-bordered table">
                <thead class="thead">
                    <tr>
                        <th>first name</th>
                        <th>last name</th>
                        <th>email</th>
                        <th>phone</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?php echo $row['first_name']; ?></td>
                        <td><?php echo $row['last_name']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['phone']; ?></td>
                    </tr>
                <?php } ?> 
                </tbody>
            </table>
         </div>
    </div>

</div>

<div class="section mb-4">

        <button class="btn btn-primary mb-auto" style="width: 25%;"
        type="button" 
        data-bs-toggle="collapse" 
        data-bs-target="#Table7"
        aria-expanded="false">
        MBA
    </button>

    <div class="collapse mt-3" id="Table7">
        <div class="card card-body shadow">
            <h5 class="mb-3px">Master of Business Administration</h5>
                <?php
                    $conn = mysqli_connect("localhost", "root", "", "student_db");
                    $query = "SELECT first_name, last_name, email, phone 
                            FROM details 
                            WHERE course = 'MBA'";
                            $result = mysqli_query($conn, $query);
                ?>
            <table class="table table-bordered table">
                <thead class="thead">
                    <tr>
                        <th>first name</th>
                        <th>last name</th>
                        <th>email</th>
                        <th>phone</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?php echo $row['first_name']; ?></td>
                        <td><?php echo $row['last_name']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['phone']; ?></td>
                    </tr>
                <?php } ?> 
                </tbody>
            </table>
         </div>
    </div>
</div>

</div>
    
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/layout.js"></script>
<?php include_once('footer.php'); ?>
