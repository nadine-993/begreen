			<?php
				include('dbconnection.php');
				session_start();
			?>

<!DOCTYPE HTML>
<html>
<head>
<title>New Petty Cash Request</title>
</head>
<body>
			<?php
			if(isset($_POST["submit"])){
				$desc=$_POST["desc"];
				$amount=$_POST["amount"];
				$date=$_POST["date"];
				$reqname=$_POST["reqname"];
				$curr=$_POST["curr"];
				$glcode=$_POST["glcode"];
				
				$accname=$_SESSION['empname'];
				$dep=$_SESSION['dep'];
				
				//Get Department's Rule
				$query = "SELECT * from rules where departmentid='$dep'";
				$statement=$connect->prepare($query);
				$statement->execute();
				$result=$statement->fetchAll();
				$approverid=0;
				$approveorder=0;
				foreach($result as $row){
					$approverid=$row['approverid'];
					$approveorder=$row['approveorder'];
					
				}
				//Get Approver Name
				$query="SELECT * from accounts where id='$approverid'";
				$statement=$connect->prepare($query);
				$statement->execute();
				$result=$statement->fetchAll();
				$approver=0;
				foreach($result as $row){
					$approver=$row['empname'];
				}
				//Petty Cash Request Query
				$query="insert into pettycashrequest values('','$accname','$dep','Requested', '$approver', '$approveorder', '$date')";
				echo $query;
				$statement = $connect->prepare($query);
				if($statement->execute()){
					$id=$connect->lastInsertId();
				//Petty Cash Details' Query
					$i=0;
					$item=1;
					$query= "insert into pettycashdetails values('', '$item', '$id', '$glcode[$i]', '$reqname[$i]', '$curr[$i]', '$amount[$i]', '$date', '$desc[$i]')";
					$i++;
					$item++;
					while($i<sizeof($desc)){
						$query= $query.",('', '$item', '$id', '$glcode[$i]', '$reqname[$i]', '$curr[$i]', '$amount[$i]', '$date', '$desc[$i]')";
						$i++;
						$item++;
					}
					$statement = $connect->prepare($query);
					echo $query;
					if($statement->execute())
						{
							echo $query."\n";
							echo "<h3 style='color:green;'>Petty Cash Added Successfully</h3>";
						}
					else
							echo "<h3 style='color:red;'>Error</h3>";
				}
				else echo "Error  in Petty Cash Request Query";
			}
				$query= "select * from glcode";
				$statement = $connect->prepare($query);
				$statement->execute();
				$result = $statement->fetchAll();
				$gldb="";
				foreach($result as $row){
					$gldb=$gldb. "<option value='".$row['account']."'>".$row['account']."&nbsp&nbsp|&nbsp&nbsp".$row['name']."</option>\n";
				}
			?>
<form method="post">
<input type="text" name="date" value="<?php echo date('yy-m-d H:i') ?>" hidden/>
<table>
<tr>
<td><input type="text" name="desc[]" placeholder="Description ....." required/></td>
<td><input type="number" name="amount[]" placeholder="Amount ....." required/></td>
<td><input type="text" name="reqname[]" placeholder="Requestor Name ....." required/></td>
<td><select name="curr[]">
	<option value="SYP" selected="selected">SYP</option>
	<option value="EUR">EUR</option>
	<option value="USD">USD</option>
</select>
</td>
<td><select name="glcode[]">
	<?php echo $gldb; ?>
</select>
</td>
</tr>
</table>
<input type="submit" value="Add" name="submit"/>
<input type="reset" value="Clear"/>
</form>

<a href="logout.php">Logout</a>

<a href="webpage3.html">Home</a>
</body>
</html>