<?php
session_start();
error_reporting(0);
include('includes/config.php');

if(strlen($_SESSION['alogin']) == 0) {   
    header('location:index.php');
} else { 

    // Xử lý hành động xóa tài khoản nếu có yêu cầu từ phía người dùng
    if(isset($_GET['delete'])) {
        $delete_id = $_GET['delete'];
        // Kiểm tra tính hợp lệ của dữ liệu
        if(!empty($delete_id)) {
            // Xóa tài khoản từ cơ sở dữ liệu
            $sql = "DELETE FROM dulieu_sinhvien WHERE id=:delete_id";
            $query = $dbh->prepare($sql);
            $query->bindParam(':delete_id', $delete_id, PDO::PARAM_STR);
            $query->execute();
            // Hiển thị thông báo thành công
            echo "Xóa tài khoản thành công!";
        } else {
            // Hiển thị thông báo lỗi nếu id tài khoản cần xóa trống
            echo "Vui lòng nhập id tài khoản cần xóa.";
        }
    }

    ?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Quản lý và tìm kiếm đề tài nghiên cứu | Quản lý tài khoản</title>
    <!-- BOOTSTRAP CORE STYLE  -->
    <link href="assets/css/bootstrap.css" rel="stylesheet" />
    <!-- FONT AWESOME STYLE  -->
    <link href="assets/css/font-awesome.css" rel="stylesheet" />
    <!-- DATATABLE STYLE  -->
    <link href="assets/js/dataTables/dataTables.bootstrap.css" rel="stylesheet" />
    <!-- CUSTOM STYLE  -->
    <link href="assets/css/style.css" rel="stylesheet" />
    <!-- GOOGLE FONT -->
    <link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css' />

</head>
<?php include('includes/header.php'); ?>
<!-- MENU SECTION END-->
<div class="content-wrapper">
    <div class="container">
        <div class="row pad-botm">
            <div class="col-md-12">
                <h4 class="header-line">Quản lý tài khoản</h4>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <!-- Advanced Tables -->
                <div class="panel panel-default">
                    <div class="panel-heading">Tài khoản</div>
                    <div class="panel-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Mã tài khoản</th>
                                        <th>Tên người dùng</th>
                                        <th>Email</th>
                                        <th>SĐT</th>
                                        <th>Ngày đăng kí</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $sql = "SELECT * from dulieu_sinhvien";
                                    $query = $dbh->prepare($sql);
                                    $query->execute();
                                    $results = $query->fetchAll(PDO::FETCH_OBJ);
                                    $cnt = 1;
                                    if($query->rowCount() > 0) {
                                        foreach($results as $result) { ?>                                      
                                            <tr class="odd gradeX">
                                                <td class="center"><?php echo htmlentities($cnt);?></td>
                                                <td class="center"><?php echo htmlentities($result->StudentId);?></td>
                                                <td class="center"><?php echo htmlentities($result->FullName);?></td>
                                                <td class="center"><?php echo htmlentities($result->EmailId);?></td>
                                                <td class="center"><?php echo htmlentities($result->MobileNumber);?></td>
                                                <td class="center"><?php echo htmlentities($result->RegDate);?></td>
                                                <td class="center">
                                                    <a href="edit_student.php?id=<?php echo htmlentities($result->id);?>" class="btn btn-primary btn-xs">Sửa</a> 
                                                    <a href="?delete=<?php echo htmlentities($result->id);?>" onclick="return confirm('Bạn có muốn xóa tài khoản này?');" class="btn btn-danger btn-xs">Xóa</a>
                                                </td>
                                            </tr>
                                            <?php $cnt = $cnt+1;
                                        }
                                    } ?>                                      
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!--End Advanced Tables -->
            </div>
        </div>
    </div>
</div>
<!-- CONTENT-WRAPPER SECTION END-->
<?php include('includes/footer.php');?>
<!-- FOOTER SECTION END-->
<!-- JAVASCRIPT FILES PLACED AT THE BOTTOM TO REDUCE THE LOADING TIME  -->
<!-- CORE JQUERY  -->
<script src="assets/js/jquery-1.10.2.js"></script>
<!-- BOOTSTRAP SCRIPTS  -->
<script src="assets/js/bootstrap.js"></script>
<!-- DATATABLE SCRIPTS  -->
<script src="assets/js/dataTables/jquery.dataTables.js"></script>
<script src="assets/js/dataTables/dataTables.bootstrap.js"></script>
<!-- CUSTOM SCRIPTS  -->
<script src="assets/js/custom.js"></script>
</body>
</html>
<?php } ?>
