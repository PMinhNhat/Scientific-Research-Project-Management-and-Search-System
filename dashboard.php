<?php
session_start();
error_reporting(0);
include('includes/config.php');

if(strlen($_SESSION['login']) == 0) {   
    header('location:index.php');
    exit();
} else {

    
    $sid = $_SESSION['stdid'];

    // Truy vấn cơ sở dữ liệu để lấy tất cả các tệp PDF và thông tin
    $sql = "SELECT * FROM files";
    $stmt = $dbh->prepare($sql);
    $stmt->execute();
    $files = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<style>
    .current-page {
    font-weight: bold; /* Đặt font in đậm */
    color: blue; /* Thay đổi màu sắc */
}
.summary {
        display: none; /* Ẩn tóm tắt ban đầu */
    }

</style>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $(".toggle-summary").click(function() {
            $(this).siblings(".summary").toggle(); // Hiển thị hoặc ẩn tóm tắt khi click vào nút
        });
    });
</script>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Quản lý và tìm kiếm đề tài nghiên cứu khoa học | Trang chủ</title>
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
                <h4 class="header-line">TRANG CHỦ</h4>
            </div>

            <!-- Form chọn lĩnh vực -->
            <form method="post" action="theolv.php">
    <select name="MaLinhVuc" class="form-select" style="width: 100px; margin:left ">
        <option value="0"> Chọn Lĩnh Vực </option>
        <?php
        // Kết nối cơ sở dữ liệu và truy vấn để lấy danh sách các lĩnh vực
        include('includes/config.php');
        $sql = "SELECT MaLinhVuc, TenLinhVuc FROM linhvuc";
        $stmt = $dbh->prepare($sql);
        $stmt->execute();
        $linhvuc = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Hiển thị các lựa chọn lĩnh vực trong thẻ select
        foreach ($linhvuc as $lv) {
            $maLV = $lv['MaLinhVuc'];
            $tenLV = $lv['TenLinhVuc'];
            echo "<option value='$maLV'>$tenLV</option>";
        }
        ?>
    </select>
    <button type="submit" class="btn btn-primary">Chọn</button>
</form>

            <!-- Hiển thị và tải xuống tệp PDF từ cơ sở dữ liệu -->
            <br>
            <?php

            $limit = 15; // Số lượng items mỗi trang
            $page = isset($_GET['page']) ? $_GET['page'] : 1; // Trang hiện tại

            // Tính vị trí bắt đầu của items trên trang hiện tại
            $start = ($page - 1) * $limit;

            // Truy vấn để lấy dữ liệu từ cơ sở dữ liệu
            $sql = "SELECT * FROM files LIMIT $start, $limit";
            $stmt = $dbh->prepare($sql);
            $stmt->execute();
            $files = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Truy vấn để đếm số lượng items
            $total = $dbh->query("SELECT count(*) FROM files")->fetchColumn();
            $pages = ceil($total / $limit); // Tính tổng số trang

            // Hiển thị dữ liệu
            foreach($files as $file) {
                $filename = $file['filename'];
                $title = $file['title'];
                $author = $file['author'];
                $keywords = $file['keywords'];
                echo "<br>";
                echo "<div class='row' style='margin-top: 20px;'>";
                echo "<div class='col-md-10'>";
                echo "<a href='viewpdf.php?filename=$filename'><h4>$title</h4></a>";
                echo "<p><strong>Tác giả:</strong> $author</p>";
                echo "<p><strong>Từ khóa:</strong> $keywords</p>";
                echo "</div>";
                echo "<div class='col-md-6'>";
                echo "<div class='file'>";
                echo "<button class='toggle-summary'>Tóm Tắt</button>";
                echo "<p class='summary'>{$file['summary']}</p>";
                echo "</div>";
                echo "</div>";
                echo "</div>";
                echo "<br>";
                echo "<br>";
            }

            ?>
            
        </div>
        <?php 
        $current_page = isset($_GET['page']) ? $_GET['page'] : 1; // Lấy trang hiện tại từ tham số truy vấn
        for ($i = 1; $i <= $pages; $i++) {
            // Kiểm tra nếu trang hiện tại đúng bằng với $i, thêm một lớp hoặc kiểu CSS để biểu thị rằng đây là trang hiện tại
            $class = ($i == $current_page) ? 'current-page' : '';
            echo "<a href='?page=$i' class='$class' style='margin-left: 20px'>$i</a>";
            // Nếu không phải trang cuối cùng, hiển thị dấu phẩy phân cách
            if ($i < $pages) {
                echo ", ";
            }
        }
        ?>
    </div>
    
</div> 

<?php include('includes/footer.php');?>
<script src="assets/js/jquery-1.10.2.js"></script>
<script src="assets/js/bootstrap.js"></script>
<script src="assets/js/custom.js"></script>
</body>
</html>
