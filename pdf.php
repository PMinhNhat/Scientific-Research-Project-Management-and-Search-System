<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include('includes/config.php');

if(strlen($_SESSION['login']) == 0)   {
    header('location:login.php');
    exit();
} else {

    // Kiểm tra xem người dùng đã gửi form upload hay chưa
    $uploaded_by = $_SESSION['stdid']; 
    if(isset($_POST['upload'])) {
        // Kiểm tra xem tệp đã được chọn chưa
        if(isset($_FILES['pdf']['name']) && $_FILES['pdf']['size'] > 0) {
            // Lấy thông tin tệp PDF được tải lên
            $pdf_name = $_FILES['pdf']['name'];
            $pdf_tmp = $_FILES['pdf']['tmp_name'];
            $pdf_content = file_get_contents($pdf_tmp); 
            
            // Lấy dữ liệu từ các trường nhập liệu
            $field_id = $_POST['field']; 
            $title = $_POST['title'];
            $author = $_POST['author'];
            $keywords = $_POST['keywords'];
            $summary = $_POST['summary'];

            // Thêm dữ liệu vào cơ sở dữ liệu, bao gồm thông tin về tài khoản đã tải lên
            $sql = "INSERT INTO files (filename, filedata, title, author, keywords, summary, uploaded_by, MaLinhVuc) 
                    VALUES (:filename, :filedata, :title, :author, :keywords, :summary, :uploaded_by, :MaLinhVuc)";
            $stmt = $dbh->prepare($sql);
            $stmt->bindParam(':filename', $pdf_name, PDO::PARAM_STR);
            $stmt->bindParam(':filedata', $pdf_content, PDO::PARAM_LOB);
            $stmt->bindParam(':title', $title, PDO::PARAM_STR);
            $stmt->bindParam(':author', $author, PDO::PARAM_STR);
            $stmt->bindParam(':keywords', $keywords, PDO::PARAM_STR);
            $stmt->bindParam(':summary', $summary, PDO::PARAM_STR);
            $stmt->bindParam(':uploaded_by', $uploaded_by, PDO::PARAM_STR);
            $stmt->bindParam(':MaLinhVuc', $field_id, PDO::PARAM_INT);
            $stmt->execute();

            
            echo "Tải lên tệp PDF thành công!";
        } else {
            echo "Vui lòng chọn tệp PDF để tải lên.";
        }
    }
}
?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <title>Danh mục các đề tài</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="assets/css/bootstrap.css" rel="stylesheet" />
    <link href="assets/css/font-awesome.css" rel="stylesheet" /> 
    <link href="assets/css/style.css" rel="stylesheet" /> 
    <link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css' />
</head>
<body>
<?php include('includes/header.php');?>
<a href="dashboard.php">Quay lại trang chủ</a>
    <!-- Form để tải lên tệp PDF -->
    <form style="width: 500px; margin:auto " method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="pdf">Tệp PDF</label>
            <input type="file" class="form-control" id="pdf" name="pdf" accept=".pdf">
        </div>
        <div class="mb-3">
            <label for="title">Tên đề tài</label>
            <input type="text" class="form-control" id="title" name="title">
        </div>
        <div class="mb-3">
            <label for="author">Tác giả</label>
            <input type="text" class="form-control" id="author" name="author">
        </div>
        <div class="mb-3">
            <label for="keywords">Từ khóa</label>
            <textarea class="form-control" id="keywords" name="keywords"></textarea>
        </div>
        <div class="mb-3">
        <label for="summary">Tóm Tắt</label>
        <textarea class="form-control" id="summary" name="summary"></textarea>
        </div>
        <div>
        <input type="hidden" name="uploaded_by" value="<?php echo $_SESSION['stdid']; ?>">
        </div>
       <div class="mb-3">
    <label for="field">Lĩnh vực</label>
    <select class="form-control" id="field" name="field">

    

        <?php
        // Truy vấn cơ sở dữ liệu để lấy danh sách các lĩnh vực
        $sql = "SELECT * FROM linhvuc";
        $stmt = $dbh->prepare($sql);
        $stmt->execute();
        $fields = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Hiển thị các lĩnh vực trong trường select
        foreach ($fields as $field) {
            $field_id = $field['MaLinhVuc'];
            $field_name = $field['TenLinhVuc'];
            echo "<option value='$field_id'>$field_name</option>";
        }
        ?>
    </select>
</div> 

        <button type="submit" class="btn btn-primary" name="upload">Tải lên</button>
    </form>

    <hr>

    
</body>
</html>