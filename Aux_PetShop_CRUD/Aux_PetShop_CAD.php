<?
session_start();

		require("conexao.php");	
		      //Receber os dados do formulário
        $dados = filter_input_array(INPUT_POST, FILTER_DEFAULT);

        //Verificar se o usuário clicou no botão
        if (!empty($dados['CadUsuario'])) {
            //var_dump($dados);

            $empty_input = false;

            $dados = array_map('trim', $dados);
            if (in_array("", $dados)) {
                $empty_input = true;
                echo "<p style='color: #f00;'>Erro: Necessário preencher todos campos!</p>";
            } elseif (!filter_var($dados['email'], FILTER_VALIDATE_EMAIL)) {
                $empty_input = true;
                echo "<p style='color: #f00;'>Erro: Necessário preencher com e-mail válido!</p>";
            }

            if (!$empty_input) {
                $query_usuario = "INSERT INTO client_cad (email, cpf, nome, telefone, data) VALUES (:email, :cpf, :nome, :telefone, :data) ";
                $cad_usuario = $conn->prepare($query_usuario);
                $cad_usuario->bindParam(':email', $dados['email'], PDO::PARAM_STR);
                $cad_usuario->bindParam(':cpf', $dados['cpf'], PDO::PARAM_STR);
				$cad_usuario->bindParam(':nome', $dados['nome'], PDO::PARAM_STR);
				$cad_usuario->bindParam(':telefone', $dados['telefone'], PDO::PARAM_STR);
				$cad_usuario->bindParam(':data', $dados['data'], PDO::PARAM_STR);
                $cad_usuario->execute();
                if ($cad_usuario->rowCount()) {
                    echo "<p style='color: green;'>Usuário cadastrado com sucesso!</p>";
					header("Location: ../Table_Clie.php");
                    unset($dados);
                } else {
                    echo "<p style='color: #f00;'>Erro: Usuário não cadastrado com sucesso!</p>";
                }
            }
        }
      
		
			

?>





<!--

  $id              		= $_POST 	['id'];
			$email         	 		= $_POST 	['email'];
			$cpf         	 		= $_POST 	['cpf'];
			$nome   				= $_POST 	['nome'];
			$telefone   			= $_POST 	['telefone'];
			$data   				= $_POST 	['data'];
			
			$date = date_create_from_format('dd-mm-YYYY', $data);
			
	

			$sql = "SELECT * FROM client_cad";
			$res = mysqli_query($conn, $sql);
			$row  = mysqli_fetch_assoc($res);

			$sql = "INSERT INTO client_cad (email,cpf,nome,telefone,data)
			values ('$email','$cpf','$nome','$telefone','$data')";
			//echo $sql;
			//exit;
			
			$result = mysqli_query($conn, $sql);

				if($result == true){

					$_SESSION['cadastrado'] = "S";
							
					header("Location: ../Table_Clie.php");
				
					exit;

				}else{

					$_SESSION['cadastrado'] = "N";
	
					header("Location: ../Table_Clie.php");
					exit;

				}-->