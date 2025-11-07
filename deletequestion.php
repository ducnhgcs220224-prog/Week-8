<?php
try {
    include 'includes/DatabaseConnection.php';
    include 'includes/DatabaseFunctions.php'; // Nạp thư viện hàm

    // Logic DELETE được đơn giản hóa
    deleteQuestion($pdo, $_POST['id']); // Gọi hàm

    header('Location: question.php');

} catch(PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Unable to connect to delete question: ' . $e->getMessage();
    
    // Vẫn nên include layout để hiển thị lỗi
    include 'templates/layout.html.php'; 
}