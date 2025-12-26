<?php
session_start();
error_reporting(0);
include('includes/config.php');

if(strlen($_SESSION['login']) == 0) {
    header('location:login.php');
    exit();
}

if(isset($_POST['update'])) {
    $fid = $_POST['fid']; // Lấy ID của tệp PDF từ form
    $title = $_POST['title']; // Lấy tiêu đề mới từ form
    $author = $_POST['author']; // Lấy tác giả mới từ form
    $keywords = $_POST['keywords']; // Lấy từ khóa mới từ form

    // Thực hiện truy vấn để cập nhật thông tin tệp PDF trong cơ sở dữ liệu
    $sql = "UPDATE files SET title = :title, author = :author, keywords = :keywords WHERE id = :fid";
    $stmt = $dbh->prepare($sql);
    $stmt->bindParam(':title', $title, PDO::PARAM_STR);
    $stmt->bindParam(':author', $author, PDO::PARAM_STR);
    $stmt->bindParam(':keywords', $keywords, PDO::PARAM_STR);
    $stmt->bindParam(':fid', $fid, PDO::PARAM_INT);
    $stmt->execute();

    // Chuyển hướng người dùng sau khi cập nhật thành công
    header('location:editfile.php');
    exit();
}
?>
