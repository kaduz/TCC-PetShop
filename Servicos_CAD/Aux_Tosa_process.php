<?

session_start();

		require("conexao.php");

			$id              		= $_POST 	['id'];
			$especie         	 	= $_POST 	['especie'];
			$raca    	 			= $_POST 	['raca'];
			$id_clie_cpf   			= $_POST 	['id_clie_cpf'];
			$id_clie   				= $_POST 	['id_clie'];
			$id_telefone    	    = $_POST 	['id_telefone'];
			$observacao      	 	= $_POST 	['observacao'];
			$tipo   				= $_POST 	['tipo'];
			$qntd   				= $_POST 	['qntd'];
			
			$date = date_create_from_format('dd-mm-YYYY', $data);

			$sql = "SELECT * FROM pet_TOSA";
			$res = mysqli_query($conn, $sql);
			$row  = mysqli_fetch_assoc($res);

			$sql = "INSERT INTO pet_TOSA (especie, raca, id_clie, id_clie_cpf, id_telefone, observacao, tipo,qntd)
			values ('$especie','$raca','$id_clie','$id_clie_cpf','$id_telefone','$observacao','$tipo','$qntd')";
			//echo $sql;
			//exit;
			

			$result = mysqli_query($conn, $sql);

				if($result == true){

					$_SESSION['cadastrado'] = "S";
					
					header("Location: SO_final_CAD.php");
					exit;

				}else{

					$_SESSION['cadastrado'] = "N";
	
					header("Location: SO_final_CAD.php");
					exit;

				}

?>