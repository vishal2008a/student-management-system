<?php

include_once('sidebar.php');
include_once('auth.php');
include("dbconn/dbcconnection.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New Admission</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<body>
    <?php include_once('sidebar.php');?>
    <div class="main-content" id="main-content">
        <?php include_once('header.php');?>
        <h2 class="mb-4">Courses</h2>
        <div class="d-flex flex-column gap-2 ">
        
<?php
        $sql = "SELECT COUNT(*) AS total_students 
        FROM details 
        WHERE course = 'Diploma engineering'";

        $result = mysqli_query($conn, $sql);
        $diplomaStudents = mysqli_fetch_assoc($result)['total_students'];
        ?>

<button class="btn btn-primary mb-3" style="width: 25%;"
        type="button" 
        data-bs-toggle="collapse" 
        data-bs-target="#Table1"
        aria-expanded="false">
    Diploma Engineering
</button>
<div class="collapse" id="Table1">
    <div class="card card-body shadow">
        <h5 class="mb-3">Computer Engineeering</h5>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>H.O.D Jaydeep</th>
                    <th>Total studnets</th>
                    <th><?= $diplomaStudents ?></th>
                </tr>
            </thead>
        </table>
    </div>
</div>

<?php
        $sql = "SELECT COUNT(*) AS total_students 
        FROM details 
        WHERE course = 'B. tech eng.'";

        $result = mysqli_query($conn, $sql);
        $btechStudents = mysqli_fetch_assoc($result)['total_students'];
        ?>

<button class="btn btn-primary mb-3" style="width: 25%;"
        type="button" 
        data-bs-toggle="collapse" 
        data-bs-target="#Table2"
        aria-expanded="false">
    B.Tech Engineering
</button>
<div class="collapse" id="Table2">
    <div class="card card-body shadow">
        <h5 class="mb-3">  B. tech engineering </h5>
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>H.O.D Hiral</th>
                        <th>Total students</th>
                        <th><?= $btechStudents?></th>
                    </tr>
                </thead>
           </table>
        </div>
    </div>





<?php
        $sql = "SELECT COUNT(*) AS total_students 
        FROM details 
        WHERE course = 'M. tech eng.'";

        $result = mysqli_query($conn, $sql);
        $mtechStudents = mysqli_fetch_assoc($result)['total_students'];
        ?>
<button class="btn btn-primary mb-3" style="width: 25%;"
        type="button" 
        data-bs-toggle="collapse" 
        data-bs-target="#Table3"
        aria-expanded="false">
    M.Tech Engineering
</button>
<div class="collapse" id="Table3">
    <div class="card card-body shadow">
        <h5 class="mb-3">M.Tech Engineering</h5>
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>H.O.D Arvind</th>
                        <th>Total students</th>
                        <th><?= $mtechStudents?></th>
                    </tr>
                </thead>
             </table>
       </div>
</div>

<?php
        $sql = "SELECT COUNT(*) AS total_students 
        FROM details 
        WHERE course = 'BCA'";

        $result = mysqli_query($conn, $sql);
        $bcaStudents = mysqli_fetch_assoc($result)['total_students'];
        ?>
<button class="btn btn-primary mb-3" style="width: 25%;"
        type="button" 
        data-bs-toggle="collapse" 
        data-bs-target="#Table4"
        aria-expanded="false">
    BCA
</button>
<div class="collapse" id="Table4">
    <div class="card card-body shadow">
        <h5 class="mb-3">Bachlor of Computer Applications </h5>
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>H.O.D Pratik</th>
                        <th>Total students</th>
                        <th><?= $bcaStudents?></th>
                    </tr>
                </thead>
        </table>
    </div>
</div>

<?php
        $sql = "SELECT COUNT(*) AS total_students 
        FROM details 
        WHERE course = 'MCA'";

        $result = mysqli_query($conn, $sql);
        $mcaStudents = mysqli_fetch_assoc($result)['total_students'];
        ?>
<button class="btn btn-primary mb-3" style="width: 25%;"
        type="button" 
        data-bs-toggle="collapse" 
        data-bs-target="#Table5"
        aria-expanded="false">
    MCA
</button>
<div class="collapse" id="Table5">
    <div class="card card-body shadow">
        <h5 class="mb-3">Master of Computer Applications</h5>

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>H.O.D Robert</th>
                    <th>Total students</th>
                    <th><?= $mcaStudents?></th>
                </tr>
            </thead>
        </table>
    </div>
</div>

<?php
        $sql = "SELECT COUNT(*) AS total_students 
        FROM details 
        WHERE course = 'BBA'";

        $result = mysqli_query($conn, $sql);
        $bbaStudents = mysqli_fetch_assoc($result)['total_students'];
        ?>
<button class="btn btn-primary mb-3" style="width: 25%;"
        type="button" 
        data-bs-toggle="collapse" 
        data-bs-target="#Table6"
        aria-expanded="false">
    BBA
</button>
<div class="collapse" id="Table6">
    <div class="card card-body shadow">
        <h5 class="mb-3">Bachlor of Business Administration </h5>

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>H.O.D Rangarajan</th>
                    <th>Total students</th>
                    <th><?= $bbaStudents?></th>
                </tr>
            </thead>
        </table>

    </div>
</div>

<?php
        $sql = "SELECT COUNT(*) AS total_students 
        FROM details 
        WHERE course = 'MBA'";

        $result = mysqli_query($conn, $sql);
        $mbaStudents = mysqli_fetch_assoc($result)['total_students'];
        ?>
<button class="btn btn-primary mb-3" style="width: 25%;"
        type="button" 
        data-bs-toggle="collapse" 
        data-bs-target="#Table7"
        aria-expanded="false">
    MBA
</button>
<div class="collapse" id="Table7">
    <div class="card card-body shadow">
        <h5 class="mb-3">Master of Business Administration </h5>

        <table class="table table-bordered table-striped">
            <thead>
                <tr> 
                    <th>H.O.D Anna</th>
                    <th>Total student</th>
                    <th><?= $mbaStudents?></th>
                </tr>
            </thead>
        </table>

        </div>
    </div>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/layout.js"></script>

<?php include_once('footer.php'); ?>
