<?
session_start();
require("conexao.php");

	$id 	 = $_POST ['id'];
	$sql	 =  "DELETE FROM client_cad where id='$id'";
	$result	 =  mysqli_query($conn, $sql);

		if($result == true){
			$_SESSION['excluir'] = "S";
			header("Location: ../Clie_TABLE.php");
			exit;
			
		}else{
		
			$_SESSION['excluir'] = "N";
			header("Location: ../Clie_TABLE.php");
			exit;
		}
		
	
?>