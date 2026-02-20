<?php
session_start();

$servername = "localhost";
$username_db = "******";
$password_db = "******";
$dbname = "******";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['user'];
    $pass = $_POST['pass'];

    $conn = new mysqli($servername, $username_db, $password_db, $dbname);

    if ($conn->connect_error) {
        die("Connection failed");
    }

    $sql = "SELECT id, username, password, firstname, role 
            FROM login_test 
            WHERE username = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();

        if (password_verify($pass, $row['password'])) {

            $_SESSION['loggedin']  = true;
            $_SESSION['user_id']   = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['firstname']= $row['firstname'];
            $_SESSION['role']     = $row['role'];

            header("Location: 12.php");
            exit;
        } else {
            $login_error = "รหัสผ่านไม่ถูกต้อง";
        }
    } else {
        $login_error = "ไม่พบชื่อผู้ใช้งาน";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

        ::after,
        ::before {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background: radial-gradient(#343a40);
            opacity: 7;
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        .login-box {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            border-radius: 15px;
            padding: 3rem 2rem;
            box-shadow: 0 0 10px rgba(0,0,0,0.3);
            color: #ffffff;
        }
        .login-header {
            text-align: center;
            margin-bottom: 1.5rem;
        }
        .login-header span {
            font-size: 2rem;
            font-weight: bold;
            color: #ffffff;
            background-color: #16182b;
            padding: 0.5rem 2rem;
            border-radius: 999px;
            display: inline-block;
        }
        .form-control:focus {
            box-shadow: none;
            border-color: #000000;
        }
        .form-floating > label {
            color: #000000;
        }
        .form-check-label {
            user-select: none;
        }
        .btn-custom {
            background-color: #16182b;
            border: none;
            border-radius: 30px;
            transition: 0.3s;
        }
        .btn-custom:hover {
            background-color: #ffffff;
            color: rgb(0, 0, 0);
        }

        .btn-custom{
            color: #ffffff;
        }
        .text-center span a{
            color: #ffffff;
        }
    </style>
</head>

<body>

<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="login-box col-12 col-sm-10 col-md-6 col-lg-4">

        <div class="login-header text-center mb-4">
            <span>Login</span>
        </div>

        <?php if (isset($login_error)): ?>
            <div class="alert alert-danger text-center">
                <?= $login_error ?>
            </div>
        <?php endif; ?>

        <!-- แก้ action ให้ถูกต้อง -->
        <form method="POST" action="loginV2.php">

            <div class="form-floating mb-3">
                <input type="text" class="form-control" id="user" name="user" placeholder="Username" required>
                <label for="user">Your Username*</label>
            </div>

            <div class="form-floating mb-3">
                <input type="password" class="form-control" id="pass" name="pass" placeholder="Password" required>
                <label for="pass">Your Password*</label>
            </div>

            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="showPass">
                <label class="form-check-label" for="showPass">Show Password</label>
            </div>

            <button type="submit" class="btn btn-custom w-100 mb-3">Login</button>

            <div class="text-center mt-1">
            <a href="forgot_password.php" class="text-white">ลืมรหัสผ่าน?</a>
            </div>


            <div class="text-center">
                <span>ยังไม่มีบัญชี? <a href="register.php" class="fw-bold text-white">ลงทะเบียน</a></span>
            </div>

        </form>
    </div>
</div>

<script>
    const passInput = document.getElementById("pass");
    const showPass = document.getElementById("showPass");

    showPass.addEventListener("change", () => {
        passInput.type = showPass.checked ? "text" : "password";
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
