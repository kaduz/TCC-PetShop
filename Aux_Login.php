<!DOCTYPE html>
<html lang="pt-br">

<?
include("Connexao.php");

	if(isset($_POST['email']) || isset($_POST['senha'])){
		if(strlen($_POST['email']) == 0) {
			echo"Preencha seu E-mail";
	}else if(strlen($_POST['senha']) == 0) {
		echo"Preencha sua senha";
	}else{
	$email= $mysqli->real_escape_string($_POST['email']);
	$senha= $mysqli->real_escape_string($_POST['senha']);
	
	$sql_code = "SELECT * from pet_login where email='$email' AND senha='$senha'";
	$sql_query = $mysqli->query($sql_code) or die("Falha na execução do codigo SQL:".$msqli->error);
	
	$quantidade = $sql_query->num_rows;
	
	if($quantidade == 1) {
		
		$usuario = $sql_query->fetch_assoc();
		
		if(!isset($_SESSION)) {
				session_start();
		}	
		
		$_SESSION['id'] = $usuario['id'];
		$_SESSION['nome'] = $usuario['nome'];
		
		header("location: index.php");
	}else{
		echo"<div class='alert alert-danger'>
		Falha ao logar! E-mail ou senha incorretos
		</div>";
}	
}
}
?>

    <head>

        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta name="description" content="">
        <meta name="author" content="">
       
          
         <title>LOGIN</title>
         <link rel="shortcut icon" href="img/LogoPet.png" type="image/x-icon" />
        
        
       <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.11/jquery.mask.min.js"></script>
            <link rel="stylesheet" href="http://code.jquery.com/ui/1.9.2/themes/base/jquery-ui.css" />
            <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.0/css/bootstrap.min.css" rel="stylesheet">
            
            <link rel="icon" href="/docs/5.2/assets/img/favicons/favicon-32x32.png" sizes="32x32" type="image/png">
            
             <!--<link href="css_principal/sb-admin-2.min.css" rel="stylesheet">
            <link href="css_md/addons/datatables.min.css" rel="stylesheet">-->

            <!-- Latest compiled and minified JavaScript -->
            <script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/js/bootstrap-select.min.js"></script>

            <!-- (Optional) Latest compiled and minified JavaScript translation files 
            <script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/js/i18n/defaults-*.min.js"></script>-->

                <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
                <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
        <style>
          .gradient-custom {
          /* fallback for old browsers */
          background: #6a11cb;

          /* Chrome 10-25, Safari 5.1-6 */
          background: -webkit-linear-gradient(to right, rgba(106, 17, 203, 1), rgba(37, 117, 252, 1));

          /* W3C, IE 10+/ Edge, Firefox 16+, Chrome 26+, Opera 12+, Safari 7+ */
          background: linear-gradient(to right, rgba(106, 17, 203, 1), rgba(37, 117, 252, 1))
          }
          * {
                  -webkit-box-sizing: border-box;
                      -moz-box-sizing: border-box;
                      box-sizing: border-box;
                  }

                  .buttons {
                      margin: 10%;
                      text-align: center;
                  }

              .btn-hover {
                  width: 200px;
                  font-size: 16px;
                  font-weight: 600;
                  color: #fff;
                  cursor: pointer;
                  margin: 10px;
                  height: 55px;
                  text-align:center;
                  border: none;
                  background-size: 300% 100%;

                  border-radius: 50px;
                  moz-transition: all .4s ease-in-out;
                  -o-transition: all .4s ease-in-out;
                  -webkit-transition: all .4s ease-in-out;
                  transition: all .4s ease-in-out;
              }

              .btn-hover:hover {
                      background-position: 100% 0;
                      moz-transition: all .4s ease-in-out;
                      -o-transition: all .4s ease-in-out;
                      -webkit-transition: all .4s ease-in-out;
                      transition: all .4s ease-in-out;
              }

              .btn-hover:focus {
                      outline: none;
              }

              .btn-hover.color-1 {
                      background-image: linear-gradient(to right, #fc6076, #ff9a44, #ef9d43, #e75516);
                box-shadow: 0 4px 15px 0 rgba(252, 104, 110, 0.75);
              }
     
      .bd-placeholder-img {
        font-size: 1.125rem;
        text-anchor: middle;
        -webkit-user-select: none;
        -moz-user-select: none;
        user-select: none;
      }

      @media (min-width: 768px) {
        .bd-placeholder-img-lg {
          font-size: 3.5rem;
        }
      }
    </style>

    
    <!-- Custom styles for this template -->
    <link href="signin.css" rel="stylesheet">
    </head>
            <section class="vh-100 gradient-custom">
                <div class="container py-3 h-100">
                    <div class="row d-flex justify-content-center align-items-center h-100">
                        <div class="col-12 col-md-8 col-lg-6 col-xl-5">
                            <div class="card bg-dark text-white" style="border-radius: 1rem;">
                                <div class="card-body p-4 text-center">
                                    <div class="text-center">
                                        <img src="img/undraw_dog_re_is6r.svg"style="width: 185px;" alt="logo">
                                        <h2 class="mt-1 mb-5 pb-1">Login</h2>
                                    </div>
                                    <form class="user" autocomplete="off" method="post" class="ajax_form" action="">
										<div class="form-floating">
										<label for="floatingInput">Endereço de Email</label>
											<input type="email" id="email" name="email" class="form-control" placeholder="Usuario"/>
										</div>
										<div class="form-floating">
										<label for="floatingPassword">Senha</label>
											<input type="password" id="senha" name="senha" class="form-control" placeholder="Senha" />
										</div>
</br>
										<div class="checkbox mb-3">
											<label>
												<input type="checkbox" value="remember-me"> Remember me
											</label>
										</div>
										<button class="w-100 btn btn-lg btn-outline-primary" type="submit">Entrar</button>
										<p class="mt-5 mb-3 text-muted">&copy; 2010–2022</p>
                                        <!--<div class="mb-md-5 mt-md-4 pb-5">
											<div class="row form-group">
												<label>Email</label>
												<div class="col-md-5">
													<input type="email" id="email" name="email" class="form-control" placeholder="Usuario"/>
												</div>
											</div>
											<div class="row form-group">
												<label>Senha</label>
												<div class="col-md-5">
												<input type="password" id="senha" name="senha" class="form-control" placeholder="Senha" />
												</div>
											</div>
											<div class="form-group">
												<div class="custom-control custom-checkbox small">
													<input type="checkbox" class="custom-control-input" id="customCheck">
													<label class="custom-control-label" for="customCheck">Remember
														Me</label>
												</div>
											</div>
											</br>
												<button class="btn-hover color-1 btn-md px-2" type="submit">Login</button>
										</div>-->
										<div class="text-center">
											<a class="small" href="Aux_Register.php">Crie um conta!</a>
										</div>
                                    </form>
									
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
<!--<body class="bg-gradient-primary">

    <div class="container">

            <!-- Outer Row 
            <div class="row justify-content-center">

                <div class="col-xl-10 col-lg-12 col-md-9">

                    <div class="card o-hidden border-0 shadow-lg my-5">
                        <div class="card-body p-0">

                            <!-- Nested Row within Card Body 
                        <div class="row">
                            <div class="col-lg-6 d-none d-lg-block bg-login-image"></div>
                                <div class="col-lg-6">
                                    <div class="p-5">
                                        <div class="text-center">
                                            <h1 class="h4 text-gray-900 mb-4">Bem vindo de volta!</h1>
                                        </div>
                                        <form class="user">
                                            <div class="form-group">
                                                <input type="email" class="form-control form-control-user"
                                                    id="exampleInputEmail" aria-describedby="emailHelp"
                                                    placeholder="Entre com seu Email">
                                            </div>
                                            <div class="form-group">
                                                <input type="password" class="form-control form-control-user"
                                                    id="exampleInputPassword" placeholder="Password">
                                            </div>
                                            <div class="form-group">
                                                <div class="custom-control custom-checkbox small">
                                                    <input type="checkbox" class="custom-control-input" id="customCheck">
                                                    <label class="custom-control-label" for="customCheck">Remember
                                                        Me</label>
                                                </div>
                                            </div>
                                            <a href="index.html" class="btn btn-primary btn-user btn-block">
                                                Login
                                            </a>
                                            <hr>
                                        </form>
                                        <hr>
                                        <div class="text-center">
                                            <a class="small" href="forgot-password.html">Esqueceu a Senha?</a>
                                        </div>
                                        <div class="text-center">
                                            <a class="small" href="register.html">Crie um conta!</a>
                                        </div>
                                    </div>
                                </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>-->

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

</body>

</html>