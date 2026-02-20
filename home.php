<?php
session_start();

// ====== config db ======
$host = "localhost";
$user = "******";
$pass = "******";
$db   = "******";

// ====== connect db ======
$conn = new mysqli($host, $user, $pass, $db);
$conn->set_charset("utf8");

if ($conn->connect_error) {
    die("เชื่อมต่อฐานข้อมูลไม่สำเร็จ");
}

// ====== query รายการแจ้งล่าสุด ======
$notify = $conn->query("SELECT * FROM users ORDER BY id DESC LIMIT 5");
?>


<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>IT Service</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body{background: linear-gradient(135deg,#55BAED,#0d6efd);
  min-height:100vh;
  font-family:'Segoe UI',sans-serif;}
.card-box{background:#fff;border-radius:20px;box-shadow:0 10px 25px rgba(0,0,0,.15);padding:30px;height:100%;transition:.3s;}
.card-box:hover{transform:translateY(-5px);}
.header-box{background:#0d6efd;color:#fff;border-radius:20px;padding:30px;}
.btn-main{background:#0d6efd;color:#fff;border-radius:30px;padding:10px 25px;}
.btn-main:hover{background:#0b5ed7;color:#fff;}
.img-manual{max-width:100%;border-radius:15px;}
.notify-item{
  background:#f8fbff;
  border-radius:12px;
  padding:15px 18px;
  margin-bottom:12px;
  transition:.2s;
}
.notify-item:hover{
  background:#eaf4ff;
  transform: translateX(5px);
}
.table-box{
  background:#fff;
  border-radius:16px;
  box-shadow:0 8px 25px rgba(0,0,0,.08);
  padding:20px;
}

.table thead th{
  background:#f8fafc;
  border-bottom:2px solid #e5e7eb;
  font-weight:600;
}

.table tbody tr{
  transition:.2s;
}
.table tbody tr:hover{
  background:#f1f5f9;
}

.badge-status{
  padding:6px 14px;
  border-radius:20px;
  font-size:13px;
  font-weight:600;
  color:#fff;
}

/* status color */
.st-wait{background:#fbbf24;}     /* รอดำเนินการ */
.st-doing{background:#3b82f6;}    /* กำลังดำเนินการ */
.st-done{background:#22c55e;}     /* เสร็จสิ้น */
.st-cancel{background:#ef4444;}   /* ยกเลิก */

/* action buttons */
.btn-icon{
  border:none;
  border-radius:8px;
  padding:6px 10px;
  color:#fff;
  cursor:pointer;
}
.btn-edit{background:#facc15;}
.btn-del{background:#ef4444;}
.btn-edit:hover{background:#eab308;}
.btn-del:hover{background:#dc2626;}


</style>
</head>
<body>
<div class="container py-5">

<div class="row mb-4 g-4">

  <!-- 🔵 แบนเนอร์ซ้าย -->
  <div class="col-md-6">
    <div class="header-box d-flex align-items-center justify-content-between px-4 py-4.5">

      <!-- ซ้าย : ข้อความ -->
      <div class="d-flex flex-column justify-content-center">
        <h1 class="fw-bold" style="font-size:3rem; margin:0; color:#fff;">
          ระบบแจ้งซ่อม
        </h1>

        <h3 class="fw-light" style="font-size:1.6rem; margin-top:10px; color:#eaf4ff;">
          IT Service
        </h3>
      </div>

      <!-- ขวา : รูป -->
      <div class="d-flex align-items-center">
        <img src="img/pgg.png" 
             alt="showcase"
             style="max-height:240px; max-width:100%; object-fit:contain;">
      </div>

    </div>
  </div>

  <div class="col-md-3">
  <a href="12.php" class="text-decoration-none">

    <div class="card-box text-center d-flex flex-column justify-content-center align-items-center h-100"
         style="cursor:pointer;">

      <!-- icon -->
      <div style="font-size:70px;"><div style="font-size:70px; color:#1677ff;">
  <i class="fas fa-chart-line"></i>
</div>

      </div>

      <!-- text -->
      <h5 class="mt-2 fw-bold text-dark">ไปDashboard</h5>
      <p class="text-muted small">User Dashboard</p>

      <!-- button -->
      <div class="btn btn-outline-primary rounded-pill mt-2 px-4">
        เปิด Dashboard
      </div>

    </div>

  </a>
</div>

  <!-- 🟠 การ์ดคู่มือขวา -->
  <div class="col-md-3">
  <a href="kmm.php" class="text-decoration-none">

    <div class="card-box text-center d-flex flex-column justify-content-center align-items-center h-100"
         style="cursor:pointer;">

      <!-- icon -->
      <div style="font-size:70px;">📘</div>

      <!-- text -->
      <h5 class="mt-2 fw-bold text-dark">คู่มือเข้าใช้งาน</h5>
      <p class="text-muted small">User Manual</p>

      <!-- button -->
      <div class="btn btn-outline-primary rounded-pill mt-2 px-4">
        เปิดคู่มือ
      </div>

    </div>

  </a>
</div>
 
</div>



<!-- Content -->
<div class="row g-4">
  <div class="col-md-6">
    <div class="card-box text-center">
      <h2>เข้าสู่ระบบ</h2>
      <p class="text-muted">สำหรับสมาชิก</p>
      <a href="loginV2.php" class="btn btn-outline-primary rounded-pill px-4">Login</a>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card-box text-center">
      <h2>สมัคร</h2>
      <p class="text-muted">สำหรับผู้ใช้ใหม่</p>
      <a href="register.php" class="btn btn-outline-primary rounded-pill px-4">Register</a>
    </div>
  </div>
</div>
<div class="table-box mt-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">📋 รายการข้อความล่าสุด</h5>
    
  </div>

  <table class="table align-middle">
    <thead>
      <tr>
        <th>ID</th>
        <th>ข้อความ</th>
        <th>ชื่อ</th>
        <th>วันเวลา</th>
        <th>โทร</th>
        <th>แผนก</th>
        <th>สถานะ</th>
        
      </tr>
    </thead>
    <tbody>
    <?php while($n = $notify->fetch_assoc()): ?>

      <?php
        // map status
        $status_class = "st-wait";
        if($n['status']=="กำลังดำเนินการ") $status_class="st-doing";
        if($n['status']=="เสร็จสิ้น") $status_class="st-done";
        if($n['status']=="ยกเลิก") $status_class="st-cancel";
      ?>

      <tr>
        <td>#<?= $n['id'] ?></td>
        <td><?= htmlspecialchars($n['textdata']) ?></td>
        <td><?= htmlspecialchars($n['fullname']) ?></td>
        <td><?= $n['date'] ?></td>
        <td><?= $n['tel'] ?? '-' ?></td>
        <td><?= $n['dept'] ?></td>
        <td>
          <span class="badge-status <?= $status_class ?>">
            <?= $n['status'] ?>
          </span>
        </td>
       
      </tr>

    <?php endwhile; ?>
    </tbody>
  </table>
</div>


        </div>


    </div>
  </div>
</div>



</div>

<script>
// JS เพิ่มลูกเล่นภายหลังได้
</script>
</body>
</html>
