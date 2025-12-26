<?php
session_start();
error_reporting(0);
include('includes/config.php');

if(strlen($_SESSION['alogin']) == 0) {
    header('location:index.php');
} 
// Xử lý hành động xóa lĩnh vực nếu có yêu cầu từ phía người dùng
if(isset($_GET['delete'])) {
    $delete_field_id = $_GET['delete'];
    // Kiểm tra tính hợp lệ của dữ liệu
    if(!empty($delete_field_id)) {
        // Xóa lĩnh vực từ cơ sở dữ liệu
        $sql = "DELETE FROM linhvuc WHERE MaLinhVuc = :delete_field_id";
        $stmt = $dbh->prepare($sql);
        $stmt->bindParam(':delete_field_id', $delete_field_id, PDO::PARAM_INT);
        $stmt->execute();
        // Hiển thị thông báo thành công
        echo "Xóa lĩnh vực thành công!";
    } else {
        // Hiển thị thông báo lỗi nếu mã lĩnh vực cần xóa trống
        echo "Vui lòng nhập mã lĩnh vực cần xóa.";
    }
}
$sql = "SELECT * FROM linhvuc";
$stmt = $dbh->prepare($sql);
$stmt->execute();
$fields = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<style>
    .btn-group {
    margin-top: -5px;
}

/* Đảm bảo nút lệnh nằm ở phía bên phải của mỗi mục */
.float-right {
    float: right;
    margin-left: 5px;
}
</style>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Quản lsy và tìm kiếm đề tài nghiên cứu khoa học | Quản Lý PDF</title>
    <link href="assets/css/bootstrap.css" rel="stylesheet" />
    <link href="assets/css/font-awesome.css" rel="stylesheet" />
    <link href="assets/js/dataTables/dataTables.bootstrap.css" rel="stylesheet" />
    <link href="assets/css/style.css" rel="stylesheet" />
    <link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css' />
</head>
<?php include('includes/header.php'); ?>
<!-- Danh sách lĩnh vực -->
<div class="panel panel-default">
    <div class="panel-heading">Danh Sách Lĩnh Vực</div>
    <div class="panel-body">
        <ul class="list-group">
            <?php foreach($fields as $field) { ?>
                <li class="list-group-item">
                    
                    <strong>Mã lĩnh vực:<?php echo $field['MaLinhVuc']; ?></strong>
                    <br><?php echo $field['TenLinhVuc']; ?>
                    
                    <div class="btn-group float-right" role="group">
                        <!-- Nút lệnh sửa -->
                        <a href="edit_field.php?id=<?php echo $field['MaLinhVuc']; ?>" class="btn btn-warning btn-sm">Sửa</a>
                        <!-- Nút lệnh xóa -->
                        <a href="?delete=<?php echo $field['MaLinhVuc']; ?>" class="btn btn-danger btn-sm">Xóa</a>
                    </div>
                </li>
            <?php } ?>
            <li class="list-group-item">
                <div class="btn-group float-center" role="group">
                    <a href="add-field.php" class="btn btn-primary btn-sm">Thêm Lĩnh Vực</a>
                </div>
            </li>
        </ul>
    </div>
</div>
<div id="message">
        <?php 
        if(isset($message)) {
            echo $message;
        }
        ?>
    </div>
<?php include('includes/footer.php');?>
<script src="assets/js/jquery-1.10.2.js"></script>
<script src="assets/js/bootstrap.js"></script>
<script src="assets/js/dataTables/jquery.dataTables.js"></script>
<script src="assets/js/dataTables/dataTables.bootstrap.js"></script>
<script src="assets/js/custom.js"></script>
</body>
</html>