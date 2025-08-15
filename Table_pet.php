<?
session_start();
require("conexao.php");

		$_POST['id'] = $id;
		$_POST['cpf'] = $cpf;
		$_POST['nome'] = $nome;
		$_POST['email'] = $email;
		$_POST['telefone'] = $telefone;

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
	<style>
	
	body {
		background-color: 
	}
	
	</style>

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

       <!-- Sidebar -->
         <ul class="navbar-nav bg-gradient-dark sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.php">
                <!--<div class="sidebar-brand-icon rotate-n-15">-->
                    <div class="text-center">
                        <img class="img-fluid  mt-3 mb-4" style="width: 800px;"src="img/undraw_good_doggy_re_eet7.svg" alt="...">
                    </div>
                <!--</div>-->
                <div class="sidebar-brand-text mx-3"><p class="text-warning">Eclipse PetShop</p> <sup></sup></div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
                <li class="nav-item active">
                    <a class="nav-link" href="index.php">
                        <i class="text-warning fas fa-fw fa-tachometer-alt"></i>
                        <span class="text-light"><b>Central de Serviços</b></span>
                    </a>
                </li>
        

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="text-warning sidebar-heading">
                Menus
            </div>

            <!-- Nav Item - Pages Collapse Menu -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapse1" aria-expanded="true" aria-controls="collapseTwo">
                   <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class=" text-warning bi bi-fingerprint" viewBox="0 0 16 16">
						<path d="M8.06 6.5a.5.5 0 0 1 .5.5v.776a11.5 11.5 0 0 1-.552 3.519l-1.331 4.14a.5.5 0 0 1-.952-.305l1.33-4.141a10.5 10.5 0 0 0 .504-3.213V7a.5.5 0 0 1 .5-.5Z"/>
						<path d="M6.06 7a2 2 0 1 1 4 0 .5.5 0 1 1-1 0 1 1 0 1 0-2 0v.332c0 .409-.022.816-.066 1.221A.5.5 0 0 1 6 8.447c.04-.37.06-.742.06-1.115V7Zm3.509 1a.5.5 0 0 1 .487.513 11.5 11.5 0 0 1-.587 3.339l-1.266 3.8a.5.5 0 0 1-.949-.317l1.267-3.8a10.5 10.5 0 0 0 .535-3.048A.5.5 0 0 1 9.569 8Zm-3.356 2.115a.5.5 0 0 1 .33.626L5.24 14.939a.5.5 0 1 1-.955-.296l1.303-4.199a.5.5 0 0 1 .625-.329Z"/>
						<path d="M4.759 5.833A3.501 3.501 0 0 1 11.559 7a.5.5 0 0 1-1 0 2.5 2.5 0 0 0-4.857-.833.5.5 0 1 1-.943-.334Zm.3 1.67a.5.5 0 0 1 .449.546 10.72 10.72 0 0 1-.4 2.031l-1.222 4.072a.5.5 0 1 1-.958-.287L4.15 9.793a9.72 9.72 0 0 0 .363-1.842.5.5 0 0 1 .546-.449Zm6 .647a.5.5 0 0 1 .5.5c0 1.28-.213 2.552-.632 3.762l-1.09 3.145a.5.5 0 0 1-.944-.327l1.089-3.145c.382-1.105.578-2.266.578-3.435a.5.5 0 0 1 .5-.5Z"/>
						<path d="M3.902 4.222a4.996 4.996 0 0 1 5.202-2.113.5.5 0 0 1-.208.979 3.996 3.996 0 0 0-4.163 1.69.5.5 0 0 1-.831-.556Zm6.72-.955a.5.5 0 0 1 .705-.052A4.99 4.99 0 0 1 13.059 7v1.5a.5.5 0 1 1-1 0V7a3.99 3.99 0 0 0-1.386-3.028.5.5 0 0 1-.051-.705ZM3.68 5.842a.5.5 0 0 1 .422.568c-.029.192-.044.39-.044.59 0 .71-.1 1.417-.298 2.1l-1.14 3.923a.5.5 0 1 1-.96-.279L2.8 8.821A6.531 6.531 0 0 0 3.058 7c0-.25.019-.496.054-.736a.5.5 0 0 1 .568-.422Zm8.882 3.66a.5.5 0 0 1 .456.54c-.084 1-.298 1.986-.64 2.934l-.744 2.068a.5.5 0 0 1-.941-.338l.745-2.07a10.51 10.51 0 0 0 .584-2.678.5.5 0 0 1 .54-.456Z"/>
						<path d="M4.81 1.37A6.5 6.5 0 0 1 14.56 7a.5.5 0 1 1-1 0 5.5 5.5 0 0 0-8.25-4.765.5.5 0 0 1-.5-.865Zm-.89 1.257a.5.5 0 0 1 .04.706A5.478 5.478 0 0 0 2.56 7a.5.5 0 0 1-1 0c0-1.664.626-3.184 1.655-4.333a.5.5 0 0 1 .706-.04ZM1.915 8.02a.5.5 0 0 1 .346.616l-.779 2.767a.5.5 0 1 1-.962-.27l.778-2.767a.5.5 0 0 1 .617-.346Zm12.15.481a.5.5 0 0 1 .49.51c-.03 1.499-.161 3.025-.727 4.533l-.07.187a.5.5 0 0 1-.936-.351l.07-.187c.506-1.35.634-2.74.663-4.202a.5.5 0 0 1 .51-.49Z"/>
					</svg>
                    <span class="text-light"><b>Menu Cadastros</b></span>
                </a>
                <div id="collapse1" class="collapse" aria-labelledby="heading1" data-parent="#accordionSidebar">
                    <div class="bg-gradient-dark py-2 collapse-inner rounded">
                        <h6 class="text-light collapse-header"><b>Menus Personalizados:</b></h6>
                        <a class="text-warning collapse-item" href="Table_Clie.php"> Clientes</a></P>
                        <a class="text-warning collapse-item" href="Table_pet.php">Animais</a></P>
                        <a class="text-warning  collapse-item" href="Table_prod.php">Chegada Produtos</a></P>
                    </div>
                </div>
            </li>

            <!-- Nav Item - Utilities Collapse Menu 
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapse2" aria-expanded="true" aria-controls="collapse2">
                    <i class=" text-warning fas fa-fw fa-wrench"></i>
                    <span class="text-light"><b>Serviços</b></span>
                </a>
                <div id="collapse2" class="collapse" aria-labelledby="headingUtilities" data-parent="#accordionSidebar">
                    <div class="bg-gradient-dark py-2 collapse-inner rounded">
                        <h6 class="text-white collapse-header">Disponibilizar Serviços:</h6>
                        <a class="text-warning collapse-item" href="tosa_table.php">Tosa</a>
                        <a class="text-warning collapse-item" href="banho_table.php">Banho</a>
                    </div>
                </div>
            </li>-->

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="text-warning sidebar-heading">
                Ordem De Serviços 
            </div>

            <!-- Nav Item - Charts -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapse3" aria-expanded="true" aria-controls="collapse3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class=" text-warning bi bi-file-earmark-text" viewBox="0 0 16 16">
                        <path d="M5.5 7a.5.5 0 0 0 0 1h5a.5.5 0 0 0 0-1h-5zM5 9.5a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5zm0 2a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 0 1h-2a.5.5 0 0 1-.5-.5z"/>
                        <path d="M9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V4.5L9.5 0zm0 1v2A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5z"/>
                      </svg>
                    <span class="text-white"><b>Novo Serviço</b></span>
                </a>
                <div id="collapse3" class="collapse" aria-labelledby="heading3" data-parent="#accordionSidebar">
                    <div class="bg-gradient-dark py-2 collapse-inner rounded">
                        <h6 class="text-light collapse-header">Nova O.S:</h6>
                        <a class="text-warning  collapse-item" href="Table_serv.php">Nova Ordem de Serviço</a></P>
                    </div>
                </div>
            </li>

             <!-- Nav Item - Tables -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTabelas" aria-expanded="true" aria-controls="collapseTabelas">
                    <i class="text-warning fas fa-fw fa-table"></i>
                    <span class="text-white"><b>Tabelas</b></span>
                </a>
                <div id="collapseTabelas" class="collapse" aria-labelledby="headingTabelas"
                    data-parent="#accordionSidebar">
                    <div class="bg-gradient-dark py-2 collapse-inner rounded">
                        <h6 class=" text-light collapse-header"><b>Gerenciar Tabelas</b></h6>
                        <a class="text-warning collapse-item" href="Clie_TABLE.php">Cliente</a>
                        <a class="text-warning collapse-item" href="Pet_TABLE.php">Animais</a>
                        <a class="text-warning collapse-item" href="Prod_TABLE.php">Mercadorias</a>
                    </div>
                </div>
            </li>
			
            <!-- Nav Item - Tables 
            <li class="nav-item">
                <a class="nav-link" href="tables.html">
                    <i class="fas fa-fw fa-table"></i>
                    <span>Tables</span></a>
            </li>-->
			
            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">
			
			 <div class="text-warning sidebar-heading">
               EM BREVE!
            </div>
			
			<li class="nav-item">
                <a class="nav-link collapsed disabled" href="#" data-toggle="collapse" data-target="#collapseOpcoes" aria-expanded="true" aria-controls="collapseOpcoes">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-tencent-qq" viewBox="0 0 16 16">
					<path d="M6.048 3.323c.022.277-.13.523-.338.55-.21.026-.397-.176-.419-.453-.022-.277.13-.523.338-.55.21-.026.397.176.42.453Zm2.265-.24c-.603-.146-.894.256-.936.333-.027.048-.008.117.037.15.045.035.092.025.119-.003.361-.39.751-.172.829-.129l.011.007c.053.024.147.028.193-.098.023-.063.017-.11-.006-.142-.016-.023-.089-.08-.247-.118Z"/>
					<path d="M11.727 6.719c0-.022.01-.375.01-.557 0-3.07-1.45-6.156-5.015-6.156-3.564 0-5.014 3.086-5.014 6.156 0 .182.01.535.01.557l-.72 1.795a25.85 25.85 0 0 0-.534 1.508c-.68 2.187-.46 3.093-.292 3.113.36.044 1.401-1.647 1.401-1.647 0 .979.504 2.256 1.594 3.179-.408.126-.907.319-1.228.556-.29.213-.253.43-.201.518.228.386 3.92.246 4.985.126 1.065.12 4.756.26 4.984-.126.052-.088.088-.305-.2-.518-.322-.237-.822-.43-1.23-.557 1.09-.922 1.594-2.2 1.594-3.178 0 0 1.041 1.69 1.401 1.647.168-.02.388-.926-.292-3.113a25.78 25.78 0 0 0-.534-1.508l-.72-1.795ZM9.773 5.53a.095.095 0 0 1-.009.096c-.109.159-1.554.943-3.033.943h-.017c-1.48 0-2.925-.784-3.034-.943a.098.098 0 0 1-.018-.055c0-.015.004-.028.01-.04.13-.287 1.43-.606 3.042-.606h.017c1.611 0 2.912.319 3.042.605Zm-4.32-.989c-.483.022-.896-.529-.922-1.229-.026-.7.344-1.286.828-1.308.483-.022.896.529.922 1.23.027.7-.344 1.286-.827 1.307Zm2.538 0c-.484-.022-.854-.607-.828-1.308.027-.7.44-1.25.923-1.23.483.023.853.608.827 1.309-.026.7-.439 1.251-.922 1.23ZM2.928 8.99c.213.042.426.081.639.117v2.336s1.104.222 2.21.068V9.363c.326.018.64.026.937.023h.017c1.117.013 2.474-.136 3.786-.396.097.622.151 1.386.097 2.284-.146 2.45-1.6 3.99-3.846 4.012h-.091c-2.245-.023-3.7-1.562-3.846-4.011-.054-.9 0-1.663.097-2.285Z"/>
				</svg>
                    Adoção
                </a>
            </li>
			
			<li class="nav-item">
                <a class="nav-link collapsed disabled" href="#" data-toggle="collapse" data-target="#collapseOpcoes" aria-expanded="true" aria-controls="collapseOpcoes">
                 <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-heart-pulse" viewBox="0 0 16 16">
					<path d="m8 2.748-.717-.737C5.6.281 2.514.878 1.4 3.053.918 3.995.78 5.323 1.508 7H.43c-2.128-5.697 4.165-8.83 7.394-5.857.06.055.119.112.176.171a3.12 3.12 0 0 1 .176-.17c3.23-2.974 9.522.159 7.394 5.856h-1.078c.728-1.677.59-3.005.108-3.947C13.486.878 10.4.28 8.717 2.01L8 2.748ZM2.212 10h1.315C4.593 11.183 6.05 12.458 8 13.795c1.949-1.337 3.407-2.612 4.473-3.795h1.315c-1.265 1.566-3.14 3.25-5.788 5-2.648-1.75-4.523-3.434-5.788-5Z"/>
					<path d="M10.464 3.314a.5.5 0 0 0-.945.049L7.921 8.956 6.464 5.314a.5.5 0 0 0-.88-.091L3.732 8H.5a.5.5 0 0 0 0 1H4a.5.5 0 0 0 .416-.223l1.473-2.209 1.647 4.118a.5.5 0 0 0 .945-.049l1.598-5.593 1.457 3.642A.5.5 0 0 0 12 9h3.5a.5.5 0 0 0 0-1h-3.162l-1.874-4.686Z"/>
				</svg>
                    Veterinario ON-Line!
                </a>
            </li>
			
            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content" class="mosca">
  
                <!-- Topbar -->
                 <nav class="navbar navbar-expand navbar-dark bg-dark topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Topbar Search --->
                    <form class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
                        <div class="input-group"> 
                            <div class="input-group-append">
                                <div class="sidebar-brand-text form-row justify-content-center"><p><h2 class="text-light">Painel de Controle</h2></p><sup></sup></div>
                            </div>&nbsp;&nbsp;&nbsp;
							<svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" class="text-warning bi bi-display" viewBox="0 0 16 16">
								<path d="M0 4s0-2 2-2h12s2 0 2 2v6s0 2-2 2h-4c0 .667.083 1.167.25 1.5H11a.5.5 0 0 1 0 1H5a.5.5 0 0 1 0-1h.75c.167-.333.25-.833.25-1.5H2s-2 0-2-2V4zm1.398-.855a.758.758 0 0 0-.254.302A1.46 1.46 0 0 0 1 4.01V10c0 .325.078.502.145.602.07.105.17.188.302.254a1.464 1.464 0 0 0 .538.143L2.01 11H14c.325 0 .502-.078.602-.145a.758.758 0 0 0 .254-.302 1.464 1.464 0 0 0 .143-.538L15 9.99V4c0-.325-.078-.502-.145-.602a.757.757 0 0 0-.302-.254A1.46 1.46 0 0 0 13.99 3H2c-.325 0-.502.078-.602.145z"/>
							</svg>
                        </div>
                    </form>
					
                    <div class="topbar-divider d-none d-sm-block"></div>

                    <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-light small"><?echo $_SESSION['nome']?></span>
                                <img class="img-profile border border-success rounded-circle" style="border:2px solid" src="img/undraw_profile.svg">
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated-grow-in" aria-labelledby="userDropdown">
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>
                            </div>
                        </li>
                    </ul>
                </nav>
                <!-- End of Topbar -->

					<!-- Begin Page Content -->
				<div class="container-fluid">

						<!-- Page Heading -->
						
		<!-- End of Page Wrapper -->
					<div id="PageContent">
						<div class="col-md">
							<h1 class="alert alert-primary form-row justify-content-center">Cadastro Pet</h1>
						</div>
						<div class="card border border-primary">
							<div class="card-body">
								<form class="needs-validation" autocomplete="off" method="post" class="ajax_form" action="Aux_PetShop_CRUD/Aux_Pet_Process.php" enctype="multipart/form-data">
									<div align="center">
										<h5><b>Preencha os dados do Dono</b></h5>
									</div>
									</br>
									<!--Dados Do Dono Do Pet ja cadastrado anteriormente-->
									<div class="form-row justify-content-md-center mt-1">
										<label>Selecione o Cliente</label>
										<div class="col-md-3 ">
											<select class="form-control" id="id_clie" name="id_clie"  onchange="javascript:buscaDono( this.value );" required>
												<?
													echo "<option selected>Procurar Dono</option>";
													$sql = "SELECT * from client_cad order by nome";
													$res = mysqli_query($conn, $sql);
													while($row_clie = mysqli_fetch_assoc($res)){
													echo "<option value='".$row_clie['id']."'>".$row_clie['nome']."</option>";
													}													
												?>
											</select> 
										</div>
									
										<!--<label for="phone">Telefone</label>
										<div class="col-md-3">
											<input type="text" class="form-control" id="telefone" name="telefone" placeholder="Telefone" value="<?echo $telefone?>">
											<input class="form-control" type="hidden" name="id" id="id" maxlength="100"  value="<?echo $row['id']?>">
										</div>-->
									</div>
									<!-- Fim do Cadastro Dono do Pet-->
									</br>
									<hr class="sidebar-divider my-0">
									</br>
									<!-- Inicio cadsatro do Pet do Cliente-->
									<div align="center">
									<h5><b>Preencha os dados do Pet</b></h5>
									</div>

									<div class="form-row justify-content-center container">
										<label>Especie</label>
										<div class="col-md-3">
											<input type="text" class="form-control" id="especie" name="especie"  style="width:200px;" required placeholder="Qual a especie?" value="<?echo $especie?>">
											<input class="form-control" type="hidden" name="id" id="id" maxlength="100"  value="<?echo $row['id']?>">
										</div>
										<label>Raça</label>
										<div class="col-md-3">
											<input type="text" class="form-control" id="raca" name="raca" style="width:200px; aria-describedby="emailHelp" placeholder="Qual a raça?" value="<?echo $raca?>" required>
											<input class="form-control" type="hidden" name="id" id="id" maxlength="100"  value="<?echo $row['id']?>">
										</div>
										<label for="nome_pet">Nome do Pet</label>
										<div class="col-md-3">
											<input type="text" class="form-control" id="nome_pet" name="nome_pet"  placeholder="Nome do Pet" value="<?echo $nome_pet?>" required>
											<input class="form-control" type="hidden" name="id" id="id" maxlength="100"  value="<?echo $row['id']?>">
										</div>
									</div>
									</br>
										<div class="form-row justify-content-md-center">
										<label>Sexo</label>
											<div class="col-md-1">
												<select class="form-control" id="sexo" name="sexo" required>
													<option value=''>---</option>
													<option value='1'>Macho</option>
													<option value='2'>Fêmea</option>
												</select>
											</div>
											<label for="cpf">Idade</label>
											<div class="col-md-1">
												<input type="text" class="form-control" id="idade" name="idade"  value="<?echo $idade?>" required>
												<input class="form-control" type="hidden" name="id" id="id" maxlength="100"  value="<?echo $row['id']?>">
											</div>
										
											<label>Data de Registro</label>
											<div class="col-md-2">
												<div class="input-group mb-3">
													<span class="input-group-text" id="basic-addon1">
														<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-calendar" viewBox="0 0 16 16"><path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5zM1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4H1z"/>
														</svg>
													</span>
													<input class="form-control" type="date" style="width:10px;" value="<?php echo date("dd-mm-YYYY")?>" name="data" id="data"  required oninvalid="setCustomValidity('Por favor, Informe a data Inicial!')" onchange="try{setCustomValidity('')}catch(e){}" required>
												</div>
											</div>
										</div>
						
									
									<!-- Fim do Cadastro do Pet-->

									<div class="form-row justify-content-md-center">
										
									</div>
									<!-- Button (Double) -->
									<div align="center" class="form-group">
										<label class="mt-2 control-label" for="Cadastrar"></label>
										<div class="col-md-8">
											<button id="Cadastrar" name="Cadastrar" class="btn btn-outline-success" type="Submit">Cadastrar</button>
											<button id="Cancelar" name="Cancelar" class="btn btn-outline-danger" type="Reset">Cancelar</button></a>
										</div>
									</div>
								</form>
							</div>
						</div>
					</div>
				</div>
			</div>
			
			<!-- Footer -->
			<footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Eclipse PetShop 2000-2022</span>
                    </div>
                </div>
            </footer>
        <!-- End of Footer -->
		
		<!-- Scroll to Top Button-->
		<a class="scroll-to-top rounded" href="#page-top">
			<i class="fas fa-angle-up"></i>
		</a>

