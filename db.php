<?php
$host = 'localhost';
$user = 'root';
$pass = 'root';
$db   = 'cinema_db';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}
session_start();

function getEstrelas($qtd) {
    $cheias = str_repeat("★", $qtd);
    $vazias = str_repeat("☆", 5 - $qtd);
    return "<span class='estrelas'>{$cheias}{$vazias}</span>";
}
?>