<?php
include 'includes/DatabaseConnection.php';
include 'includes/DatabaseFunctions.php'; // Nạp thư viện hàm

try {
    if (isset($_POST['questiontext'])) {
        // Logic UPDATE được đơn giản hóa
        updateQuestion($pdo, $_POST['questionid'], $_POST['questiontext']);
        header('Location: question.php');

    } else {
        // Logic GET (lấy câu hỏi) được đơn giản hóa
        $question = getQuestion($pdo, $_GET['id']); // Gọi hàm 
        $title = 'Edit Question';

        ob_start();
        include 'templates/editquestion.html.php';
        $output = ob_get_clean();
    }
} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Error editing question: ' . $e->getMessage();
}

include 'templates/layout.html.php';