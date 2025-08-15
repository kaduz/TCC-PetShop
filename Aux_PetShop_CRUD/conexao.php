<?php

$servidor = "mysql.tmcdistribuicao.com.br";
$usuario = "tmcdistribuica";
$senha = "csf3091";
$dbname = "tmcdistribuica";

//Criar a conexao
$conn = mysqli_connect($servidor, $usuario, $senha, $dbname);



/*$host = "mysql.tmcdistribuicao.com.br";
$user = "tmcdistribuica";
$pass = "csf3091";
$dbname = "tmcdistribuica";
$port = 3306;

//Conexao com a porta
//$conn = new PDO("mysql:host=$host;port=$port;dbname=".$dbname, $user, $pass);

//Conexao sem a porta
$conn = new PDO("mysql:host=$host;dbname=".$dbname, $user, $pass);
*/
?>
