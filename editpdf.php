<?php
session_start();
error_reporting(0);
include('includes/config.php');

if(strlen($_SESSION['login']) == 0) {
    header('location:login.php');
    exit();
}

    if(isset($_GET['delete'])) {
        $id = $_GET['delete'];
        // Xóa tệp PDF khỏi cơ sở dữ liệu chỉ khi uploaded_by là ID của người dùng hiện tại
        $sql = "DELETE FROM files WHERE id = :id AND uploaded_by = :uploaded_by";
        $stmt = $dbh->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':uploaded_by', $_SESSION['stdid'], PDO::PARAM_INT);
        $stmt->execute();
        echo "Xóa tệp PDF thành công!";
    }
else {
    // Truy vấn cơ sở dữ liệu để lấy chỉ những tệp PDF mà tài khoản đã tải lên
    $uploaded_by = $_SESSION['stdid'];
    $sql = "SELECT * FROM files WHERE uploaded_by = :uploaded_by";
    $stmt = $dbh->prepare($sql);
    $stmt->bindParam(':uploaded_by', $uploaded_by, PDO::PARAM_STR); // Sử dụng ID của người dùng hiện tại
    $stmt->execute();
    $files = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <title>Quản lý và tìm kiếm đề tài nghiên cứu khoa học | Sửa/Xóa Tệp PDF</title>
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
                    <h4 class="header-line">Sửa/Xóa Đề Tài</h4>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <!-- Hiển thị danh sách các tệp PDF từ cơ sở dữ liệu -->
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Tên Tệp PDF</th>
                                <th>Tên Đề Tài</th>
                                <th>Tác Giả</th>
                                <th>Từ Khóa</th>
                                <th>Sửa</th>
                                <th>Xóa</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            

                            // Hiển thị danh sách các tệp PDF và thông tin chỉ những tệp mà tài khoản đã tải lên
                            foreach($files as $file) {
                                // Hiển thị thông tin về tệp PDF
                                $fid = $file['id'];
                                $filename = $file['filename'];
                                $title = $file['title'];
                                $author = $file['author'];
                                $keywords = $file['keywords'];

                                echo "<tr>";
                                echo "<td>$fid</td>";
                                echo "<td>$filename</td>";
                                echo "<td>$title</td>";
                                echo "<td>$author</td>";
                                echo "<td>$keywords</td>";
                                echo "<td> <a href='edit.php' class='btn btn-danger'>Sửa bài</a></td>";
                                echo "<td> <a href='?delete=$fid' class='btn btn-danger'>Gỡ bài</a></td>";
                                echo "</tr>";
                            }
                            ?>
                        </tbody>
                    </table>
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
