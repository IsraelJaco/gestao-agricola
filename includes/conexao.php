<?php

$host = "localhost";
$user = "root";
$pass = "";
$db = "gestao_agricola";

$conn = mysqli_connect($host, $user, $pass, $db);

if(!$conn){
    die("Erro na conexão");
}

?>