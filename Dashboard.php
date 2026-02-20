<?php
session_start();

function maskPhone($phone,$front=2,$back=2){
    $len = strlen($phone);
    if($len <= ($front+$back)) return str_repeat("*",$len);
    return substr($phone,0,$front)
         . str_repeat("*",$len-($front+$back))
         . substr($phone,-$back);
}


// ===== เช็กล็อกอิน =====
if (!isset($_SESSION['loggedin'])) {
    header("Location: loginV2.php");
    exit;
}

// ===== ดึง role ของผู้ใช้ จาก session ถ้าไม่มี → ตั้งเป็น user =====
$role = $_SESSION['role'] ?? 'user';

// ================== แสดง Error ==================
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// ================== กำหนดค่าการเชื่อมต่อฐานข้อมูล ==================
$host = "localhost";
$user = "******";
$pass = "******";
$db   = "******";
// ================== เชื่อมต่อฐานข้อมูล ==================
$conn = new mysqli($host, $user, $pass, $db);
$conn->set_charset("utf8");
// ตรวจสอบว่าเชื่อมต่อฐานข้อมูลสำเร็จหรือไม่
if ($conn->connect_error) {
    die("เชื่อมต่อฐานข้อมูลไม่สำเร็จ");
}

// ================== ตรวจสอบว่ามีการส่งฟอร์ม (POST) ==================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // user แก้/ลบ ไม่ได้
    if ($role === 'user' && $_POST['action'] !== 'add') {
        die('ไม่มีสิทธิ์ดำเนินการ');
    }

    // ===== ADD   user และ admin เพิ่มข้อมูลได้ =====
    if ($_POST['action'] === 'add') {
        // ป้องกัน SQL Injection
        $stmt = $conn->prepare("
            INSERT INTO users (textdata, fullname, date, phone, dept, status, admin_id)
            VALUES (?, ?, ?, ?, ?, 'รอดำเนินการ', NULL)
        ");
        // ผูกข้อมูลเข้ากับ SQL บอก MySQL ว่าข้อมูลเป็นชนิดอะไร
        $stmt->bind_param(
            "sssss",
            $_POST['textdata'],
            $_POST['fullname'],
            $_POST['date'],
            $_POST['phone'],
            $_POST['dept']
        );
        $stmt->execute();
        
    }

    // ===== ตรวจสอบสิทธิ์ admin  // (admin เเก้ไขเท่านั้น) =====
    elseif ($_POST['action'] === 'edit' && $role === 'admin') {

        // ป้องกัน status เป็น NULL กัน error ฐานข้อมูล
        $status = $_POST['status'] ?? 'รอดำเนินการ';
        // คำสั่ง SQL สำหรับแก้ไขข้อมูล
        $stmt = $conn->prepare("
            UPDATE users
            SET textdata=?, fullname=?, date=?, phone=?, dept=?, status=?, admin_id=?
            WHERE id=?
        ");
        // ผูกข้อมูลเข้ากับ SQL บอก MySQL ว่าข้อมูลเป็นชนิดอะไร
        $stmt->bind_param(
            "ssssssii",
            $_POST['textdata'],
            $_POST['fullname'],
            $_POST['date'],
            $_POST['phone'],
            $_POST['dept'],
            $status,
            $_SESSION['user_id'],
            $_POST['id']
        );
        $stmt->execute();
        
        
    }

    // ===== DELETE (admin เท่านั้น) =====
    elseif ($_POST['action'] === 'delete' && $role === 'admin') {
        $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
        $stmt->bind_param("i", $_POST['id']);
        $stmt->execute();
        
    }
    // ป้องกันการกด Refresh แล้วข้อมูลถูกส่งซ้ำ
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// ================== ดึงข้อมูลมาแสดงในตาราง ==================
$result = $conn->query("SELECT * FROM users ORDER BY id DESC");

// ===== สถิติ (Dashboard)=====
$stat_all = $conn->query("SELECT COUNT(*) c FROM users")->fetch_assoc()['c'];
$stat_wait = $conn->query("SELECT COUNT(*) c FROM users WHERE status='รอดำเนินการ'")->fetch_assoc()['c'];
$stat_doing = $conn->query("SELECT COUNT(*) c FROM users WHERE status='กำลังดำเนินการ'")->fetch_assoc()['c'];
$stat_done = $conn->query("SELECT COUNT(*) c FROM users WHERE status='เสร็จสิ้น'")->fetch_assoc()['c'];

?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>User Management Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500&display=swap" rel="stylesheet">

<style>
body { font-family: 'Kanit', sans-serif; background: #f4f6f9; }
#sidebar { width:250px; background:#343a40; color:white; min-height:100vh; }
#sidebar .sidebar-header { padding:20px; background:#212529; }
#sidebar ul li a { padding:15px 20px; display:block; color:#ddd; text-decoration:none; }
#sidebar ul li a:hover, #sidebar ul li a.active { background:#495057; color:white; }
.card { border:none; border-radius:8px; box-shadow:0 0 20px rgba(0,0,0,.05); }
.table-compact th, .table-compact td { padding:.6rem .8rem; font-size:1.05rem; }
.text-wrap-break { max-width:400px; word-break:break-word; }
.btn-xs { padding:.3rem .5rem; font-size:.85rem; }
</style>
</head>

<body>
<div class="d-flex">

<nav id="sidebar">
    <div class="sidebar-header">
        <h4><i class="fas fa-server me-2"></i>Dashboard</h4>
    </div>
    <ul class="list-unstyled components">

    <li class="px-3 py-4 text-white border-bottom">
        <div class="fw-normal fs-4">คุณ <?= htmlspecialchars($_SESSION['username']) ?></div>
        <small class="text-warning">
            เข้าสู่ระบบโดย <?= strtoupper($role) ?>
        </small>
    </li>
    <li>
        <a href="home.php"><i class="fa-solid fa-house"></i> home</a></li>
    <li>
    <li>
        <a href="12.php"><i class="fas fa-chart-line me-2"></i> ภาพรวม (Dashboard)</a></li>
    <li>
        <a href="13.php"><i class="fas fa-bell me-2"></i> แจ้ง</a>
    </li>

    <?php if ($role === 'admin'): ?>
    <li>
        <a href="14.php"><i class="fas fa-users me-2"></i> สมาชิก</a>
    </li>
    <?php endif; ?>

    
    <li class="mt-auto">
        <a href="logout.php" class="text-danger"><i class="fas fa-sign-out-alt me-2"></i> ออกจากระบบ</a>
    </li>

</ul>

</nav>

<div class="flex-grow-1 p-4">
<h3 class="mb-4 text-secondary">รายการข้อความทั้งหมด</h3>
<div class="row g-3 mb-4">

    <div class="col-md-3">
        <div class="card p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted">งานทั้งหมด</small>
                    <h3 class="fw-bold"><?= $stat_all ?></h3>
                </div>
                <div class="bg-primary bg-opacity-10 p-3 rounded">
                    <i class="fas fa-folder text-primary fa-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted">รอดำเนินการ</small>
                    <h3 class="fw-bold text-danger"><?= $stat_wait ?></h3>
                </div>
                <div class="bg-danger bg-opacity-10 p-3 rounded">
                    <i class="fas fa-clock text-danger fa-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted">กำลังดำเนินการ</small>
                    <h3 class="fw-bold text-warning"><?= $stat_doing ?></h3>
                </div>
                <div class="bg-warning bg-opacity-10 p-3 rounded">
                    <i class="fas fa-tools text-warning fa-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted">เสร็จสิ้น</small>
                    <h3 class="fw-bold text-success"><?= $stat_done ?></h3>
                </div>
                <div class="bg-success bg-opacity-10 p-3 rounded">
                    <i class="fas fa-check-circle text-success fa-lg"></i>
                </div>
            </div>
        </div>
    </div>

</div>


<div class="card">
<div class="card-header d-flex justify-content-between align-items-center">
<span class="fw-bold text-primary"><i class="fas fa-list me-2"></i>รายชื่อ</span>
<!-- <button class="btn btn-primary" data-bs-toggle="modal"
data-bs-target="#userModal" onclick="prepareAdd()"> -->
<!-- <i class="fas fa-plus me-1"></i> เพิ่มข้อความ
</button> -->
</div>

<div class="card-body p-0">
<table class="table table-hover align-middle mb-0 table-compact">
<thead>
<tr>
<th>ID</th>
<th>ข้อความ</th>
<th>ชื่อ</th>
<th>วันเวลา</th>
<th>โทร</th>
<th>แผนก</th>
<th>สถานะ</th>
<!-- <th class="text-center">จัดการ</th> -->
</tr>
</thead>

<tbody>
<?php while ($u = $result->fetch_assoc()): ?>
<tr>
<td>#<?= $u['id'] ?></td>
<td class="text-wrap-break"><?= htmlspecialchars($u['textdata']) ?></td>
<td><?= htmlspecialchars($u['fullname']) ?></td>
<td><?= $u['date'] ?></td>
<td>
<?php
if($_SESSION['role'] === 'user'){   // 👈 เฉพาะ role user
    echo maskPhone($u['phone'],2,2);   // 05****56
}else{
    echo htmlspecialchars($u['phone']);   // admin เห็นเต็ม
}
?>
</td>

<td><?= htmlspecialchars($u['dept']) ?></td>

<td>
<?php
$status = $u['status'];
$badge = 'secondary';
if ($status === 'รอดำเนินการ') $badge = 'warning';
elseif ($status === 'กำลังดำเนินการ') $badge = 'primary';
elseif ($status === 'เสร็จสิ้น') $badge = 'success';
elseif ($status === 'ยกเลิก') $badge = 'danger';
?>
<span class="badge bg-<?= $badge ?> px-3 py-2 fw-semibold">
<?= htmlspecialchars($status) ?>
</span>
</td>

<!-- <td class="text-center">
<?php if ($role === 'admin'): ?>
<button class="btn btn-warning btn-xs"
onclick='prepareEdit(<?= json_encode($u) ?>)'>
<i class="fas fa-pen"></i>
</button>
<button class="btn btn-danger btn-xs"
onclick="confirmDelete(<?= $u['id'] ?>)">
<i class="fas fa-trash"></i>
</button>
<?php endif; ?>
</td> -->
</tr>
<?php endwhile; ?>
</tbody>

</table>
</div>
</div>
</div>
</div>

<!-- ===== MODAL ===== -->
<div class="modal fade" id="userModal">
<div class="modal-dialog">
<div class="modal-content">
<form method="POST">

<div class="modal-header">
<h5 id="modalTitle">เเจ้งซ่อม</h5>
<button class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">
<input type="hidden" name="action" id="formAction">
<input type="hidden" name="id" id="userId">

<label>ข้อความ</label>
<input class="form-control mb-2" name="textdata" id="textdata" required>

<label>ชื่อ-นามสกุล</label>
<input class="form-control mb-2" name="fullname" id="fullname" required>

<label>วัน เวลา</label>
<input type="datetime-local" class="form-control mb-2" name="date" id="date" required>

<label>เบอร์โทร</label>
<input class="form-control mb-2" name="phone" id="phone">

<label>แผนก</label>
<select class="form-select mb-2" name="dept" id="dept">
<option>IT</option>
<option>Sales</option>
<option>HR</option>
<option>Marketing</option>
</select>

<?php if ($role === 'admin'): ?>
<label>สถานะ</label>
<select class="form-select" name="status" id="status" required>
<option>รอดำเนินการ</option>
<option>กำลังดำเนินการ</option>
<option>เสร็จสิ้น</option>
<option>ยกเลิก</option>
</select>
<?php endif; ?>
</div>

<div class="modal-footer">
<button class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
<button class="btn btn-primary">บันทึก</button>
</div>

</form>
</div>
</div>
</div>

<form id="deleteForm" method="POST">
<input type="hidden" name="action" value="delete">
<input type="hidden" name="id" id="deleteId">
</form>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function prepareAdd(){
    formAction.value='add';
    userId.value='';
}

function prepareEdit(u){
    new bootstrap.Modal(userModal).show();
    formAction.value='edit';
    userId.value=u.id;
    textdata.value=u.textdata;
    fullname.value=u.fullname;
    date.value=u.date;
    phone.value=u.phone;
    dept.value=u.dept;
    if (document.getElementById('status')) {
        status.value = u.status;
    }
}

function confirmDelete(id){
    if(confirm('ยืนยันการลบ?')){
        deleteId.value=id;
        deleteForm.submit();
    }
}
</script>

</body>
</html>
