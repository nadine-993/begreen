<!DOCTYPE HTML>
<html>
<head>
<title>Create New Department</title>
<script>

function rulewriter(){
	emps=document.getElementsByClassName("acc");
	depid=document.getElementById("ruledepid").value;
	ruletable=document.getElementById("table");
	ruletable.innerHTML="";
	orderinput=document.getElementById("ordernum");
	ordernum=0;
	for(x=0;x<index;x++){
		if(rule[x].depid==depid)
		{
			for(x2=0;x2<emps.length;x2++){
				if(emps[x2].value==rule[x].approverid){
					ruletable.innerHTML+="<tr><td>"+rule[x].approveorder+"</td><td>"+emps[x2].text+"</td></tr>";
					ordernum=Number(rule[x].approveorder)+1;
				}
			}
		}
	}
	if(ordernum>0)
		orderinput.value=ordernum;
	else
		orderinput.value=1;
}
function filter(){
	depid=document.getElementById("depid").value;
	showusers=document.getElementsByClassName(depid);
	hideusers=document.getElementsByClassName("acc");
	for(i=0;i<hideusers.length;i++){
		hideusers[i].setAttribute("hidden",true);
	}
	for(i=0;i<showusers.length;i++){
		showusers[i].removeAttribute("hidden");
	}
	
}

</script>
</head>
<?php
include('dbconnection.php');
session_start();
if(isset($_POST['submit'])){
	$depid=$_POST['depid'];
	$approverid=$_POST['approverid'];
	$ordernum=$_POST['ordernum'];
	$query="INSERT INTO rules values('','$depid','$approverid','$ordernum')";
	$statement=$connect->prepare($query);
	if($statement->execute())
		echo "<h2>New Rule has been added Successfully</h2>";
	else
		echo "<h2>Error</h2>";
}
?>
<body>
<form method="POST">
<?php
$query="select * from departments";
$statement=$connect->prepare($query);
if($statement->execute()){
	
	$result = $statement->fetchAll();
	echo "<p>Rule for Department</p><select id='ruledepid' name='depid' onchange='rulewriter()'>
	<option></option>";
	foreach($result as $row){
		echo "<option value='".$row['department']."'>".$row['department']."</option>\n";
	}
	echo "</select>";
}
	echo "<p>Signee Department</p><select id='depid' name='depid1' onchange='filter()'>
	<option></option>";
	foreach($result as $row){
		echo "<option value='".$row['department']."'>".$row['department']."</option>\n";
	}
	echo "</select>";
?>
</select>
<select name="approverid">
<option class='acc '></option>
<?php

$query="select * from accounts";
$statement=$connect->prepare($query);
if($statement->execute()){
	$result = $statement->fetchAll();
	foreach($result as $row){
		echo "<option class='acc ".$row['departmentid']."' value='".$row['id']."' hidden>".$row['empname']."</option>\n";
	}
}
?>
</select>
<input id="ordernum" type="text" name="ordernum" hidden/>
	<input type="submit" value="Add" name="submit"/>
	<input type="reset" value="Clear"/>
</form>
<?php
$query="SELECT * from rules";
$statement=$connect->prepare($query);
$statement->execute();
$result=$statement->fetchAll();
?>
<script>
var rule = new Object;
index=0;
<?php
foreach($result as $row){
	echo "rule[index]={id:'".$row['id']."',
		depid:'".$row['departmentid']."',
		approverid:'".$row['approverid']."',
		approveorder:'".$row['approveorder']."'};
index++;
";
}
?>
</script>
<table>
<thead>
<tr>
<th>Approver Order</th>
<th>Approver Name</th>
</tr>
</thead>
<tbody id="table">
</tbody>
</table>
</body>
</html>