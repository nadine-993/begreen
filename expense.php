<!DOCTYPE HTML>
<html>
<head>
<title>Expense Requests</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="stylesheet" type="text/css" href="css/style4.css" />
    <link
      rel="stylesheet"
      type="text/css"
      href="bootstrap-4.5.0-dist/css/bootstrap.min.css"
    />
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.10.1/jquery.min.js"></script>
</head>

<?php
	include('dbconnection.php');
	session_start();
	$user=$_SESSION['empname'];
	$dep=$_SESSION['dep'];
	$occid=$_SESSION['occid'];
	if(isset($_POST['pay'])){
		$id=$_POST['pay'];
		$query="UPDATE expense SET status='PAID' where id='$id';";
		$statement=$connect->prepare($query);
		if($statement->execute())
			echo "<h2>Request ID ".$id." has been PAID Successfully</h2>";
	}
	if(isset($_POST['approve'])){
		$id=$_POST['approve'];
		$order=$_POST['order'];
		$gdep=$_POST['dep'];
		$order--;
		$approverid=0;
		$approvername='';
		if ($order==0){
			$query="UPDATE expense SET status='Approved', approveorder='$order', approver='' where id='$id';";
		}
		else{
			//Get next Approver
				//Get approverid from rules
				$query="SELECT * FROM rules where departmentid='$gdep'";
				$statement=$connect->prepare($query);
				$statement->execute();
				$result=$statement->fetchAll();
				foreach($result as $row){
					if($row['approveorder']==$order)
						$approverid=$row['approverid'];
				}
				//Get Approver Name from Accounts
				$query="SELECT * FROM accounts where id=$approverid";
				$statement=$connect->prepare($query);
				$statement->execute();
				$result=$statement->fetchAll();
				foreach($result as $row){
					$approvername=$row['empname'];
				}
			$query="UPDATE expense SET status='Partially Approved', approver='$approvername', approveorder='$order' WHERE id='$id';";
		}
		$statement=$connect->prepare($query);
		if($statement->execute()){
			$query="INSERT INTO expenseactions values('','$id','$user','$occid','$dep',DEFAULT)";
			$statement=$connect->prepare($query);
			$statement->execute();
			echo "<h2>Request ID ".$id." has been approved Successfully</h2>";
		}
	}
	elseif (isset($_POST['reject'])) {
    $id = $_POST['reject'];
    $order = 0;
    $query = "UPDATE Expense SET status='Rejected', approver='$order' where id='$id';";
    $statement = $connect->prepare($query);
    if ($statement->execute()) {
        echo PhpAlert("Expense number " . $id . " has been rejected successfully..");
    } else
        echo PhpAlert("couldn't reject the request");
 
} 
?>
<body>
 <nav class="navbar fixed-top navbar-expand-lg navbar-dark indigo" style="background-color: teal; height: 100px;">
              <a class="navbar-brand" href="webpage3.php" style="font-size:md-form ; font-family:Grotham pro";><strong>FOUR SEASONS  <br> &nbsp; &nbsp; &nbsp; &nbsp;&nbsp;&nbsp;HOTEL DAMASCUS</br></strong></a>
      
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav mr-auto">
            <li class="nav-item active">
              <img src="./images/fsh_logo.png" height="75px"; width="60px";>
            </li>
           
          </ul>
        </div> 
        <form class="form-inline my-1">
		
          <div class="md-form form-sm my-0" style="margin-right:40px;">
           <input class="form-control mr-sm-1" type="text" placeholder="Search" id="mySearch" onkeyup="search()" aria-label="Search"/>
          </div>
                  <a href="index.php" style="color:white">Log Out </a>

        </form>
		</nav>
		
		
		
		<div class="container" style="margin-top:100px"; >
	
	</div>
	        <div class = "table-responsive" >
	<table class="table table-hover table-sm"  id="myTable">
	 <thead>
	 <tr>
	 <th>ID</th>
	 <th>Requested By</th>
	 <th>Requested To</th>
	 <th>Department</th>
	 <th>GL Code</th>
	 <th>Meals</th>
	 <th>Hotel Room Charge</th>
	 <th>Car Rental</th>
	 <th>Fuel</th>
	 <th>Parking</th>
	 <th>Taxi</th>
	 <th>Tips</th>
	 <th>Other</th>
	 <th>Date</th>
	 <th>Total</th>
	 <th>Currency</th>
	 <th>Status</th>
	 <th>Approver</th>
	 </tr>
	 </thead>
       <tbody id="tbody">
