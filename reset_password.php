<?php
session_start();
if(!isset($_SESSION['reset_user'])){
    header("Location: loginV2.php");
    exit;
}

$conn = new mysqli("localhost","******","*****","t*******");

if(isset($_POST['newpass'])){
    $hash = password_hash($_POST['newpass'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("UPDATE login_test SET password=? WHERE username=?");
    $stmt->bind_param("ss",$hash,$_SESSION['reset_user']);
    $stmt->execute();

    unset($_SESSION['reset_user']);
    header("Location: loginV2.php?reset=success");
    exit;
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>ตั้งรหัสผ่านใหม่</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<style>
body{
    font-family:'Poppins',sans-serif;
    background: radial-gradient(#343a40);
}
.box{
    background: rgba(255,255,255,.1);
    backdrop-filter: blur(15px);
    border-radius: 15px;
    padding: 3rem 2rem;
    color:#fff;
    box-shadow:0 0 10px rgba(0,0,0,.3);
}
.btn-custom{
    background:#16182b;
    border:none;
    border-radius:30px;
    color:#fff;
}
.btn-custom:hover{
    background:#fff;
    color:#000;
}
</style>
</head>

<body class="d-flex justify-content-center align-items-center min-vh-100">

<div class="box col-11 col-sm-8 col-md-5 col-lg-4">
    <h3 class="text-center mb-4">Reset Password</h3>

    <form method="post">
        <div class="form-floating mb-3">
            <input type="password" name="newpass" class="form-control" placeholder="New Password" required>
            <label>New Password</label>
        </div>

        <button class="btn btn-custom w-100">บันทึกรหัสผ่าน</button>
    </form>
</div>

</body>
</html>
