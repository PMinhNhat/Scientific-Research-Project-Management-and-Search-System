<?php

// Thêm thông tin cấu hình kết nối vào đây
$db_host = 'localhost:3307';
$db_name = 'sinhvien';
$db_user = 'root';
$db_pass = '';

try {
    // Khởi tạo kết nối PDO
    $dbh = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);

    // Thiết lập chế độ lỗi
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Xử lý nếu có lỗi kết nối
    die("Lỗi kết nối: " . $e->getMessage());
}


?>
<style>
.nav-item {
        margin-right: 5px ; /* Ẩn tóm tắt ban đầu */
    }
</style>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<nav class="navbar navbar-expand-lg navbar-dark bg-light">
  <div class="container">
    <a class="navbar-brand" href="dashboard.php">
      <img src="assets/img/logo.png" alt="Logo">
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <?php if($_SESSION['login']) { ?>
        <li class="nav-item">
          <a class="btn btn-danger" href="logout.php">ĐĂNG XUẤT</a>
        </li>
        <?php } else { ?>
        <li class="nav-item">
          <a class="btn btn-primary" href="adminlogin.php">ĐĂNG NHẬP CHO ADMIN</a>
        </li>
        <li class="nav-item">
          <a class="btn btn-primary" href="signup.php">ĐĂNG KÝ</a>
        </li>
        <li class="nav-item">
          <a class="btn btn-primary" href="login.php">ĐĂNG NHẬP</a>
        </li>
        <?php } ?>
      </ul>
    </div>
  </div>
</nav>

<section class="menu-section">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <ul class="nav nav-tabs justify-content-end">
          <li class="nav-item">
            <a class="nav-link" href="dashboard.php">TRANG CHỦ</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="my-profile.php">TÀI KHOẢN</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="pdf.php">TẢI LÊN ĐỀ TÀI</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="editpdf.php">CHỈNH SỬA ĐỀ TÀI</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="change-password.php">ĐỔI MẬT KHẨU</a>
          </li>
        </ul>
      </div>
    </div>
  </div>
</section>

<div class="container">
    <nav class="navbar navbar-expand-lg navbar-light bg-light justify-content-end">
        <a class="navbar-brand" href="#"></a>
        <!-- Thanh tìm kiếm -->
        <form class="form-inline my-2 my-lg-0" method="GET" action="search.php">
            <input class="form-control mr-sm-2" type="search" placeholder="Nhập từ khóa" aria-label="Search" name="keyword">
            <button class="btn btn-outline-success my-2 my-sm-0" type="submit">Tìm kiếm</button>
        </form>
    </nav>
</div>


