<?php
session_start();
error_reporting(0);
include('includes/config.php');

// Kiểm tra nếu người dùng chưa đăng nhập, chuyển hướng về trang đăng nhập
//if($_SESSION['login']!=''){
//    $_SESSION['login']='';

if(isset($_POST['MaLinhVuc'])) {
    // Lấy mã lĩnh vực đã chọn
    $malinhvuc = $_POST['MaLinhVuc'];

    // Thực hiện truy vấn dựa trên mã lĩnh vực đã chọn
    $sql = "SELECT * FROM files WHERE MaLinhVuc = :MaLinhVuc";
    $stmt = $dbh->prepare($sql);
    $stmt->bindParam(':MaLinhVuc', $malinhvuc, PDO::PARAM_INT);
    $stmt->execute();
    $files = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
<html>
<head>
    <title>Sắp xếp các file PDF theo lĩnh vực</title>
    <!-- Chèn các tệp CSS và các tệp tùy chọn khác -->
    <link href="assets/css/bootstrap.css" rel="stylesheet" />
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
</head>
<body>

<?php include('includes/header.php'); ?>

<div class="content-wrapper">
    <div class="container">
        <div class="row pad-botm">

<?php

        $limit = 15; // Số lượng items mỗi trang
        $page = isset($_GET['page']) ? $_GET['page'] : 1; // Trang hiện tại

        // Lấy mã lĩnh vực được chọn từ form
        $malinhvuc = isset($_POST['MaLinhVuc']) ? $_POST['MaLinhVuc'] : (isset($_GET['MaLinhVuc']) ? $_GET['MaLinhVuc'] : null);

        // Tính vị trí bắt đầu của items trên trang hiện tại
        $start = ($page - 1) * $limit;

        // Truy vấn để lấy dữ liệu từ cơ sở dữ liệu chỉ từ lĩnh vực đã chọn
        $sql = "SELECT * FROM files WHERE MaLinhVuc = :MaLinhVuc LIMIT $start, $limit";
        $stmt = $dbh->prepare($sql);
        $stmt->bindParam(':MaLinhVuc', $malinhvuc, PDO::PARAM_INT);
        $stmt->execute();
        $files = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Truy vấn để đếm số lượng items chỉ từ lĩnh vực đã chọn
        $total = $dbh->prepare("SELECT count(*) FROM files WHERE MaLinhVuc = :MaLinhVuc");
        $total->bindParam(':MaLinhVuc', $malinhvuc, PDO::PARAM_INT);
        $total->execute();
        $totalFiles = $total->fetchColumn();
        $pages = ceil($totalFiles / $limit); // Tính tổng số trang

// Kiểm tra nếu có dữ liệu được gửi từ form

    // Hiển thị kết quả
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