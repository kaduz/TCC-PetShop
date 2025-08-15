<?
session_start();

require("Aux_PetShop_CRUD/conexao.php");

		$_POST['id'] = $id;
		$_POST['cpf'] = $cpf;
		$_POST['nome'] = $nome;
		$_POST['telefone'] = $telefone;
		
?>

		<style type="text/css">
		
			#clientew{
				width  : 800px;
				heigth : 700 px;
				background-color : #c0c0c0;
			}
			
			#dado
			sw{
				width  : 800px;
				heigth : 700 px;
				background-color : #696969;
			}
			body {
			background-color: #4682B4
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
				 
				<title>Lançametos de Ordem de Serviço</title>
				<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.11/jquery.mask.min.js"></script>
				<!-- jQuery -
				<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script> 
				<!-- jQuery UI -->
				<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.css"/>
				<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
				
				<style>
					body {
					background-color: #20B2AA
					}
				</style>
				
			
			</head>
		
					<div class="row justify-content-center">
						<div class="container">
							<div class="jumbotron mt-3">
								<h2 class="text-center mt-1"><b>Novo Cadastro</b></h2><hr>
									<form class="needs-validation" autocomplete="off" method="post" class="ajax_form" action="NovaOS_Process.php" enctype="multipart/form-data">

										<div class="form-row justify-content-md-center">
											<div class="col-md-4">
												<label>Nome</label>
												<input class="form-control" type="text" name="nome" id="nome" maxlength="100" placeholder="Insira o nome" onkeydown="javascript: fMasc( this, mCPF );" value="<?echo $nome?>">
												<input class="form-control" type="hidden" name="id" id="id" maxlength="100"  value="<?echo $row['id']?>">
											</div>
											<div class="col-md-4">
												<label>CPF</label>
												<input type="text" name="cpf" id="cpf" class="form-control" placeholder="Digite a Operação" value="<?echo $row['cpf']?>">
												<input type="hidden" name="id" id="id" class="form-control" value="<?echo $row['id']?>">
											</div>
										</div>

										<div class="form-row justify-content-md-center">
											<div class="col-md-4">
												<label>Telefone</label>
												<input type="text" class="form-control" name="telefone" id="telefone" placeholder="Digite o vinculo" value="<?echo $telefone?>">
												<input type="hidden" name="id" id="id" class="form-control" value="<?echo $row['id']?>">
											</div>
											<div class="col-md-4">
												<label>Pet</label>
												<input class="form-control" placeholder="Selecione o Pet" maxlength="9" onkeyup="formatarMoeda()" required name="id_nome" type="text" id="id_nome">
											</div>
										</div>

										<br>

										<div class="form-row justify-content-md-center">
											<div class="col-md-4">
												<label>Data de Registro</label>
												<div class="input-group mb-3">
													<span class="input-group-text" id="basic-addon1">
														<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-calendar" viewBox="0 0 16 16">
															<path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5zM1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4H1z"/>
														</svg>
													</span>
													<input class="form-control" type="date" value="<?php echo date("d/m/Y")?>" name="data_registro" id="data_registro"  required oninvalid="setCustomValidity('Por favor, Informe a data Inicial!')" onchange="try{setCustomValidity('')}catch(e){}">
												</div>
											</div>

											<!--<div class="col-md-4">
												<label>Status</label>
												<select class="form-control" id="status" name="status" required>
													<option value=''>---</option>
													<option value='1'>Inclusão</option>
													<option value='2'>Alteração</option>
													<option value='3'>Exclusão</option>
												</select>
											</div>-->
										</div>

										<div class="form-row justify-content-center mt-2">
											<button class="btn btn-outline-success col-md-2">Cadastrar</button>
										</div>
									<br>
							<!--<div align="center">
								<div class="mt-2">
									<a type="submit" class="btn btn-outline-primary" href="neoConsig_Consulta.php" style="width:100px;">Voltar</a>
									<button type="button" class="btn btn-outline-secondary" data-dismiss="modal" style="width:100px;">Fechar</button>
								</div>
							</div>-->
								<div class="modal-footer">
									<a type="submit" class="btn btn-outline-primary start " href="index.php" >Voltar</a>
									<button type="button" class="btn btn-outline-secondary" data-dismiss="modal" >Fechar</button>
									</form>
								</div>
							</div>
						</div>
					</div>

					<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.4/jquery.min.js"></script>
					<script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
		
					<script type='text/javascript'>
						$(document).ready(function(){
							$("input[name='nome']").blur(function(){
								var $cpf = $("input[name='cpf']");
								var $telefone = $("input[name='telefone']");
									//var $nome = $("input[name='nome']");
								$.getJSON('Neo_Pesq.php',{ 
									nome: $( this ).val() 
								},function( json ){
									$cpf.val( json.cpf );
									$telefone.val( json.telefone );
									//$nome.val( json.nome );
								});
							});
						});
					</script>
			
					<script>
						function abrirFormMsgVisualizar(id){
							var dados = {
								id: id,
								//protocolo: protocolo
							}
								$.post('Aux_NeoConsig_CRUD/neoConsig_View.php', dados ,function(retorna){
									//Subtitui o valor no seletor id="conteudo"
									$("#visul_usuario").html(retorna);
								});
						};
					</script>
			
						<script type="text/javascript">
						  $(function() {
							 $( "#nome" ).autocomplete({
							   source: 'SO_Pesq.php',
							 });
						  });
						</script>

				<script type="text/javascript">
				  $(function() {
					 $( "#telefone" ).autocomplete({
					   source: 'SO_Pesq.php',
					 });
				  });
				</script>
				
			<script type="text/javascript">
			  $(function() {
				 $( "#cpf" ).autocomplete({
				   source: 'SO_Pesq.php',
				 });
			  });
			</script>
		</body>