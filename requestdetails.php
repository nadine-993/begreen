<!DOCTYPE HTML>
<html>
<head>
<title>Petty Cash Details</title>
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
<th>GL-Code</th>
<th>Currency</th>
<th>Description</th>
<th></th>
</tr>
<?php
				$id=$_GET['id'];
				$query="select * from pettycashdetails where pettycashid='$id'";
				$statement=$connect->prepare($query);
				if($statement->execute()){
					$result=$statement->fetchAll();
					foreach($result as $row){
						echo "<tr>
						<td>".$row['itemid']."</td>
						<td>".$row['glcode']."</td>
						<td>".$row['currency']."</td>
						<td>".$row['description']."</td>
						</tr>
						";
					}
				}
?>
</table>

<a href="webpage3.php">Home</a>
</body>
</html>