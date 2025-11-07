<?php

function query($pdo, $sql, $parameters = []) {
    $query = $pdo->prepare($sql);
    $query->execute($parameters);
    return $query;
}


function totalQuestions($pdo) {
    $query = query($pdo, 'SELECT COUNT(*) FROM coursework_table');
    $row = $query->fetch();
    return $row[0];
}


function allQuestions($pdo) {
    $sql = 'SELECT coursework_table.id, questiontext, name, email, image, categoryName FROM coursework_table
            INNER JOIN author ON authorid = author.id
            INNER JOIN category ON categoryid = category.id';
    $questions = query($pdo, $sql);
    return $questions->fetchAll(PDO::FETCH_ASSOC);
}


function allAuthors($pdo) {
    $authors = query($pdo, 'SELECT * FROM author');
    return $authors->fetchAll(PDO::FETCH_ASSOC);
}


function allCategories($pdo) {
    $categories = query($pdo, 'SELECT * FROM category');
    return $categories->fetchAll(PDO::FETCH_ASSOC);
}

function getQuestion($pdo, $id) {
    $parameters = [':id' => $id];
    $sql = 'SELECT * FROM coursework_table WHERE id = :id';
    $query = query($pdo, $sql, $parameters);
    return $query->fetch(PDO::FETCH_ASSOC);
}


function insertQuestion($pdo, $text, $authorId, $categoryId, $imageName) {
    $sql = 'INSERT INTO coursework_table SET
            questiontext= :questiontext,
            questiondate= CURDATE(),
            authorid = :authorid,
            categoryid = :categoryid,
            image= :image';
            
    $parameters = [
        ':questiontext' => $text,
        ':authorid' => $authorId,
        ':categoryid' => $categoryId,
        ':image' => $imageName
    ];
    
    query($pdo, $sql, $parameters);
}


function updateQuestion($pdo, $id, $text) {
    $sql = 'UPDATE coursework_table SET questiontext = :questiontext WHERE id = :id';
    
    $parameters = [
        ':questiontext' => $text,
        ':id' => $id
    ];
    
    query($pdo, $sql, $parameters);
}


function deleteQuestion($pdo, $id) {
    $sql = 'DELETE FROM coursework_table WHERE id = :id';
    $parameters = [':id' => $id];
    query($pdo, $sql, $parameters);
}