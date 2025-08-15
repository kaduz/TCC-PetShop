<?
session_start();
require("conexao.php");

	$id 	 = $_POST ['id'];
	$sql	 =  "DELETE FROM mercad_Pet where id='$id'";
	$result	 =  mysqli_query($conn, $sql);

		if($result == true){
			$_SESSION['excluir'] = "S";
			header("Location: ../Prod_TABLE.php");
			exit;
			
		}else{
		
			$_SESSION['excluir'] = "N";
			header("Location: ../Prod_TABLE.php");
			exit;
		}
?>