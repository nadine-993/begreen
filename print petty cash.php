<?php
include('dbconnection.php');
session_start();
if(!isset($_POST["print"])){
	echo phpAlert("Faild to retrive Printable Document. You will be redirected to current requests page","requests.php");
}
else{
	$reqid=$_POST["print"];
	$dep=$_POST['department'];
	$requestor=$_POST['requestor'];
	$date=$_POST['date'];
	$query="select * from pettycashdetails where pettycashid='$reqid'";
	$total=0;
	$statement=$connect->prepare($query);
	if($statement->execute()){
		$result=$statement->fetchAll();
	}
}	
?>
<!DOCTYPE HTML>
<html>
<head>
<title>Print Petty Cash</title>
<link href="css/print.css" rel="stylesheet"/>
</head>
<body>
<div align="center">
<button id="printButton" onclick="printPage()">Print</button>
</div>
<div id="header">
<h3>Petty Cash Request</h3>
</div>
<div id="info">
<table width="100%" style="margin-top:50px;">
<tr>
<td style='text-align:center;' width="50%" colspan="5">Request Date: <?php echo $date; ?></td>
</tr>
<tr>
<td>Department:</td>
<td><?php echo $dep; ?></td>
<td width="200px"></td>
<td style='text-align:"right";'>Requested By:</td>
<td><?php echo $requestor; ?></td>
</tr>
</table>
</div>
<div id="requestdetails">
<table border="thin" width="100%" id="tbl"  style="margin-top:100px;border-collapse: collapse;">
			<tr>
				<th>Item ID</th>
				<th>GL-Code</th>
				<th>Currency</th>
				<th>Description</th>
				<th>Amount</th>
			</tr>
			<?php 
			foreach($result as $row){
				echo "	<tr style='text-align:center;'>
					<td>".$row['itemid']."</td>
					<td>".$row['glcode']."</td>
					<td>".$row['currency']."</td>
					<td>".$row['description']."</td>
					<td>".$row['amount']."</td>
			</tr>";
			$total+=$row['amount'];
		}
		?>
<tr><td style='text-align:right;' colspan="4">TOTAL:</td><td style='text-align:center;'><?php echo $total; ?></td>
</table>
</div>
<div id="footer " style="position: absolute;
  width:21cm;
  top: 20.5cm;">
<table style= "width:100%; text-align: center">
<?php
$query="SELECT * FROM pettycashactions where pettycashid='$reqid'";
$statement=$connect->prepare($query);
$statement->execute();
$signees=array();
$signs=array();
$dates=array();
$occs=array();
$deps=array();
$i=0;
$result=$statement->fetchAll();
foreach($result as $row){
		$signees[$i]=$row['approver'];
		$dates[$i]=$row['date'];
		$occs[$i]=$row['occupation'];
		$deps[$i]=$row['department'];
		$query="SELECT * FROM accounts where empname='$signees[$i]'";
		$statement=$connect->prepare($query);
		$statement->execute();
		$result2=$statement->fetchAll();
		foreach($result2 as $row){
			$signs[$i]=$row['signature'];
			$i++;
		}
}
?>
<tr>
<?php
for($index=0;$index<$i;$index++){
	echo "<th>".$deps[$index]."</th>";
}
?>
</tr>
<tr>
<?php
for($index=0;$index<$i;$index++){
	echo "<th>".$signees[$index]."</th>";
}
?>
</tr>
<tr>
<?php
for($index=0;$index<$i;$index++){
	echo "<th>".$occs[$index]."</th>";
}
?>
</tr>
<tr>
<?php
for($index=0;$index<$i;$index++){
	echo "<td>".$dates[$index]."</td>";
}
?>
</tr>
<tr>
<?php
for($index=0;$index<$i;$index++){
	echo "<td><img src='".$signs[$index]."' width='100px' alt='signature'/></td>";
}
?>
</tr>
</table>

</div>
<script>
function printPage(){
	btprint=document.getElementById("printButton");
	btprint.style.display="none";
	window.print();
	btprint.style.display="block";
}
</script>
</body>
</html>
