<?php

//logout.php

session_start();

$myfile = fopen("Log/login.txt", "a") or die("Unable to open file!");
	$txt = "Time ".date('H:i')."   Date ". date('Y-m-d')."---->\n";
	fwrite($myfile, $txt);
	$txt = "	Username: ".$_SESSION['login']."\n"."	Employee Name: ".$_SESSION['empname']."	Has Logged out.\n-------------------------------\n";
	fwrite($myfile, $txt);
	fclose($myfile);
session_destroy();
header('location:index.php');

?>