<!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Deseja mesmo sair?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Selecione "Logout" Se voçe quer realmente finalizar essa sessão!</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancelar</button>
                    <a class="btn btn-primary" href="Aux_Login.php">Logout</a>
                </div>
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
		<!---------Auto Complete--------->
		<script src="js/jquery.min.js"></script>
		<script src="js/jquery.mask.min.js"></script>
		<script src="js/jquery.2.min.js"></script>
		<script src="js/jquery-3.3.1.js"></script>
		
		
		<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.4/jquery.min.js"></script>
		<script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
		
		<!--Pesquisa dos Campos da Tabela Cliente-->
				<script type='text/javascript'>
					$(document).ready(function(){
						$("input[name='nome']").blur(function(){
							var $cpf = $("input[name='cpf']");
							var $email = $("input[name='email']");
							var $telefone = $("input[name='telefone']");
								//var $nome = $("input[name='nome']");
							$.getJSON('Pet_Pesq.php',{ 
								nome: $( this ).val() 
							},function( json ){
								$cpf.val( json.cpf );
								$email.val( json.email );
								$telefone.val( json.telefone );
								//$nome.val( json.nome );
							});
						});
					});
				</script>
		<!------------------------------------------------>
		
		<!--Java script para pesquisar auto complete pelo nome-->
					<script type="text/javascript">
							$(function() {
							$( "#nome" ).autocomplete({
							source: 'Pet_Pesq.php',
							});
						});
					</script>
		<!------------------------------------------------->
		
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
				</script>


				<?

					if($_SESSION['cadastrado'] == 'S'){?>
						<script>
							$(document).ready(function (){
					
							$('#centralModalSuccess').modal('show');
							});
						</script>

					<?$_SESSION['cadastrado'] = '';

					}elseif($_SESSION['cadastrado'] == 'N'){

					?>
						<script>
							$(document).ready(function () {

							$('#centralModalDanger').modal('show');
							});
						</script>

					<?
					}


					if($_SESSION['edit'] == 'S'){?>
						<script>
							$(document).ready(function () {
							
							$('#editarSucesso').modal('show');
							});
						</script>

					<?
					unset($_SESSION['edit']);

					}elseif($_SESSION['edit'] == 'N'){

					?>
						<script>
							$(document).ready(function () {

							$('#editarErro').modal('show');
							});
						</script>

					<?unset($_SESSION['edit']);
					}?>

					<?

					if($_SESSION['cadastrado'] == 'D'){?>

						<script>
							$(document).ready(function (){

							$('#erroCad').modal('show');
							});
						</script>

					<?
					unset($_SESSION['cadastrado']);
					}
					?>
					
					<div class="modal fade" id="centralModalSuccess" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"aria-hidden="true">
							   <div class="modal-dialog modal-notify modal-success" role="document">
								 <div class="modal-content">
								   <div class="modal-header">
									 <p class="heading lead">Sucesso</p>

									 <button type="button" class="close" data-dismiss="modal" aria-label="Close">
									   <span aria-hidden="true" class="white-text">&times;</span>
									 </button>

								   </div>
								   <div class="modal-body">
									 <div class="text-center">
									   <i class="fas fa-check fa-4x mb-3 animated rotateIn"></i>
									   <p>Cadastro gravado com sucesso!!!</p>
									 </div>
								   </div>
								   
								   <div class="modal-footer justify-content-center">
									 <a type="button" class="btn btn-outline-success waves-effect" data-dismiss="modal">Fechar</a>
								   </div>
								   
								 </div>
							   </div>
							</div>

							<div class="modal fade" id="editarSucesso" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
							   <div class="modal-dialog modal-notify modal-success" role="document">
								 <div class="modal-content">
								   <div class="modal-header">
									 <p class="heading lead">Sucesso</p>

									 <button type="button" class="close" data-dismiss="modal" aria-label="Close">
									   <span aria-hidden="true" class="white-text">&times;</span>
									 </button>

								   </div>
								   <div class="modal-body">
									 <div class="text-center">
									   <i class="fas fa-check fa-4x mb-3 animated rotateIn"></i>
									   <p>Cadastro editado com sucesso!!!</p>
									 </div>
								   </div>
								   
								   <div class="modal-footer justify-content-center">
									 <a type="button" class="btn btn-outline-success waves-effect" data-dismiss="modal">Fechar</a>
								   </div>
								   
								 </div>
							   </div>
							</div>

							<div class="modal fade" id="excluirSucesso" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"aria-hidden="true">
							   <div class="modal-dialog modal-notify modal-success" role="document">
								 <div class="modal-content">
								   <div class="modal-header">
									 <p class="heading lead">Sucesso</p>

									 <button type="button" class="close" data-dismiss="modal" aria-label="Close">
									   <span aria-hidden="true" class="white-text">&times;</span>
									 </button>

								   </div>

								   <div class="modal-body">
									 <div class="text-center">
									   <i class="fas fa-check fa-4x mb-3 animated rotateIn"></i>
									   <p>Cadastro excluído com sucesso!!!</p>
									 </div>
								   </div>
									
								   <div class="modal-footer justify-content-center">
									 <a type="button" class="btn btn-outline-success waves-effect" data-dismiss="modal">Fechar</a>
								   </div>
								   
								 </div>
							   </div>
							</div>

							 <div class="modal fade" id="centralModalDanger" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"aria-hidden="true">
								<div class="modal-dialog modal-notify modal-danger" role="document">
									 <!--Content-->
									 <div class="modal-content">
									   <!--Header-->
									   <div class="modal-header">
										 <p class="heading lead">Erro</p>

										 <button type="button" class="close" data-dismiss="modal" aria-label="Close">
										   <span aria-hidden="true" class="white-text">&times;</span>
										 </button>
									   </div>

									   <!--Body-->
									   <div class="modal-body">
										 <div class="text-center">
										   <i class="fas fa-times fa-4x mb-3 animated rotateIn"></i>
										   <p>Erro , tente novamente mais tarde!!!</p>
										 </div>
									   </div>

									   <!--Footer-->
									   <div class="modal-footer justify-content-center">
										 <a type="button" class="btn btn-outline-danger waves-effect" data-dismiss="modal">Fechar</a>
									   </div>
									 </div>
									 <!--/.Content-->
								</div>
							</div>

							<div class="modal fade" id="erroCad" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"aria-hidden="true">
								<div class="modal-dialog modal-notify modal-danger" role="document">
								 <!--Content-->
									<div class="modal-content">
									
									   <!--Header-->
										<div class="modal-header">
										 <p class="heading lead">Erro</p>
											<button type="button" class="close" data-dismiss="modal" aria-label="Close">
											   <span aria-hidden="true" class="white-text">&times;</span>
											</button>
										</div>

									   <!--Body-->
									   <div class="modal-body">
										 <div class="text-center">
										   <i class="fas fa-times fa-4x mb-3 animated rotateIn"></i>
										   <p>Erro ao fazer cadastrado, email já foi cadastrado no sistema</p>
										 </div>
									   </div>

									   <!--Footer-->
									   <div class="modal-footer justify-content-center">
										 <a type="button" class="btn btn-outline-danger waves-effect" data-dismiss="modal">Fechar</a>
									   </div>
									</div>
								 <!--/.Content-->
								</div>
							</div>
						
							<div class="modal fade" id="editarErro" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"aria-hidden="true">
								<div class="modal-dialog modal-notify modal-danger" role="document">
									<!--Content-->
									<div class="modal-content">
									
										<!--Header-->
										<div class="modal-header">
											<p class="heading lead">Erro</p>	
											<button type="button" class="close" data-dismiss="modal" aria-label="Close">
												<span aria-hidden="true" class="white-text">&times;</span>
											</button>
										</div>

										<!--Body-->
										<div class="modal-body">
											<div class="text-center">
												<i class="fas fa-times fa-4x mb-3 animated rotateIn"></i>
												<p>Erro ao editar cadastrado, tente novamente mais tarde!!!</p>
											</div>
										</div>
										
										<!--Footer-->
										<div class="modal-footer justify-content-center">
											<a type="button" class="btn btn-outline-danger waves-effect" data-dismiss="modal">Fechar</a>
										</div>
									</div>
									
									 <!--/.Content-->
								</div>
							</div>
		
								<div class="modal fade" id="excluirError" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"aria-hidden="true">
									<div class="modal-dialog modal-notify modal-danger" role="document">
										<!--Content-->
										<div class="modal-content">
										
											<!--Header-->
										<div class="modal-header">
											<p class="heading lead">Erro</p>
											<button type="button" class="close" data-dismiss="modal" aria-label="Close">
												<span aria-hidden="true" class="white-text">&times;</span>
											</button>
										</div>
				
											<!--Body-->
											<div class="modal-body">
												<div class="text-center">
													<i class="fas fa-times fa-4x mb-3 animated rotateIn"></i>
													<p>Erro ao tentar excluír cadastrado, tente novamente mais tarde!!!</p>
												</div>
											</div>

											<!--Footer-->
											<div class="modal-footer justify-content-center">
												<a type="button" class="btn btn-outline-danger waves-effect" data-dismiss="modal">Fechar</a>
											</div>
										</div>

										<!--/.Content-->
									</div>
								</div>
	</body>

</html>
