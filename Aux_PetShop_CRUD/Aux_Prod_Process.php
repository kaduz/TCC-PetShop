<?
session_start();

		require("conexao.php");

			$id              		= $_POST 	['id'];
			$marca         	 		= $_POST 	['marca'];
			$tipo         	 		= $_POST 	['tipo'];
			//$foto   				= $_POST 	['foto'];
			$quantidade   			= $_POST 	['quantidade'];
			$status   				= $_POST 	['status'];
			$data   				= $_POST 	['data'];
			$descricao   			= $_POST 	['descricao'];
			
			$date = date_create_from_format('dd-mm-YYYY', $data);
			
			 

			$sql = "SELECT * FROM mercad_pet";
			$res = mysqli_query($link, $sql);
			$row  = mysqli_fetch_assoc($res);
			
/*if($_FILES['foto']['name'] != ''){

    $verifica_extensao = substr($_FILES['foto']['name'], -3);
	
    $img = $_FILES['foto']['tmp_name'];

    $extensao  = strtolower(substr($_FILES['foto']['name'], -4)); 
	
    $foto   = "logo1"."_".date("d-m-Y") . "_" . date("is") . $extensao; //define o nome do arquivo

    $diretorio = "img/"; //define o diretorio para onde enviaremos o arquivo


    move_uploaded_file($_FILES['foto']['tmp_name'],$diretorio.$foto); //efetua o upload
	 
    $verifica = "SELECT * from mercad_Pet where id='$id'"; 
	
	$res = mysqli_query($conn, $verifica);

        if(mysqli_num_rows($res) > 0){
            $sql = "UPDATE mercad_Pet SET foto='$foto' where id='$id'"; 
            $result = mysqli_query($conn, $sql);
        }else{
           
        }
        sleep(1);*/


			$sql = "INSERT INTO mercad_Pet (marca,tipo,quantidade,status,data,descricao)
			values ('$marca','$tipo','$quantidade','$status','$data','$descricao')";
			 //echo $sql;
			//exit;

			$result = mysqli_query($conn, $sql);

				if($result == true){

					$_SESSION['cadastrado'] = "S";
					
					header("Location: ../Table_prod.php");
					exit;

				}else{

					$_SESSION['cadastrado'] = "N";
	
					header("Location: ../Table_prod.php");
					exit;

				}

?>