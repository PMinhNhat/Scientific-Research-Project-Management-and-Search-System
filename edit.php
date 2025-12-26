<?php
session_start();
error_reporting(0);
include('includes/config.php');

if(strlen($_SESSION['login']) == 0)   {
    header('location:index.php');
    exit();
}

?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <title>Quản lý và tìm kiếm đề tài nghiên cứu khoa học | Chỉnh Sửa Tệp PDF</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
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
                <h4 class="header-line">Chỉnh Sửa Tệp PDF</h4>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                <div class="panel panel-info">
                    <div class="panel-heading">
                        Chỉnh Sửa Thông Tin Tệp PDF
                    </div>
                    <div class="panel-body">
                        <form role="form" method="post" action="update.php">
                            <!-- Trường ẩn để lưu ID của tệp PDF -->
                            <input type="hidden" name="fid" value="<?php echo $fid; ?>">
                            <div class="form-group">
                                <label>Tên Đề Tài</label>
                                <input class="form-control" type="text" name="title" value="<?php echo $title; ?>" required />
                            </div>
                            <div class="form-group">
                                <label>Tác Giả</label>
                                <input class="form-control" type="text" name="author" value="<?php echo $author; ?>" required />
                            </div>
                            <div class="form-group">
                                <label>Từ Khóa</label>
                                <input class="form-control" type="text" name="keywords" value="<?php echo $keywords; ?>" required />
                            </div>
                            <button type="submit" name="update" class="btn btn-info">Cập Nhật</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('includes/footer.php');?>
<script src="assets/js/jquery-1.10.2.js"></script>
<script src="assets/js/bootstrap.js"></script>
<script src="assets/js/custom.js"></script>
</body>
</html>
