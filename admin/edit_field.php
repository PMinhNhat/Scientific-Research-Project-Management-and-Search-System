<?php
session_start();
error_reporting(0);
include('includes/config.php');

if(strlen($_SESSION['alogin'])==0)
{   
    header('location:index.php');
}

if(isset($_POST['submit'])) {
    $field_name = $_POST['field_name'];
    $field_id = $_POST['field_id'];
    
    // Kiểm tra tính hợp lệ của dữ liệu
    if(!empty($field_name)) {
        // Cập nhật thông tin lĩnh vực trong cơ sở dữ liệu
        $sql = "UPDATE linhvuc SET TenLinhVuc = :field_name WHERE MaLinhVuc = :field_id";
        $stmt = $dbh->prepare($sql);
        $stmt->bindParam(':field_name', $field_name, PDO::PARAM_STR);
        $stmt->bindParam(':field_id', $field_id, PDO::PARAM_INT);
        $stmt->execute();

        // Hiển thị thông báo thành công
        echo "Cập nhật thông tin lĩnh vực thành công!";
    } else {
        // Hiển thị thông báo lỗi nếu tên lĩnh vực trống
        echo "Vui lòng nhập tên lĩnh vực.";
    }
}

// Lấy thông tin lĩnh vực từ cơ sở dữ liệu
$field_id = $_GET['id'];
$sql = "SELECT * FROM linhvuc WHERE MaLinhVuc = :field_id";
$stmt = $dbh->prepare($sql);
$stmt->bindParam(':field_id', $field_id, PDO::PARAM_INT);
$stmt->execute();
$field_info = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Quản lý và tìm kiếm đề tài nghiên cứu | Chỉnh sửa lĩnh vực</title>
    <!-- BOOTSTRAP CORE STYLE  -->
    <link href="assets/css/bootstrap.css" rel="stylesheet" />
    <!-- FONT AWESOME STYLE  -->
    <link href="assets/css/font-awesome.css" rel="stylesheet" />
    <!-- CUSTOM STYLE  -->
    <link href="assets/css/style.css" rel="stylesheet" />
    <!-- GOOGLE FONT -->
    <link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css' />
</head>
<body>
<?php include('includes/header.php'); ?>
<body>
    <h2>Chỉnh Sửa Lĩnh Vực</h2>
    <form method="post">
        <input type="hidden" name="field_id" value="<?php echo $field_info['MaLinhVuc']; ?>">
        <label for="field_name">Tên Lĩnh Vực:</label>
        <input type="text" id="field_name" name="field_name" value="<?php echo $field_info['TenLinhVuc']; ?>">
        <button type="submit" name="submit">Lưu</button>
    </form>
</body>
</html>
