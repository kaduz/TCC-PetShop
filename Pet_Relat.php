<?php
if(isset($_POST["user_id"])){
	include_once "conexao.php";
	
	$resultado = '';
	
	$query_user = "SELECT * FROM pet_cad WHERE id = '" . $_POST["user_id"] . "' LIMIT 1";
	$resultado_user = mysqli_query($conn, $query_user);
	$row_user = mysqli_fetch_assoc($resultado_user);
	
	$resultado .= '<dl class="row">';
	
	$resultado .= '<dt class="col-sm-3">ID</dt>';
	$resultado .= '<dd class="col-sm-9">'.$row_user['id'].'</dd>';
	
	$resultado .= '<dt class="col-sm-3">Nome do Pet</dt>';
	$resultado .= '<dd class="col-sm-9">'.$row_user['nome'].'</dd>';
	
	$resultado .= '<dt class="col-sm-3">Especie</dt>';
	$resultado .= '<dd class="col-sm-9">'.$row_user['especie'].'</dd>';
		
	$resultado .= '</dl>';
	
	echo $resultado;
}