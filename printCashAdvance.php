<?php
include('dbconnection.php');
session_start();
if(!isset($_POST["print"])){
	echo phpAlert("Faild to retrive Printable Document. You will be redirected to current requests page","cashadvance.php");
}
else{
	$reqid=$_POST["print"];
	$dep=$_POST['department'];
	$requestor=$_POST['requestor'];
	$date=$_POST['date'];
	$query="select * from cashadvance where id='$reqid'";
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
<title>Print Cash Advance</title>
<link href="css/print.css" rel="stylesheet"/>
</head>
<body>
<div align="center">
<button id="printButton" onclick="printPage()">Print</button>
</div>
<div id="header">
<h3>Cash Advance Request</h3>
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
			<?php 
			foreach($result as $row){
				echo "<p style='font-size:large;margin-top:50px;'>I, <b style='text-decoration:underline;'>".$requestor."</b>, recognize receipt of <b style='text-decoration:underline;'>".$row['amount']." ".$row['currency']."</b> in the form of a Cash advance.  I authorize a payroll deduction of he entire amount from my next paycheck if I fail to clear this advance by returning the full amount of by submitting a fully approved petty cash voucher will full documentation and by returning cash balance (if any). If for any reason my employment is terminated before the last payment is collected, I approve the entire amount to be deducted from all wages that is owed to me.</p>";
				echo "<br/><br/><p>Cash advance purpose: <b style='text-decoration:underline;'>".$row['description']."</b></p>";
			}
		?>
</div>
<div id="footer " style="position: absolute;
  width:21cm;
  top: 20.5cm;">
<table style= "width:100%; text-align: center">
<?php
$query="SELECT * FROM cashadvanceactions where cashid='$reqid'";
$statement=$connect->prepare($query);
$statement->execute();
$signees=array();
$signs=array();
$occs=array();
$deps=array();
$dates=array();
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
