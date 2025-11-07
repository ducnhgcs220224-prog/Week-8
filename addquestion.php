<?php
// Tệp này phải include cả hai ở ngoài, vì nó cần DB connection
// ngay cả trong logic 'else'
include 'includes/DatabaseConnection.php';
include 'includes/DataBaseFunction.php';

if (isset($_POST['questiontext'])) {
    try {
        // Xử lý upload ảnh (giữ nguyên)
        $imageName = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $allowedTypes = ['image/png', 'image/jpg', 'image/jpeg'];
            $fileType = $_FILES['image']['type'];
            
            if (in_array($fileType, $allowedTypes)) {
                $imageName = $_FILES['image']['name'];
                $uploadPath = 'images/' . $imageName;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                    // Upload thành công
                } else {
                    throw new Exception('Failed to upload image');
                }
            } else {
                throw new Exception('Invalid image type');
            }
        }
        
        // Logic INSERT được đơn giản hóa
        insertQuestion($pdo, $_POST['questiontext'], $_POST['author'], $_POST['categories'], $imageName);
        
        header('Location: question.php');

    } catch (Exception $e) { // Dùng Exception chung để bắt cả lỗi PDO và lỗi upload
        $title = 'An error has occurred';
        $output = 'Error adding question: ' . $e->getMessage();
    }
} else {
    // Logic GET (hiển thị form) được đơn giản hóa
    $title = 'Add a new question';
    $authors = allAuthors($pdo); // Gọi hàm 
    $categories = allCategories($pdo); // Gọi hàm 
    
    ob_start();
    include 'templates/addquestion.html.php';
    $output = ob_get_clean();
}

include 'templates/layout.html.php';