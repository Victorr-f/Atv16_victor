<?php
$host = "sql306.infinityfree.com";
$user = "if0_41738275"; 
$pass = "yk4mMnyqTYRpQr";   
$db   = "if0_41738275_crud_php";  

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Erro na conexão: " . mysqli_connect_error());
}
?>