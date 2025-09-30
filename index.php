<?php
include('dbconnection.php');
session_start();
if(isset($_SESSION['usertype'])){
	header('location:webpage3.html');
}
if(isset($_POST['username'])){
	$login=$_POST['username'];
	$password = $_POST['password'];
	$query= "select * from accounts where login = '".$login. "' and password = '".$password."'";
	$statement = $connect->prepare($query);
	$statement->execute();
	$count = $statement->rowCount();
	
	$currentdate=date("Y-m-d");
	$result = $statement->fetchAll();
	if($count > 0)
	{
		$query="select * from license ;";
		$statement1 = $connect->prepare($query);
		$statement1->execute();
		$res=$statement1->fetchAll();
		foreach($res as $row){
			$expiredate=$row['expiredate'];
		}
		foreach($result as $row)
		$_SESSION['id']=$row['id'];
		$_SESSION['occid'] = $row['occupationid'];
		$_SESSION['login']= $row['login'];
		$_SESSION['empname']= $row['empname'];
		$_SESSION['dep']=$row['departmentid'];
		$_SESSION['expiredate']=$expiredate;
		if($currentdate>$expiredate){
			echo phpAlert("your license has been expired, please contact system administrator to issue a new license");
		}
		else{
		$myfile = fopen("Log/login.txt", "a") or die("Unable to open file!");
					$txt = "Time ".date('H:i')."   Date ". date('Y-m-d')."----> Query requested is: ".$query."\n";
					fwrite($myfile, $txt);
					$txt = "	Username: ".$row['login']."\n"."	Employee Name: ".$row['empname']."\n----------------------------------\n";
					fwrite($myfile, $txt);
					fclose($myfile);
		header('location:Dashboard.php');
		}
	}
	else phpAlert('Username or Password is Invalid');
}
		
?>

<!DOCTYPE html>
<html>
<head>
<link href="css/stylelogin.css" rel="stylesheet">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">
<link rel="stylesheet" type="text/css" href="bootstrap-4.5.0-dist/css/bootstrap.min.css"/>
	<link rel="stylesheet" type="text/css" href="css/style3.css" />
	<link rel="icon" type="image" href= "./images/logo.png" />
</head>

<body style="background-color:#F7F7F7">

		<div class="container">
		
		<form method="post">
    <div class="login-box"  style="width:400px"; >
	<img src="./images/Logo.png" style="height: 170px ;width:310px;" >
		        <div class="form-item">   
				
			<input type="username" id="username" name="username" placeholder="Enter Username" required  />
			</div>
			<div class="form-item">
			
			<input type="password" id="Password" name="password" placeholder="Enter Password" required />
			</div>

			<p>
				<button type="submit" value="LOGIN" name="login"  class="btn btn-outline-dark"> Sign in </button>
			</p> 
			<a href="index.php" style="font-size:10px;">Forget your password?</a>

			</div>     		

	</div>
		</form> 
		
</body>

<nav class="navbar fixed-bottom ";>


  
    <a class="text-white" href="https://green.com/">Green.com</a>
  
        </nav>

</html>

