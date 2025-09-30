<!DOCTYPE HTML>
<html>
<head>
<title>Glitch Details</title>
</head>
<?php
				include('dbconnection.php');
				session_start();
				$user=$_SESSION['empname'];
				$dep=$_SESSION['dep'];
				?>
<body>
<table>
<tr>
<th>Item ID</th>
<th>Guest Name</th>
<th>Description</th>
<th>Recovery Note</th>
<th></th>
</tr>
<?php
				$id=$_GET['id'];
				$query="select * from glitchrequest where glitchesid='$id'";
				$statement=$connect->prepare($query);
				if($statement->execute()){
					$result=$statement->fetchAll();
					foreach($result as $row){
						echo "<tr>
						<td>".$row['itemid']."</td>
						<td>".$row['guestname']."</td>
						<td>".$row['desc']."</td>
						<td>".$row['recoverynote']."</td>
						</tr>
						";
					}
				}
?>
</table>

<a href="webpage3.php">Home</a>
</body>
</html>