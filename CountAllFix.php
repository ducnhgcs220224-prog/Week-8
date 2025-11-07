<?php
include 'includes/DatabaseConnection.php';

// SỬA Ở ĐÂY: Thêm $pdo vào trong ngoặc đơn
// để hàm "nhận" biến $pdo mà bạn truyền vào [cite: 952]
function totalQuestions($pdo): mixed{ 
    $query = $pdo->prepare('SELECT COUNT(*) FROM coursework_table');
    $query->execute();
    $row = $query->fetch();
    return $row[0];
}

// Dòng này của bạn đã đúng, nó "truyền" $pdo vào hàm
echo totalQuestions($pdo); // 
?>