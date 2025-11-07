<?php
try{
    include 'includes/DatabaseConnection.php';
    include 'includes/DataBaseFunction.php'; 

    $questions = allQuestions($pdo); 
    $title = 'Question List';
    $totalQuestions = totalQuestions($pdo); 

    ob_start();
    include 'templates/question.html.php';
    $output = ob_get_clean();

} catch(PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Database error: ' . $e->getMessage();
}

include 'templates/layout.html.php';