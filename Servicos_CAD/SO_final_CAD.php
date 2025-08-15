<?php
// Inicia sessões
	session_start();
		require "conexao.php";
		
		$sql = "SELECT * from pet_TOSA where id='$id'";
		$res = mysqli_query($conn, $sql);
		$row = mysqli_fetch_assoc($res);
		
		$_POST ['id'];
			
			/*if(!isset($_SESSION)) {
	session_start();
}	*/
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
						height: 700px;
					}
					.auto{
						width: 500px;
						margin-left: 99px;
						margin-right: 100px;
					}
					@media print{
					.tecido{
					display:none;
					}
					}
					@media print{
					.noprint{
					display:none;
					}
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
		<?
		echo
				'<form class="needs-validation" autocomplete="off" method="POST" class="ajax_form" action="Aux_Tosa_process.php" enctype="multipart/form-data">
					<div class="container">
						<div class="jumbotron mt-1 tamanho">
							<div class="border border-dark">
								<center><h2>Ordem de Serviço TOSA</h2></center>
							</div>
							
							</br>
							
								<div class="form-group row">
									<div class="col-md-3">
										<label><b>Codigo O.S:</b>20';//.$_POST["id"];
		echo						'</label> 
									</div>';
									
									/*<div class="col-md-3">
										<label><b>Nome Pet:</b>'.$_POST["nome_pet"];
								'</label>
									</div>*/
									
		echo						'<div class="col-md-3">
										<label><b>Especie:</b>'.$_POST["especie"];
		echo						'</label>
									</div>
							
									<div class="col-md-3">
										<label><b>Raça:</b>'.$_POST["raca"];
		echo							'</label>
									</div>
						
								<div class="">
									<label><b>Data:</b></label>&nbsp;';
									
										$agora = date("d/m/Y H:i");
										echo $agora;
		echo					'</div>
								</div>

								<hr style="border:1px solid">
								<div class="row justify-content-center">
									<div class="col-md-4">
										<label><b>Cliente:</b>'.$_POST["nome"];
		echo						'</label>
									</div>
									<div class="col-md-4">
										<label><b>Telefone:</b>'.$_POST["telefone"];
		echo						'</label>
									</div>
									<div class="col-md-4">
										<label><b>CPF:</b>'.$_POST["cpf"];
		echo						'</label>
									</div>
								</div>';
								
								
		echo				'<hr style="border:1px solid">

							<div class="border border-dark">
								<center><h2>Serviços</h2></center>
							</div>
								</br>
								<div class="row justify-content-center">
						
									<div class="col-md-4">
										<label class="align-baseline"><b>Descrição do Serviço:</b></label>
										<span class="">'.$_POST["tipo"];
		echo							'</span>
									</div>
						
								   <div class="col-md-4">
										<label><b>Quantidade:</b></label>
										<span class="">'.$_POST["qntd"];
		echo							'</span>
									</div>
							
									<div class="col-md-4">
										<label><b>Forma de Pagamento:</b></label>
										<span class="">'.$_POST["forma"];
										'</span>'
		?>
										<?
										
											/*$sql_st ="SELECT * from tosa where id='$id'";
											$result = mysqli_query($conn,$sql_st);
											$row_st = mysqli_fetch_assoc($result);
										
										
												if($row_st['nome'] == 'Tosa Padrao'){

												$row_st['nome'] = "Tosa Padrao";
												echo"<span value='".$row_st['Tosa Padrao']."'>R$60,00</span>";

												}else if ($row_st['nome'] == 'Tosa Premium') {

												$row_st['nome'] = "Tosa Premium";
												echo"<span value='".$row_st['Tosa Premium']."'>R$80,00</span>";
												}*/
										
										?>
		<?
		echo					'</span>
									</div>
								</div>
							
							<hr style="border:1px solid">
							
							<div class="col-md-4">
								<label><b>Observações:</b></label>
							</div>
								<div class="col-md-2">
									<span>'.$_POST["observacao"];
		echo					'</span>
								</div>
								<hr style="border:1px solid">
								
								<br>
								
								<div class="form-row justify-content-center">
									<hr class="auto" style="border:1px solid">
								</div>
								<div class="form-row justify-content-center">
								<p>Assinatura/'.$_POST["nome"];
		echo					'</p>
								</div>
								<div class="form-group">
									<div class="start">
										<button class="btn btn-outline-dark" type="button" style="width:120px;" title="Imprimir Relatorio" href="Relat_Impress.php" onclick="window.print()">Imprimir</button></br>
									</div>
									
									<div class="tecido">
										<a type="submit" class="btn btn-outline-primary" href="Aux_Tosa.php">Voltar ao Menu</a>
									</div>
								</div>
								
							<!--<div align="center">
								<div class="mt-2">
									<button id="Cadastrar" name="Cadastrar" class="btn btn-outline-success" type="Submit">Cadastrar</button>
								</div>-->
							</div>
						</div>
					</div>
				</form>';
		
		?>
		
					<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.4/jquery.min.js"></script>
					<script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
		</body>