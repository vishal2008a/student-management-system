<?php
session_start();
include("dbconn/dbcconnection.php");

$error = "";

// LOGIN LOGIC
if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($conn,
        "SELECT * FROM admin_users 
         WHERE username='$username' AND password='$password'"
    );

    if (mysqli_num_rows($query) > 0) {
        $_SESSION['admin'] = $username;
        header("Location: index.php");
        exit();
    } else {
        $error = "Invalid Username or Password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>

<div style="height:100vh; display:flex; justify-content:center; align-items:center; background:linear-gradient(135deg, #667eea, #667eea); font-family:Arial;">

    <div style="width:100%; max-width:400px; padding:20px;">
        
        <div style="
            background:white;
            border-radius:20px;
            padding:30px;
            box-shadow:0 20px 40px rgba(0,0,0,0.2);
        ">

            <h2 style="
                text-align:center;
                margin-bottom:25px;
                font-weight:700;
                color:#333;
            ">Admin Login</h2>

            <?php if ($error != "") { ?>
                <div style="
                    background:#ff4d4d;
                    color:white;
                    padding:10px;
                    border-radius:8px;
                    margin-bottom:15px;
                    text-align:center;
                ">
                    <?= $error ?>
                </div>
            <?php } ?>

            <form method="post">

                <div style="margin-bottom:15px;">
                    <label style="font-weight:600; color:#555;">Username</label>
                    <input type="text" name="username" required
                        style="
                        width:100%;
                        padding:12px;
                        border-radius:10px;
                        border:1px solid #ccc;
                        outline:none;
                        transition:0.3s;
                        "
                        onfocus="this.style.borderColor='#667eea'"
                        onblur="this.style.borderColor='#ccc'"
                    >
                </div>

                <div style="margin-bottom:20px;">
                    <label style="font-weight:600; color:#555;">Password</label>
                    <input type="password" name="password" required
                        style="
                        width:100%;
                        padding:12px;
                        border-radius:10px;
                        border:1px solid #ccc;
                        outline:none;
                        transition:0.3s;
                        "
                        onfocus="this.style.borderColor='#764ba2'"
                        onblur="this.style.borderColor='#ccc'"
                    >
                </div>

                <button type="submit" name="login"
                    style="
                    width:100%;
                    padding:12px;
                    border:none;
                    border-radius:10px;
                    background:linear-gradient(135deg, #667eea, #667eea);
                    color:white;
                    font-weight:600;
                    font-size:16px;
                    cursor:pointer;
                    transition:0.3s;
                    "
                    onmouseover="this.style.transform='scale(1.05)'"
                    onmouseout="this.style.transform='scale(1)'"
                >
                    Login
                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>