<?php

                    // Get the current page number of view
                    if (!isset ($_GET['page']) ) {
                        $page = 1;
                    } else {
                        $page = $_GET['page'];
                    }

                    // Pagination Formula
                    $results_per_page = 25;
                    $page_first_result = ($page-1) * $results_per_page;



				if($dep=="Finance" || $dep=="Information Technology"){
					$query="select * from expense   order by id desc";
					?>
<?php
				}
				elseif($dep=="Rooms")
				$query= "select* from expense where  ( department='Rooms' or department='Front Office' or department='Reservations' or department='Laundry' 
				or department='Guest Service' or department='SPA' or department='Housekeeping') order by id desc";
				elseif($dep=="Sales and Marketing")
				$query= "select* from expense where  ( department='Sales' or department='Catering' or department='Social Media') order by id desc";
				else{
					$query="select * from expense where (department='$dep')order by id desc";
				}
				$statement=$connect->prepare($query);
				if($statement->execute()){
					$result=$statement->fetchAll();
                    $number_of_results = count($result);
                    //determine the total number of pages available
                    $number_of_pages = ceil ($number_of_results / $results_per_page);
                    $query = $query . " LIMIT " . $page_first_result . ',' . $results_per_page;
                    $statement = $connect->prepare($query);
                    $statement->execute();
                    $result = $statement->fetchAll();
					foreach($result as $row){
						echo "<tr>
	<td>".$row['id']."</td>
	<td>".$row['reqaccount']."</td>
	<td>".$row['requestor']."</td>
	<td>".$row['department']."</td>
	<td>".$row['glcode']."</td>
	<td>".$row['meals']."</td>
	<td>".$row['hotelroomcharge']."</td>
	<td>".$row['carrental']."</td>
	<td>".$row['fuel']."</td>
	<td>".$row['parking']."</td>
	<td>".$row['taxi']."</td>
	<td>".$row['tips']."</td>
	<td>".$row['other']."</td>
	<td>".$row['date']."</td>
	<td>".$row['total']."</td>
	<td>".$row['currency']."</td>
	<td>".$row['status']."</td>
	<td>".$row['approver']."</td>";
	if($row['status']!='PAID' && $row['approver']==$user){
		echo "
	<form method='POST'>
	<input type='hidden' name='status' value='".$row['status']."'/>
	<input type='hidden' name='approver' value='".$row['approver']."'/>
	<input type='hidden' name='dep' value='".$row['department']."'/>
	<input type='hidden' name='order' value='".$row['approveorder']."'/>
	<td><button class='btn btn-success' type='submit' name='approve' value='".$row['id']."'>Approve</button></td>
	<td><button class='btn btn-danger' type='submit' name='reject' value='".$row['id']."'>Reject</button></td>
	
	</form>";
	}
	elseif($row['status']=='Approved' && $occid=='General Cashier'){
		echo '	<form method="POST"><td><button class="btn btn-outline-danger" type="submit" name="pay" value="'.$row['id'].'">PAY</button></td></form>';
	}
	elseif($row['status']=='PAID'){
		echo "<td><form method='POST' target='_blank' action='printExpense.php'>
		<input type='hidden' name='department' value='".$row['department']."'/>
		<input type='hidden' name='requestor' value='".$row['requestor']."'/>
		<input type='hidden' name='date' value='".$row['date']."'/>
		<button type='submit' class='btn btn-info' name='print' value='".$row['id']."'>Print</button></form>
		</td>
		";
	}
	$query2="SELECT * FROM expenseattachs WHERE expenseid='".$row['id']."'";
	$statement2=$connect->prepare($query2);
	if($statement2->execute()){
		$result2=$statement2->fetchAll();
		foreach($result2 as $row){
			echo "<td><a class='btn btn-outline-warning' href='".$row['path']."' target='_blank' >Attachement</a></td>";
		}
	}
	
	elseif($row['status']=='Rejected'){
		echo "
		<input type='hidden' name='department' value='".$row['department']."'/>
		<input type='hidden' name='requestor' value='".$row['requestor']."'/>
		<input type='hidden' name='date' value='".$row['date']."'/>
		
		</td>
		";
	}
	
	else echo "
<td></td>";
	echo "
</tr>
";
					}
				} else {
				    $number_of_pages = 0 ;
                }
?>
</tbody>
</table>
            </div>
			<div class="d-flex justify-content-end">
    <?php
        if($number_of_pages > 0) {
        echo "<span>Results Pages: </span>";
        }
		$i=$page;
		
		if($page>1){
			if($i<$number_of_pages){
				
			$n=$i+1;
			$p=$i-1;
			echo "
				<form method='GET'>
					<button class='mx-2 btn btn-outline-dark' name='page' value='$p'>Previous Page</button>
				</form>
				<form method='GET'>
					<button class='mx-2 btn btn-outline-dark' name='page' value='$n'>Next Page</button>
				</form>
				";
			}
			else{
				$p=$i-1;
				echo "
				<form method='GET'>
					<button class='mx-2 btn btn-outline-dark' name='page' value='$p'>Previous Page</button>
				</form>";
			}
				
		}
		else{
			$n=$i+1;
			echo "
			<form method='GET'>
                <button class='mx-2 btn btn-outline-dark' name='page' value='$n'>Next Page</button>
            </form>
			";
		}
	
        
    ?>
</div>

<script src="js/script.js"></script>
</body>
</html>
