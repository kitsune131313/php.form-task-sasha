<?php
$originalText = $_GET['userText'];

$textLength = mb_strlen($originalText, 'UTF-8');

$resultArray = [
    'text' => $originalText,
    'length' => $textLength
];

header('Content-Type: application/json');
echo json_encode($resultArray, JSON_UNESCAPED_UNICODE);
?>