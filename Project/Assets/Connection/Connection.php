<?php 
$server = "localhost";
$username = "root";
$password = "";
$db = "db_groovegate";

$Con  = mysqli_connect($server, $username, $password, $db);
if(!$Con)
{
	echo "Connection Error";
	
	}

?>