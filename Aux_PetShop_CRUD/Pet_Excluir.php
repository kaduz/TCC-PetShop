<?
session_start();
require("conexao.php");

	$id 	 = $_POST ['id'];
	$sql	 =  "DELETE FROM pet_cad where id='$id'";
	$result	 =  mysqli_query($conn, $sql);

		if($result == true){
			$_SESSION['excluir'] = "S";
			header("Location: ../Pet_TABLE.php");
			exit;
			
		}else{
		
			$_SESSION['excluir'] = "N";
			header("Location: ../Pet_TABLE.php");
			exit;
		}
?>