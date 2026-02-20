<?php
session_start();

// ================== แสดง error (ช่วงพัฒนา) ==================
ini_set('display_errors', 1);
error_reporting(E_ALL);
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// ================== เช็กล็อกอิน ==================
if (!isset($_SESSION['loggedin'])) {
    header("Location: loginV2.php");
    exit;
}

// ================== เช็ก role ==================
$isAdmin = ($_SESSION['role'] ?? 'user') === 'admin';

// ================== เชื่อมฐานข้อมูล (ใช้เฉพาะ admin) ==================
if ($isAdmin) {
    $conn = new mysqli("localhost", "******", "******", "******");
    $conn->set_charset("utf8mb4");

    $result = $conn->query("
        SELECT id, username, firstname, lastname, role
        FROM login_test
        ORDER BY id DESC
    ");
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>สมาชิก</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body {
    background: #f4f6f9;
    font-family: 'Kanit', sans-serif;
}
.badge-admin { background:#dc3545; }
.badge-user { background:#6c757d; }
</style>
</head>

<body>

<nav class="navbar navbar-dark bg-dark">
<div class="container-fluid">
    <span class="navbar-brand">
        <i class="fas fa-users me-2"></i>สมาชิก
    </span>
    <span class="text-white">
        <?= htmlspecialchars($_SESSION['username']) ?> (<?= $_SESSION['role'] ?>)
    </span>
</div>
</nav>

<div class="container mt-5">

<?php if (!$isAdmin): ?>
    <!-- ===== USER ไม่มีสิทธิ์ ===== -->
    <div class="alert alert-danger text-center p-4 shadow">
        <h4 class="mb-2">
            <i class="fas fa-ban me-2"></i>คุณไม่ได้รับสิทธิในการเข้าถึง
        </h4>
        <p class="mb-3">หน้านี้สำหรับผู้ดูแลระบบ (Admin) เท่านั้น</p>
        <a href="12.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> กลับหน้าหลัก
        </a>
    </div>

<?php else: ?>
    <!-- ===== ADMIN ===== -->
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <i class="fas fa-user-friends me-2"></i> รายชื่อสมาชิกทั้งหมด
        </div>

        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>ชื่อ</th>
                        <th>นามสกุล</th>
                        <th class="text-center">สิทธิ์</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td>#<?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['username']) ?></td>
                        <td><?= htmlspecialchars($row['firstname']) ?></td>
                        <td><?= htmlspecialchars($row['lastname']) ?></td>
                        <td class="text-center">
                            <?php if ($row['role'] === 'admin'): ?>
                                <span class="badge badge-admin px-3 py-2">ADMIN</span>
                            <?php else: ?>
                                <span class="badge badge-user px-3 py-2">USER</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        <a href="12.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> กลับ Dashboard
        </a>
    </div>
<?php endif; ?>

</div>

</body>
</html>
