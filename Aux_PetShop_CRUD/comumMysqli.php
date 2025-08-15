<?php

session_start();

 $_SESSION["user"] = 'comosefazsiste02';

 $_SESSION["pass"] = 'csf3214';

 $_SESSION["host"] = 'mysql.comosefazsistemas.com.br';
 
 $_SESSION["port"] = 3306;
 
 $_SESSION["db"]   = 'comosefazsiste02';

 $link = mysqli_connect($_SESSION["host"], $_SESSION["user"], $_SESSION["pass"], $_SESSION["db"]);

if (!$link) {

    echo "Error: Unable to connect to MySQL." . PHP_EOL;

    echo "Debugging errno: " . mysqli_connect_errno() . PHP_EOL;

    echo "Debugging error: " . mysqli_connect_error() . PHP_EOL;

    exit;
}

/*

 mysql_connect( $_SESSION["host"], $_SESSION["user"], $_SESSION["pass"] );
 mysqli_set_charset( "utf8",mysql_connect( $_SESSION["host"], $_SESSION["user"], $_SESSION["pass"] ));
 
 // Seleciona banco de dados
 mysql_select_db( $_SESSION["db"] );

 //Executa variavel de grandes juncoes
 $sql_session   = "SET SESSION SQL_BIG_SELECTS=1;";
 $exec_sql_ses  = mysql_query($sql_session) or die (mysql_error());*/

?>