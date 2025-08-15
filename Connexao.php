<?php

$servidor = "mysql.tmcdistribuicao.com.br";
$usuario = "tmcdistribuica";
$senha = "csf3091";
$dbname = "tmcdistribuica";

//Criar a conexao

$mysqli = new mysqli($servidor, $usuario, $senha, $dbname);

if($mysqli->error) {
	die("Falha ao conectar ao banco de dados: ".$mysqli->error);
}
?>