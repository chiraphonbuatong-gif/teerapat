<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$servername = "localhost";
$username_db = "***";
$password_db = "****";
$dbname = "******";

$registration_message = "";
$registration_status = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $user = $_POST['username'];
    $pass = $_POST['password'];
    $repeat = $_POST['repeatPassword'];
    $fname = $_POST['firstname'];
    $lname = $_POST['lastname'];

    if ($pass !== $repeat) {
        $registration_message = "รหัสผ่านไม่ตรงกัน!";
        $registration_status = "danger";
    } else {

        $conn = new mysqli($servername, $username_db, $password_db, $dbname);
        $conn->set_charset("utf8mb4");

        // ตรวจ username ซ้ำ
        $stmt = $conn->prepare("SELECT id FROM login_test WHERE username=?");
        $stmt->bind_param("s", $user);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $registration_message = "Username นี้ถูกใช้แล้ว";
            $registration_status = "warning";
        } else {

            $hashed = password_hash($pass, PASSWORD_DEFAULT);
            $role = 'user';

            $insert = $conn->prepare("
                INSERT INTO login_test (username, password, firstname, lastname, role)
                VALUES (?, ?, ?, ?, ?)
            ");
            $insert->bind_param("sssss", $user, $hashed, $fname, $lname, $role);

            if ($insert->execute()) {
                $registration_message = "ลงทะเบียนสำเร็จ";
                $registration_status = "success";
            }
            $insert->close();
        }

        $stmt->close();
        $conn->close();
    }
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Martel+Sans:wght@800&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: radial-gradient(#343a40);
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        .register-box {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            border-radius: 15px;
            padding: 3rem 2rem;
            box-shadow: 0 0 10px rgba(0,0,0,0.3);
            color: #ffffff;
        }
        .register-header {
            text-align: center;
            margin-bottom: 1.5rem;
        }
        .register-header span {
            font-size: 2rem;
            font-weight: bold;
            color: #ffffff;
            background-color: #16182b;
            padding: 0.5rem 2rem;
            border-radius: 999px;
            display: inline-block;
        }
        .form-control {
            font-weight: normal;
        }
        .form-control:focus {
            box-shadow: none;
            border-color: #000000;
        }
        .form-floating > label {
            color: #000000;
        }
        .btn-custom {
            background-color: #16182b;
            border: none;
            border-radius: 30px;
            transition: 0.3s;
            color: #ffffff;
        }
        .btn-custom:hover {
            background-color: #ffffff;
            color: rgb(0, 0, 0);
        }
        .btn-cancel {
            background-color: #6c757d;
            border-radius: 30px;
            color: #fff;
        }
        .btn-cancel:hover {
            background-color: #5a6268;
            color: #fff;
        }
        .btn-login {
            background-color: #16182b;
            border-radius: 30px;
            color: #fff;
            transition: 0.3s;
        }
        .btn-login:hover {
            background-color: #16182b;
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="container d-flex justify-content-center align-items-center min-vh-100">
        <div class="register-box col-12 col-sm-10 col-md-6 col-lg-4">
            <div class="register-header">
                <span>Register</span>
            </div>
            
            <?php if ($registration_message): ?>
                <div class="alert alert-<?= $registration_status ?> text-center" role="alert">
                    <?= $registration_message ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="register.php">
                <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="username" name="username" placeholder="Username" required value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>">
                    <label for="username">Username</label>
                </div>

                <div class="form-floating mb-3">
                    <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                    <label for="password">Password</label>
                </div>

                <div class="form-floating mb-3">
                    <input type="password" class="form-control" id="repeatPassword" name="repeatPassword" placeholder="Repeat Password" required>
                    <label for="repeatPassword">Repeat Password</label>
                </div>
                <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="firstname" name="firstname" placeholder="First Name" required value="<?= isset($_POST['firstname']) ? htmlspecialchars($_POST['firstname']) : '' ?>">
                    <label for="firstname">ชื่อ</label>
                </div>

                <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="lastname" name="lastname" placeholder="Last Name" required value="<?= isset($_POST['lastname']) ? htmlspecialchars($_POST['lastname']) : '' ?>">
                    <label for="lastname">นามสกุล</label>
                </div>

                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" id="showPass">
                    <label class="form-check-label" for="showPass">Show Password</label>
                </div>

                <div class="d-flex gap-2 mb-3">
                    <button type="submit" class="btn btn-custom w-50">บันทึก</button>
                    <button type="reset" class="btn btn-cancel w-50">ยกเลิก</button>
                </div>

                <div class="text-center">
                    <a href="loginV2.php" class="btn btn-login w-100">กลับไปหน้า Login</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        const showPass = document.getElementById("showPass");
        const password = document.getElementById("password");
        const repeatPassword = document.getElementById("repeatPassword");
        const form = document.querySelector("form");

        // โชว์/ซ่อนรหัส
        showPass.addEventListener("change", () => {
            const type = showPass.checked ? "text" : "password";
            password.type = type;
            repeatPassword.type = type;
        });

        // ตรวจสอบรหัส (ใช้ JS เช็คก่อนส่งฟอร์ม)
        form.addEventListener("submit", (e) => {
            if (password.value !== repeatPassword.value) {
                e.preventDefault();
                alert("Password และ Repeat Password ต้องตรงกัน!");
                repeatPassword.focus();
            }
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>