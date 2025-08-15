<?php
// Inicia sessões
	session_start();
		require "conexao.php";
		
		$sql = "SELECT * from pet_TOSA where id='$id'";
		$res = mysqli_query($conn, $sql);
	
		$_GET['id'] = $id;
		$_POST ['status'] = $status;
		
?>

		<style type="text/css">
		
			body {
			background-color: #4682B4
			}
		.start {
			margin-left: 475px;
			margin-right: 1px;
		}
		@media print{
			.start{
				display:none;
			}
		}
		@media print{
			.noprint{
				display:none;
			}
		}
		</style>

				<link href="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
				<script src="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.min.js"></script>
				<script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
				 <!-------Include the above in your HEAD tag ---------->
			 
			<head>

				 <meta charset="utf-8">
				 <meta http-equiv="X-UA-Compatible" content="IE=edge">
				 <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
				 <meta name="description" content="">
				 <meta name="author" content="">
				 
				<title>Ordem de Serviço</title>
				<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.11/jquery.mask.min.js"></script>
				<!-- jQuery -
				<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script> 
				<!-- jQuery UI -->
				<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.css"/>
				<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>

				<style>
					body {
					background-color: #4682B4
					}
					.tamanho{
						height: 650px;
					}
					.auto{
						width: 500px;
						margin-left: 99px;
						margin-right: 100px;
					}
				</style>

			</head>
			
				<!--<div class="form-row justify-content-md-center">
					<div class="col-md-1">
						<button type="button" class="btn btn-outline-warning btn-md" title="Imprimir Ficha" style="width:80px;" href="Relat_impress.php" onclick="window.print()">
							<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-file-text-fill" viewBox="0 0 16 16">
								<path d="M12 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2zM5 4h6a.5.5 0 0 1 0 1H5a.5.5 0 0 1 0-1zm-.5 2.5A.5.5 0 0 1 5 6h6a.5.5 0 0 1 0 1H5a.5.5 0 0 1-.5-.5zM5 8h6a.5.5 0 0 1 0 1H5a.5.5 0 0 1 0-1zm0 2h3a.5.5 0 0 1 0 1H5a.5.5 0 0 1 0-1z"/>
							</svg>
						</button>
					</div>
				</div>-->
			
			
				<form class="needs-validation" autocomplete="off" method="POST" class="ajax_form" action="Aux_Tosa.php" enctype="multipart/form-data">
					<div class="container">
						<div class="jumbotron mt-3 tamanho">
							<div class="border border-dark">
								<center><h2>Imprimir Ordem de Serviço</h2></center>
							</div>
							
							</br>
							
								<div class="form-group row">
									<div class="col-md-3">
										<label><b>Codigo O.S:</b><?echo $_POST["id"];?> 
									</div>
									
									<div class="col-md-3">
										<label><b>Nome Pet:</b><?echo $_POST["nome_pet"];?></label>
									</div>
									
									<div class="col-md-3">
										<label><b>Especie:</b><?echo $_POST["id_espec"];?></label>
									</div>
							
									<div class="col-md-3">
										<label><b>Raça:</b><?echo $_POST["id_raca"];?></label>
									</div>
								</div>
							
								<div class="">
									<label><b>Data:</b></label>
									<?
										$agora = date('d/m/Y H:i');
										echo $agora;
									?>
								</div>
								
								<hr style="border:1px solid">
								<div class="row justify-content-center">
									<div class="col-md-4">
										<label><b>Cliente:</b><?echo $_POST["id_clie"];?></label>
									</div>
									<div class="col-md-4">
										<label><b>Telefone:</b><?echo $_POST["id_clie_tel"];?></label>
									</div>
									<div class="col-md-4">
										<label><b>CPF:</b><?echo $_POST["id_clie_cpf"];?></label>
									</div>
								</div>
								
							
								<hr style="border:1px solid">

								<center><h2><b>Serviços</b></h2></center>
								<hr>
								</br>
								<div class="row justify-content-center">
						
									<div class="col-md-4">
										<label class="align-baseline"><b>Descrição do Serviço:</b></label>
										<span class=""><?echo $_POST["tipo"];?></span>
									</div>
						
								   <div class="col-md-4">
										<label><b>Quantidade:</b></label>
										<span class=""><?echo $_POST["qntd"];?></span>
									</div>
							
									<div class="col-md-4">
										<label><b>Valor Serviço:</b></label>
										<span class="">R$60,00
										<?
										/*
												$sql_st ="SELECT * from pet_TOSA where id='$id'";
												$result = mysqli_query($conn,$sql_st);
												$row_st = mysqli_fetch_assoc($result);
	
											if ($sql_st['status'] == "Tosa padrao"){
												$sql_st = "R$60,00";
											}else{
												$sql_st = "R$80,00";
											}
										*/
										?>
										</span>
									</div>
								</div>
							
							<hr style="border:1px solid">
							
							<div class="col-md-4">
								<label><b>Observações:</b></label>
							</div>
								<div class="col-md-2">
									<span><?echo $_POST["observacao"];?></span>
								</div>
								<hr style="border:1px solid">
								
								<br>
								
								<div class="form-row justify-content-center">
									<hr class="auto" style="border:1px solid">
								</div>
						
								<div class="start">
									<button class="btn btn-outline-dark" type="button" style="width:120px;" title="Imprimir Relatorio" href="Relat_Impress.php" onclick="window.print()">Imprimir</button></br>
								</div>
						
							<!--<div align="center">
								<div class="mt-2">
									<button type="submit" class="btn btn-outline-success" href="neoConsig_Cad.php">Avançar</button>
									<a type="submit" class="btn btn-outline-primary" href="../Aux_neoConsig.php">Voltar ao Menu</a>
								</div>
							</div>-->
						</div>
					</div>
				</form>
						
					<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.4/jquery.min.js"></script>
					<script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
		</body>