<?php
require "comumMysqli.php";

	function get_razao($link , $term){

		$query = "SELECT nome FROM associado where nome like '%".$term."%' ORDER BY nome ASC LIMIT 7 ";
		$result = mysqli_query($link, $query);	
		$data = mysqli_fetch_all($result,MYSQLI_ASSOC);
		return $data;	
	}

	if (isset($_GET['term'])) {
		$getNome = get_razao($link, $_GET['term']);
		$nomeLista = array();
		foreach($getNome as $nome){
			$nomeLista[] = $nome['nome'];
		}

		echo json_encode($nomeLista);

	}

?>

<?php
require "comumMysqli.php";

	function retorna($nome, $link){

		$result_user = "SELECT * FROM associado WHERE nome = '$nome' LIMIT 1";
		$resultado_user = mysqli_query($link, $result_user);

		if($resultado_user->num_rows){
			$row_user = mysqli_fetch_assoc($resultado_user);
			$valores['cpf'] = $row_user['cpf'];
			$valores['vinculo_servidor'] = $row_user['vinculo_servidor'];
	
		}else{
			$valores['cpf'] = 'Usuario não encontrado';
		}
		
		return json_encode($valores);
	}

	if(isset($_GET['nome'])){
		echo retorna($_GET['nome'], $link);
	}
	
?>
