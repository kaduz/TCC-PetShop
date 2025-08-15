<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Registrar Usuario</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
		<style>
			h1 {
				color: green;
			}
	  
			h2,
			h3 {
				font-family: Impact;
			}
	  
			body {
				text-align: center;
			}
		</style>
</head>

<body class="bg-gradient-primary">

    <div class="container">

        <div class="card o-hidden border-0 shadow-lg my-5">
            <div class="card-body p-0" style="height:25rem;">
                <!-- Nested Row within Card Body -->
                <div class="row">
                    <div class="col-lg-5 d-none d-lg-block bg-register-image"></div>
                    <div class="col-lg-7">
                        <div class="p-5">
                            <div class="text-center">
                                <h1 class="h4 text-gray-900 mb-4">Crie uma Conta!</h1>
                            </div>
							
                            <form class="needs-validation" autocomplete="off" method="post" class="ajax_form" action="Login_CRUD/Register_CAD.php">
                                <div class="form-group row">
								<label>Nome de Usuario</label>
                                    <div class="col-sm-6 mb-3 mb-sm-0">
                                        <input type="text" class="form-control" name="nome" id="nome" placeholder="Nome do Usuario">
                                    </div> 
                                </div>
                                <div class="form-group row">
									<label>E-mail</label>
										<div class="col-sm-4">
										<input type="email" class="form-control" name="login" id="login" placeholder="Seu E-mail">
									</div>
									<!--<div class="col-md-2 fileUpload ">
										<label for="foto">Foto</label><br>
											<div class="fileUpload btn btn-light" > 
											<input type="file"  name="foto" id="foto" class="upload" accept="image/*"  onchange="previewFile(this);"/> 
										</div>
									</div>-->
								</div>
                                <div class="form-group row">
								<label>Senha</label>
                                    <div class="col-sm-4">
                                        <input type="password" class="form-control" name="senha" id="senha" placeholder="Insira uma Senha">
                                    </div>
                                    <div class="col-sm-4">
                                        <input type="password" class="form-control" name="senha" id="senha" placeholder="Repita a Senha">
                                    </div>
                                </div>
								<div align="center">
                                <button href="Aux_Login.php" type="submit" value="Cadastrar" id="cadastrar" name="cadastrar" class="btn btn-outline-primary ">
                                    Registrar
                                </button>
								</div>
                            </form>
                            <hr>
                           
                            <div class="text-center">
                                <a class="small" href="Aux_Login.php">Ja tem uma conta?</a>
                            </div>
                        </div>
                    </div>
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

</body>

</html>