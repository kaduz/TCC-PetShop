<?
session_start();
	require("conexao.php");
?>

<!DOCTYPE html>

<html lang="pt-br">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Eclipse PetShop - Admin</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

</head>

<body id="page-top">

    <!-- Page Wrapper -->
        <!-- Begin Page Content -->
		<div class="container-fluid">

			<!-- Page Heading -->
	<?php
	session_start();
	require("conexao.php");
		$id 	=  $_POST['id'];

		$sql    = "SELECT * from client_cad where id='$id'";
		$result = mysqli_query($conn, $sql);
		$row    = mysqli_fetch_assoc($result); 

	   

		if(isset($_POST['editar'])){echo $id;
		
			$nome   		= $_POST	['nome'];
			$email    	 	= $_POST	['email'];
			$cpf     		= $_POST 	['cpf'];
			$telefone     	= $_POST	['telefone'];
			$data		 	= $_POST	['data'];
			
			$sql = "UPDATE client_cad set nome='$nome', email='$email', cpf='$cpf', telefone='$telefone', data='$data' where id='$id'";
			//echo $sql;
			//exit;
			$result = mysqli_query($conn, $sql);
			
			if($result == true){
				$_SESSION['edit'] = "S";
				header("Location: ../Clie_TABLE.php");
				exit;
			}else{
				$_SESSION['edit'] = "N";
				header("Location: ../Clie_TABLE.php");
				exit;
			}

		}
		?>
		
    <!-- End of Page Wrapper -->
    <div id="PageContent">
        <div class="col-md">
            <h1 class="alert alert-primary form-row justify-content-center">Editar Cliente</h1>
        </div>
        <div class="card">
            <div class="card-body">
                <form class="needs-validation" autocomplete="off" method="post" class="ajax_form" action="Aux_PetShop_CRUD/Clie_Edit.php" enctype="multipart/form-data">
                    <div align="center">
                       <h5><b>Digite os dados do Cliente</b></h5>
                    </div>
                    </br>
                    <div class="row justify-content-center">
                    <label for="email">E-mail</label>
                        <div class="col-md-5">
                            <input type="email" class="form-control" id="email" name="email" aria-describedby="emailHelp" placeholder="Seu email" value="<?echo $row ['email']?>">
							<input class="form-control" type="hidden" name="id" id="id" maxlength="100"  value="<?echo $row['id']?>">
                        </div>
                        <label for="nome">Nome</label>
                        <div class="col-md-5">
                            <input type="text" class="form-control" id="nome" name="nome" placeholder="Nome do Cliente" value="<?echo $row ['nome']?>">
							<input class="form-control" type="hidden" name="id" id="id" maxlength="100"  value="<?echo $row['id']?>">
                        </div>
                    </div>
                        </br>
					<div class="row justify-content-center">
                        <label for="phone">Telefone</label>
                        <div class="col-md-4">
                            <input type="text" class="form-control telefone" id="telefone" name="telefone" placeholder="Telefone" value="<?echo $row ['telefone']?>">
							<input class="form-control" type="hidden" name="id" id="id" maxlength="100"  value="<?echo $row['id']?>">
                        </div>
                        <label for="cpf">CPF</label>
                        <div class="col-md-4">
                            <input type="text" class="form-control" id="cpf" name="cpf" placeholder="CPF" value="<?echo $row ['cpf']?>" oninput="mascara(this)">
							<input class="form-control" type="hidden" name="id" id="id" maxlength="100"  value="<?echo $row['id']?>">
                        </div>
                    </div>
					<div class="form-row justify-content-md-center">
						<div class="col-md-4">
							<label>Data de Registro</label>
							<div class="input-group mb-3">
								<span class="input-group-text" id="basic-addon1">
									<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-calendar" viewBox="0 0 16 16">
										<path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5zM1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4H1z"/>
									</svg>
								</span>
								<input class="form-control" type="date" value="<?echo $row['data']?>" name="data" id="data"  required onchange="try{setCustomValidity('')}catch(e){}">
							</div>
						</div>
					</div>
					
					<div class="form-row justify-content-center mt-2">
						<button class="btn btn-outline-success col-md-3" name="editar">Gravar</button>
					</div>

					<br>

					<div class="modal-footer">
						<button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Fechar</button>
					</div>
					
                    <!-- Button (Double) 
                    <div align="center" class="form-group">
                        <label class="mt-2 control-label" for="Cadastrar"></label>
                            <div class="col-md-8">
                                <button id="editar" name="Cadastrar" class="btn btn-outline-success" type="Submit">Cadastrar</button>
                                <button id="Cancelar" name="Cancelar" class="btn btn-outline-danger" type="Reset">Cancelar</button></a>
                        </div>
                    </div>-->
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>
	
			<script>
				// java script que faz validação dos campos do formulário
				(function() {
					'use strict';
				window.addEventListener('load', function() {
					// Fetch all the forms we want to apply custom Bootstrap validation styles to
				var forms = document.getElementsByClassName('needs-validation');
					// Loop over them and prevent submission
				var validation = Array.prototype.filter.call(forms,function(form) {
					form.addEventListener('submit',function(event) {
				if (form.checkValidity() === false) {
					event.preventDefault();
					event.stopPropagation();
					}
					form.classList.add('was-validated');
					}, false);
				});
					}, false);
				})();
	//Mascara para CPF
				function mascara(i){
   
					var v = i.value;

					if(isNaN(v[v.length-1])){ // impede entrar outro caractere que não seja número
					i.value = v.substring(0, v.length-1);
					return;
					}

					i.setAttribute("maxlength", "14");
					if (v.length == 3 || v.length == 7) i.value += ".";
					if (v.length == 11) i.value += "-";

					}
	//Mascara para TELEFONE
			</script> 
			
			

</body>

</html>