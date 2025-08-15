<?
session_start();

		require("conexao.php");

			$id              		= $_POST 	['id'];
			$nome_pet         	 	= $_POST 	['nome_pet'];
			$especie         	 	= $_POST 	['especie'];
			$raca   				= $_POST 	['raca'];
			$sexo   				= $_POST 	['sexo'];
			$idade   				= $_POST 	['idade'];
			$data   				= $_POST 	['data'];
			$id_clie   				= $_POST 	['id_clie'];
			
			$date = date_create_from_format('dd-mm-YYYY', $data);
			
			 

			$sql = "SELECT * FROM pet_cad";
			$res = mysqli_query($conn, $sql);
			$row  = mysqli_fetch_assoc($res);

			$sql = "INSERT INTO pet_cad (nome_pet,especie,raca,sexo,idade,data,id_clie)
			values ('$nome_pet','$especie','$raca','$sexo','$idade','$data','$id_clie')";
			//echo $sql;
			//exit;
			
			$result = mysqli_query($conn, $sql);

				if($result == true){

					$_SESSION['cadastrado'] = "S";
					
					header("Location: ../Table_pet.php");
					exit;

				}else{

					$_SESSION['cadastrado'] = "N";
	
					header("Location: ../Table_pet.php");
					exit;

				}

?>