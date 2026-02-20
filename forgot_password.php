<?php
session_start();
$conn = new mysqli("localhost","r******","******","******");
$conn->set_charset("utf8");

if(isset($_POST['username'])){
    $username = $_POST['username'];

    $stmt = $conn->prepare("SELECT id FROM login_test WHERE username=?");
    $stmt->bind_param("s",$username);
    $stmt->execute();
    $res = $stmt->get_result();

    if($res->num_rows === 1){
        $_SESSION['reset_user'] = $username;
        header("Location: reset_password.php");
        exit;
    } else {
        $error = "ไม่พบชื่อผู้ใช้งาน";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Forgot Password</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<style>
body{
    font-family:'Poppins',sans-serif;
    background: radial-gradient(#343a40);
}
.glass-box{
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(15px);
    border-radius: 15px;
    padding: 3rem 2rem;
    box-shadow: 0 0 10px rgba(0,0,0,.3);
    color:#fff;
}
.btn-custom{
    background:#16182b;
    color:#fff;
    border-radius:30px;
}
.btn-custom:hover{
    background:#fff;
    color:#000;
}
</style>
</head>

<body class="d-flex justify-content-center align-items-center min-vh-100">

<div class="glass-box col-11 col-sm-8 col-md-5 col-lg-4">

<h3 class="text-center mb-4">Forgot Password</h3>

<?php if(isset($error)): ?>
<div class="alert alert-danger text-center"><?= $error ?></div>
<?php endif; ?>

<form method="post">
    <div class="form-floating mb-3">
        <input class="form-control" name="username" placeholder="Username" required>
        <label>Username</label>
    </div>

    <button class="btn btn-custom w-100 mb-3">Next</button>

    <div class="text-center">
        <a href="loginV2.php" class="text-white">Back to Login</a>
    </div>
</form>

</div>

</body>
</html>
