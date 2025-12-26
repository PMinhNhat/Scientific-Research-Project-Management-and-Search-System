<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0) { 
    header('location:index.php');
} else {
    // Số lượng đề tài
    $sql1 = "SELECT COUNT(*) AS total FROM files";
    $query1 = $dbh->prepare($sql1);
    $query1->execute();
    $results1 = $query1->fetch(PDO::FETCH_ASSOC);
    $totalProjects = $results1['total'];

    // Số lượng tài khoản sinh viên
    $sql2 = "SELECT COUNT(*) AS total FROM dulieu_sinhvien";
    $query2 = $dbh->prepare($sql2);
    $query2->execute();
    $results2 = $query2->fetch(PDO::FETCH_ASSOC);
    $totalAccounts = $results2['total'];
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Quản Lý và tìm kiếm đề tài nghiên cứu khoa học | ADMIN</title>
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
                    <h4 class="header-line">TRANG QUẢN LÝ</h4>
                </div>
            </div>
             
             <div class="row">
                 <div class="col-md-3 col-sm-3 col-xs-6">
                    <div class="alert alert-success back-widget-set text-center">
                        <i class="fa fa-book fa-5x"></i>
                        <h3><?php echo htmlentities($totalProjects);?></h3>
                        Số đề tài đã đăng
                    </div>
                </div>
                <div class="col-md-3 col-sm-3 col-xs-6">
                    <div class="alert alert-danger back-widget-set text-center">
                        <i class="fa fa-users fa-5x"></i>
                        <h3><?php echo htmlentities($totalAccounts);?></h3>
                        Số lượng tài khoản sinh viên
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
<?php } ?>
