<?
session_start();
    require("conexao.php");
	$id 	=  $_POST['id'];
	$sql    = "SELECT * from mercad_Pet where id='$id'";
	
    $result = mysqli_query($conn, $sql);
	
    $row    = mysqli_fetch_assoc($result); 
	

    if(isset($_POST['Visualizar'])){
		$foto =  $_POST['foto'];
		
			if($result == true){
			$_SESSION['edit'] = "S";
			header("Location: ../Prod_TABLE.php");
			exit;
		}else{
			$_SESSION['edit'] = "N";
			header("Location: ../Prod_TABLE.php");
			exit;
		}

	}
	?>



			<h2 class="text-center mt-1"  style="font-family: 'Oswald', sans-serif;"><b>Visualizar Banner</b></h2>
			
			<br>
			
			<div class="row justify-content-center">
				<div class="col-md-12 mt-1 mb-2 ">
					<form class="needs-validation" autocomplete="on" class="ajax_form"  method="post" action="Aux_PetShop_CRUD/Aux_Prod_Process.php" enctype="multipart/form-data">
						<div class="form-row justify-content-md-center mt-1">
							<div class="row justify-content-center">
								<div class="col-md-12 mt-1 mb-2 ">
									<div class="row">
										<div class="text center ">
											<div class="text" >
												<img src="Aux_PetShop_CRUD/img/<?echo $row['foto']?>"/>
											</div>
										</div>
									</div>
								</div>	
							</div>	
						</div>
					</form>	
				</div>
			</div>
			
	
