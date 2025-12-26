<?php
// Thêm thông tin cấu hình kết nối vào đây
$db_host = 'localhost:3307';
$db_name = 'sinhvien';
$db_user = 'root';
$db_pass = '';

try {
    // Khởi tạo kết nối PDO
    $dbh = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);

    // Thiết lập chế độ lỗi
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Xử lý nếu có lỗi kết nối
    die("Lỗi kết nối: " . $e->getMessage());
}

// Kiểm tra xem có tham số filename được truyền từ URL không
if(isset($_GET['filename'])) {
    $filename = $_GET['filename'];
    
    // Truy vấn cơ sở dữ liệu để lấy nội dung của tệp PDF dựa trên tên tệp
    $sql = "SELECT filedata FROM files WHERE filename = :filename";
    $stmt = $dbh->prepare($sql);
    $stmt->bindParam(':filename', $filename, PDO::PARAM_STR);
    $stmt->execute();
    $file = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Kiểm tra xem tệp có tồn tại không
    if($file) {
        // Thiết lập header để hiển thị PDF trong trình duyệt
        header('Content-type: application/pdf');
        
        // Hiển thị nội dung của tệp PDF
        echo $file['filedata'];
    } else {
        echo "Không tìm thấy tệp PDF.";
    }
} else {
    echo "Thiếu tham số filename.";
}
?>
