<?php
session_start();
error_reporting(0);
include('includes/config.php');

if(strlen($_SESSION['alogin']) == 0) {   
    header('location:index.php');
}

if(isset($_POST['submit'])) {
    $field_name = $_POST['field_name'];
    $field_id = $_POST['field_id'];

    // Kiểm tra tính hợp lệ của dữ liệu
    if(!empty($field_name) && !empty($field_id)) {
        // Kiểm tra xem lĩnh vực đã tồn tại hay chưa
        $check_sql = "SELECT COUNT(*) AS count FROM linhvuc WHERE MaLinhVuc = :field_id";
        $check_stmt = $dbh->prepare($check_sql);
        $check_stmt->bindParam(':field_id', $field_id, PDO::PARAM_INT);
        $check_stmt->execute();
        $result = $check_stmt->fetch(PDO::FETCH_ASSOC);

        if($result['count'] > 0) {
            // Hiển thị thông báo lỗi nếu lĩnh vực đã tồn tại
            echo "Lĩnh vực đã tồn tại. Vui lòng chọn mã lĩnh vực khác.";
        } else {
            // Thêm lĩnh vực mới vào cơ sở dữ liệu
            $sql = "INSERT INTO linhvuc (MaLinhVuc, TenLinhVuc) VALUES (:field_id, :field_name)";
            $stmt = $dbh->prepare($sql);
            $stmt->bindParam(':field_name', $field_name, PDO::PARAM_STR);
            $stmt->bindParam(':field_id', $field_id, PDO::PARAM_INT);
            $stmt->execute();

            // Hiển thị thông báo thành công
            echo "Thêm lĩnh vực mới thành công!";
            header('location:list-field.php');
            exit();
        }
    } else {
        // Hiển thị thông báo lỗi nếu tên lĩnh vực hoặc mã lĩnh vực trống
        echo "Vui lòng nhập đầy đủ thông tin lĩnh vực.";
    }
} 

$sql = "SELECT * FROM linhvuc";
$stmt = $dbh->prepare($sql);
$stmt->execute();
$fields = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <meta name="description" content="" />
    <title>Ouản Lý và tìm kiếm đề tài nghiên cứu khoa học | Thêm Lĩnh Vực</title>
    <link href="assets/css/bootstrap.css" rel="stylesheet" />
    <link href="assets/css/font-awesome.css" rel="stylesheet" />
    <link href="assets/css/style.css" rel="stylesheet" />
    <link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css' />
</head>
<body>
    <?php include('includes/header.php');?>
    <div class="content-wrapper">
        <div class="container">
            <div class="row pad-botm">
                <div class="col-md-12">
                    <h4 class="header-line">Thêm Lĩnh Vực</h4>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                    <div class="panel panel-info">
                        <div class="panel-heading">---</div>
                        <div class="panel-body">
                            <!-- Form thêm lĩnh vực -->
                            <form method="post" role="form">
                                <div class="form-group">
                                    <label>Tên lĩnh vực</label>
                                    <input class="form-control" type="text" name="field_name" autocomplete="off" pattern="[^\d]+" title="Tên lĩnh vực không được chứa số" required />
                                </div>
                                <div class="form-group">
                                    <label>Mã lĩnh vực</label>
                                    <input class="form-control" type="text" name="field_id" autocomplete="off" pattern="[0-9]+" title="Mã lĩnh vực chỉ được chứa số" required />
                                </div>
                                <button type="submit" name="submit" class="btn btn-info">Thêm Lĩnh Vực</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <br><br><br><br>
            <?php include('includes/footer.php');?>
            <script src="assets/js/jquery-1.10.2.js"></script>
            <script src="assets/js/bootstrap.js"></script>
            <script src="assets/js/custom.js"></script>
        </div>
    </div>
</body>
</html>
