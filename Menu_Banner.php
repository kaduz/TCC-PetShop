<?
session_start();

require("conexao.php");

if(!isset($_SESSION)) {
	session_start();
}	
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
	
	.fileUpload {
    position: relative; 
    overflow: hidden; 
    margin: 5px; 
	}
	.fileUpload input.upload { 
		position: absolute; 
		top: 0; 
		height: 210px;
		right: 0; 
		margin: 0; 
		padding: 0; 
		font-size: 20px; 
		cursor: pointer; 
		opacity: 0; 
		filter: alpha(opacity=0); 
	}
	</style>

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper" class="mosca">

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
			<li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseOpcoes" aria-expanded="true" aria-controls="collapseOpcoes">
                   <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="text-warning bi bi-gear-fill" viewBox="0 0 16 16">
						<path d="M9.405 1.05c-.413-1.4-2.397-1.4-2.81 0l-.1.34a1.464 1.464 0 0 1-2.105.872l-.31-.17c-1.283-.698-2.686.705-1.987 1.987l.169.311c.446.82.023 1.841-.872 2.105l-.34.1c-1.4.413-1.4 2.397 0 2.81l.34.1a1.464 1.464 0 0 1 .872 2.105l-.17.31c-.698 1.283.705 2.686 1.987 1.987l.311-.169a1.464 1.464 0 0 1 2.105.872l.1.34c.413 1.4 2.397 1.4 2.81 0l.1-.34a1.464 1.464 0 0 1 2.105-.872l.31.17c1.283.698 2.686-.705 1.987-1.987l-.169-.311a1.464 1.464 0 0 1 .872-2.105l.34-.1c1.4-.413 1.4-2.397 0-2.81l-.34-.1a1.464 1.464 0 0 1-.872-2.105l.17-.31c.698-1.283-.705-2.686-1.987-1.987l-.311.169a1.464 1.464 0 0 1-2.105-.872l-.1-.34zM8 10.93a2.929 2.929 0 1 1 0-5.86 2.929 2.929 0 0 1 0 5.858z"/>
					</svg>
                    <span class="text-white"><b>Opções</b></span>
                </a>
                <div id="collapseOpcoes" class="collapse" aria-labelledby="headingOpcoes"
                    data-parent="#accordionSidebar">
                    <div class="bg-gradient-dark py-2 collapse-inner rounded">
                        <h6 class=" text-light collapse-header"><b>Categorias</b></h6>
                        <a class="text-warning collapse-item" href="Menu_Banner.php">Banners</a>
                        <!--<a class="text-warning collapse-item" href="Pet_TABLE.php">Animais</a>
                        <a class="text-warning collapse-item" href="Prod_TABLE.php">Mercadorias</a>-->
                    </div>
                </div>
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
                                <span class="mr-2 d-none d-lg-inline text-light small">Carlos Marques</span>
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
                    <div id="PageContent">
						<div class="col-md">
							<h1 class="alert alert-danger form-row justify-content-center">Upload Banners</h1>
						</div>
						<div class="card border border-danger">
							<div class="card-body">
								<form class="needs-validation" autocomplete="off" method="post" class="ajax_form" action="Aux_PetShop_CRUD/Aux_PetShop_CAD.php" enctype="multipart/form-data">
									<div align="center">
									   <h5><b>Upload Banners</b></h5>
									</div>
									</br>
									
									<div class="row justify-content-center">
										<label>Titulo</label>
										<div class="col-md-2">
											<input name="titulo" type="text" placeholder="Informe um tintulo" class="form-control" id="titulo" ></input>
											<input class="form-control" type="hidden" name="id" id="id" maxlength="100"  value="<?echo $row['id']?>">
										</div>
									</div>
									
									</br>
									
									<div class="row justify-content-center">
										<div class="col-md-4 fileUpload ">
											<label for="arquivo">Banner</label><br>
											<div class="fileUpload btn btn-light" > 
												<span><img src="https://img.icons8.com/material-sharp/60/000000/imac-picture.png"/></span>
												<input type="file" required name="arquivo" id="arquivo" class="upload" accept="image/*"  onchange="previewFile(this);"/> 
											</div>
										</div>
									</div>
									<div class="row justify-content-center">
										<div class="col-md-4">
											<br><br> 
											<img id="previewImg2"  class="rounded float-end" src="https://img.icons8.com/android/140/000000/picture.png"class="border border-white"   src="" alt="">
										</div>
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
        </div>
    </div>

    </br>
	</br>
	</br>
	</br>
	</br>
	</br>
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

    <!-- Page level plugins -->
    <script src="vendor/chart.js/Chart.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="js/demo/chart-area-demo.js"></script>
    <script src="js/demo/chart-pie-demo.js"></script>

</body>

</html>