<?php

//dados do servidor

$host = 'localhost';//ou 127.0.0.1
$dbname = 'abmes';
$username = 'root';
$password = '';

//cria conexão com banco de dados

try{
$pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);

//define o modo de erro do PDO para exceção

 $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

 //echo "conexão realizda com sucesso";
} catch(PDOException $e){
    echo"erro de conexão: " . $e.getmessage();
}


?>
