<?php
session_start();
error_reporting(0);
include('includes/config.php');

// Kiểm tra nếu người dùng chưa đăng nhập, chuyển hướng về trang đăng nhập
// if($_SESSION['login']!=''){
 //   $_SESSION['login']='';
 {
    $sid = $_SESSION['stdid'];

    // Truy vấn cơ sở dữ liệu để lấy tất cả các tệp PDF và thông tin
    $sql = "SELECT * FROM files";
    $stmt = $dbh->prepare($sql);
    $stmt->execute();
    $files = $stmt->fetchAll(PDO::FETCH_ASSOC);

}

?>
<style>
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
    <title>Kết quả tìm kiếm</title>
    <!-- Chèn các tệp CSS và các tệp tùy chọn khác -->
    <link href="assets/css/bootstrap.css" rel="stylesheet" />
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
</head>
<body>

<?php include('includes/header.php'); ?>

<div class="container mt-5">
    <h2 class="mb-4">Kết quả tìm kiếm</h2>

    <?php
    // Xử lý tìm kiếm khi có từ khóa được nhập
    if(isset($_GET['keyword'])) {
        $keyword = $_GET['keyword'];
        include('includes/config.php');
        $sql = "SELECT * FROM files WHERE filename LIKE :keyword OR author LIKE :keyword OR title LIKE :keyword OR keywords LIKE :keyword";
        $stmt = $dbh->prepare($sql);
        $stmt->bindValue(':keyword', "%$keyword%", PDO::PARAM_STR);
        if ($stmt->execute()) {
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
            if(count($results) > 0) {
                foreach($results as $result) {
                    
                    $filename = $result['filename'];
                    $title = $result['title'];
                    $author = $result['author'];
                    $keywords = $result['keywords'];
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
                    echo "<p class='summary'>{$result['summary']}</p>";
                    echo "</div>";
                    echo "</div>";
                    echo "</div>";
                    echo "<br>";
                    echo "<br>";
                }
            
            } else {
                echo "<p>Không tìm thấy tài liệu nào.</p>";
            }
        } else {
            // Xử lý lỗi nếu có
            $errorInfo = $stmt->errorInfo();
            echo "Lỗi: " . $errorInfo[2];
        }
    }
    ?>
</div>

</body>
</html>
