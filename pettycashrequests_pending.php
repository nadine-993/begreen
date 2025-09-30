<!DOCTYPE html>
<?php
include('dbconnection.php');
session_start();
$user = $_SESSION['empname'];
$dep = $_SESSION['dep'];
$occid = $_SESSION['occid'];

if(!empty($_POST['filter1'])){
	$filter1=$_POST['filter1'];
}
else{
	$filter1='';
}

if(!empty($_POST['filter2'])){
	$filter2=$_POST['filter2'];
}
else{
	$filter2='';
}
if(!empty($_POST['start_date'])){
	$start_date=$_POST['start_date'];
}
else{
	$start_date='';
}
if(!empty($_POST['end_date'])){
	$end_date=$_POST['end_date'];
}
else{
	$end_date='';
}

if (!isset ($_GET['page']) ) {
    $page = 1;
} else {
    $page = $_GET['page'];
}

$results_per_page = 25;
$page_first_result = ($page-1) * $results_per_page;

if (isset($_POST['approve'])) {
    $id = $_POST['approve'];
    $order = $_POST['order'];
    $gdep = $_POST['dep'];
    $order--;
    $approverid = 0;
    $approvername = '';
    if ($order == 0) {
        $query = "UPDATE pettycashrequest SET status='Approved', approveorder='$order', approver='General Cashier' where id='$id';";
    } elseif ($order > 0) {
        //Get next Approver
        //Get approverid from rules
        $query = "SELECT * FROM rules where departmentid='$gdep'";
        $statement = $connect->prepare($query);
        $statement->execute();
        $result = $statement->fetchAll();
        foreach ($result as $row) {
            if ($row['approveorder'] == $order)
                $approverid = $row['approverid'];
        }
        //Get Approver Name from Accounts
        $query = "SELECT * FROM accounts where id='$approverid'";
        $statement = $connect->prepare($query);
        $statement->execute();
        $result = $statement->fetchAll();
        foreach ($result as $row) {
            $approvername = $row['empname'];
        }

        $query = "UPDATE pettycashrequest SET status='Partially Approved', approveorder='$order', approver='$approvername' where id='$id';";
    } else {
        $query = "UPDATE pettycashrequest SET status='PAID',approver='' WHERE id='$id'";
    }
    $statement = $connect->prepare($query);
    if ($statement->execute()) {
        if ($order >= 0) {
            echo "<h2>Request ID " . $id . " has been approved Successfully</h2>";
            $query = "INSERT INTO pettycashactions values('','$id','$user','$occid','$dep',DEFAULT)";
            $statement = $connect->prepare($query);
            $statement->execute();
        } else
            echo "<h2>Request ID " . $id . " has been Marked as PAID Successfully</h2>";
    }
}  
if(isset($_POST['rejectnote'])){
	                  $id=$_POST['rejectnote'];
	                  $note=$_POST['note'];
	                $query="INSERT INTO pettynotes VALUES ('','$id','$note','$user', default)";
	               $statement=$connect->prepare($query);
	               if($statement->execute()){
		           echo phpAlert("Note Added");
	                              }
	                        else
		                   echo phpAlert ("$query");
					$order=0;
					$query1="UPDATE pettycashrequest SET status='Rejected', approveorder='' where id='$id';";
					$statement=$connect->prepare($query1);
					if($statement->execute()){
						echo PhpAlert("Petty Cash number ".$id." has been rejected successfully..");
					}
					else
						echo PhpAlert("couldn't reject the request");   
                       } 

if(isset($_POST['changepassword'])){
	$reqacc=$_SESSION ['empname'];
	$dep=$_SESSION['dep'];
	$id=$_SESSION['id'];
	$newpassword=$_POST['newpassword'];
	$confirmpassword=$_POST ['confirmpassword'];
	$query= "select password from accounts where id='$id'";
	if(($_POST["newpassword"])==($_POST["confirmpassword"])){
		$sql = "insert into changepassword values ('0','$reqacc','$dep','$newpassword','$confirmpassword', default)";
		$statement = $connect->prepare($sql);
		if ($statement -> execute ()){
			echo phpAlert ("Password Updated successfully");
			$query ="UPDATE accounts SET password ='$confirmpassword' where id='$id'";
			$statement = $connect  -> prepare ($query);
			$statement -> execute ();
		}
   }else{
	   echo phpAlert ("Password Not match");
	}      
}
?>
<html>
<head>
	<title>Petty Cash Requests</title>
	<meta name="viewport" content="width=device-width,initial-scale=1">
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.10.1/jquery.min.js"></script>
	<link rel="stylesheet" type="text/css" href="bootstrap-4.5.0-dist/css/bootstrap.min.css" />
	<link rel="stylesheet" href="css/stylesidebar.css">
	<link rel="stylesheet" type="text/css" href="css/style3.css"/>
	<link rel="stylesheet" href="css/styleheader.css">
	<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'/>
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"/>
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"/>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"/>
	<script>
		glfile=<?php echo "'GL Code/GLcode - ".$_SESSION['dep'].".json'"
		;?> 
		</script>

</head>
<body>
  <nav class="filter-header">
 <script>
function submitFilterForm() {
			document.getElementById("filter-form").submit();
		}
</script>
<div class="container">

	<form method="POST" id="filter-form" action="pettycashrequests_pending">
		<div class="filter-group">
			<select id="filter1" name="filter1" onchange="submitFilterForm()" >
			<option value="" selected disabled >Choose an option</option>
				<option value="" <?php if ($filter1 == '') { echo 'selected'; } ?>>All Departments</option>
				<option value="Admin and General" <?php if ($filter1 == 'Admin and General') { echo 'selected'; } ?>>Admin and General</option>
				<option value="Catering" <?php if ($filter1 == 'Catering') { echo 'selected'; } ?>>Catering</option>
				<option value="Em Sherif" <?php if ($filter1 == 'Em Sherif') { echo 'selected'; } ?>>Em Sherif</option>
				<option value="Engineering" <?php if ($filter1 == 'Engineering') { echo 'selected'; } ?>>Engineering</option>
				<option value="F&B" <?php if ($filter1 == 'F&B') { echo 'selected'; } ?>>F&B</option>
				<option value="F&B Kitchen" <?php if ($filter1 == 'F&B Kitchen') { echo 'selected'; } ?>>F&B Kitchen</option>
				<option value="F&B Stewarding" <?php if ($filter1 == 'F&B Stewarding') { echo 'selected'; } ?>>F&B Stewarding</option>
				<option value="Finance" <?php if ($filter1 == 'Finance') { echo 'selected'; } ?>>Finance</option>
				<option value="Front Office" <?php if ($filter1 == 'Front Office') { echo 'selected'; } ?>>Front Office</option>
				<option value="Guest Service" <?php if ($filter1 == 'Guest Service') { echo 'selected'; } ?>>Guest Service</option>
				<option value="Housekeeping" <?php if ($filter1 == 'Housekeeping') { echo 'selected'; } ?>>Housekeeping</option>
				<option value="Information Technology" <?php if ($filter1 == 'Information Technology') { echo 'selected'; } ?>>Information Technology</option>
				<option value="Laundry" <?php if ($filter1 == 'Laundry') { echo 'selected'; } ?>>Laundry</option>
				<option value="People and Culture" <?php if ($filter1 == 'People and Culture') { echo 'selected'; } ?>>People and Culture</option>
				<option value="Purchasing" <?php if ($filter1 == 'Purchasing') { echo 'selected'; } ?>>Purchasing</option>
				<option value="Reservations" <?php if ($filter1 == 'Reservations') { echo 'selected'; } ?>>Reservations</option>
				<option value="Room Service" <?php if ($filter1 == 'Room Service') { echo 'selected'; } ?>>Room Service</option>
				<option value="Rooms" <?php if ($filter1 == 'Rooms') { echo 'selected'; } ?>>Rooms</option>
				<option value="Sales" <?php if ($filter1 == 'Sales') { echo 'selected'; } ?>>Sales</option>
				<option value="Sales and Marketing" <?php if ($filter1 == 'Sales and Marketing') { echo 'selected'; } ?>>Sales and Marketing</option>
				<option value="Security" <?php if ($filter1 == 'Security') { echo 'selected'; } ?>>Security</option>
				<option value="Social Media" <?php if ($filter1 == 'Social Media') { echo 'selected'; } ?>>Social Media</option>
				<option value="SPA" <?php if ($filter1 == 'SPA') { echo 'selected'; } ?>>SPA</option>
			</select>
		</div>
		<div class="filter-group">
			<select id="filter2" name="filter2" onchange="submitFilterForm()">
			
			<option value="" selected disabled >Choose an option</option>
			<option value="" <?php if ($filter2 == '') { echo 'selected'; } ?>>All Status</option>
				<option value="Approved" <?php if ($filter2 == 'Approved') { echo 'selected'; } ?>>Approved</option>
				<option value="PAID" <?php if ($filter2 == 'PAID') { echo 'selected'; } ?>>Paid</option>
				<option value="Partially Approved" <?php if ($filter2 == 'Partially Approved') { echo 'selected'; } ?>>Partially Approved</option>
				<option value="Rejected" <?php if ($filter2 == 'Rejected') { echo 'selected'; } ?>>Rejected</option>
				<option value="Requested" <?php if ($filter2 == 'Requested') { echo 'selected'; } ?>>Requested</option>
			</select>
		</div>
		<div class="filter-group">
			<input type="date" id="start_date" name="start_date"  value="<?php echo $start_date; ?>" onchange="submitFilterForm()"/>
		</div>
		<div class="filter-group">
			<input type="date" id="end_date" name="end_date" value="<?php echo $end_date; ?>" onchange="submitFilterForm()"/>
		</div>
		</div>
	</form>
	<form class="form-inline my-1">
		<div class="dropdown">
		
  <button type="button" class="btn btn-outline-info dropdown-toggle"  data-toggle="dropdown"><?php echo $_SESSION['empname']; ?></button>
  <div class="dropdown-menu" style=background-color:white;>
       <button id="passwordbtn" name="changePassword" type="button" class="dropdown-item" >Change Password</button>
      <div class="dropdown-divider"></div>
      <a href="index.php" class="dropdown-item">Log Out</a>

						
			</div>
		 
	</form>
	</div> 
	</div>   
</nav>

			
<div class="sidebar">
    <div class="logo-details">
        <img src="./images/Logo2.png" >
        <span class="logo_name">Green</span>
    </div>
    <div class="container-sidebar">
		<ul>
			<li>
				<a href="Dashboard.php">
					<i class='bx bx-grid-alt'> </i>
					<span class="link_name">Dashboard</span>
				</a>
			</li>
			<li class="dropdown">
				<a href="#">
					<i class='bx bx-collection'></i>
					<span class="link_name">Petty Cash</span>
				</a>
				<ul class="dropdown-menu">
					<li><a href="pettycashrequests.php">View Requests</a></li>
					<li><a href="pettycash_sub.php">Add new request</a></li>
				</ul>
			</li>
      <li class="dropdown">
        <a href="#"> <i class='bx bx-money'></i>
            <span class="link_name">Cash Advance</span>
        </a>
        <ul class="dropdown-menu">
          <li><a href="cashadvreq.php">View Requests</a></li>
          <li><a href="Cashadvance_sub.php">Add new request</a></li>
        </ul>
      </li>
      <li class="dropdown">
        <a href="#"> <i class='bx bx-calendar' ></i>
            <span class="link_name">BEO</span>
         </a>
        <ul class="dropdown-menu">
          <li><a href="beo.php">View Requests</a></li>
          <li><a href="Beo_sub">Add new request</a></li>
        </ul>
      </li>
      <li class="dropdown">
        <a href="#"> <i class='bx bx-printer'></i>
            <span class="link_name">IT order</span>
       </a>
        <ul class="dropdown-menu">
          <li><a href="IT.php">View Requests</a></li>
          <li><a href="IT_sub.php">Add new request</a></li>
        </ul>
      </li>
      <li class="dropdown">
        <a href="#"> <i class='bx bx-hard-hat'></i>
            <span class="link_name">Engineering order</span>
      </a>
        <ul class="dropdown-menu">
          <li><a href="Engineering.php">View Requests</a></li>
          <li><a href="Engineering_sub.php">Add new request</a></li>
        </ul>
      </li>
      <li class="dropdown">
        <a href="#"> <i class='bx bxs-arrow-to-right'></i>
            <span class="link_name">Out going record</span>
        </a>
        <ul class="dropdown-menu">
          <li><a href="outgoing record.php">View Requests</a></li>
          <li><a href="Outgoingrecord_sub.php">Add new request</a></li>
        </ul>
      </li>
      <li class="dropdown">
        <a href="#"> <i class='bx bxs-hand'></i>
            <span class="link_name">Glitch</span>
      </a>
        <ul class="dropdown-menu">
          <li><a href="Glitches.php">View Requests</a></li>
          <li><a href="Glitch_sub.php">Add new request</a></li>
        </ul>
      </li>
      <li class="dropdown">
        <a href="#"> <i class='bx bx-signal-5'></i>
            <span class="link_name">Upgrade</span>
        </a>
        <ul class="dropdown-menu">
          <li><a href="upgrade.php">View Requests</a></li>
          <li><a href="Upgrade_sub.php">Add new request</a></li>
        </ul>
      </li>
      <li class="dropdown">
        <a href="#"> <i class='bx bxs-car'></i>
            <span class="link_name">Transportation</span>
       </a>
        <ul class="dropdown-menu">
          <li><a href="taxi.php">View Requests</a></li>
          <li><a href="taxi_sub.php">Add new request</a></li>
        </ul>
      </li>
      
	  <?php
	  if ($dep == "Information Technology"){
		echo '
      <li class="dropdown">
        <a href="#">
            <span class="link_name">Settings</span>
       </a>
        <ul class="dropdown-menu">
          <li><a href="users_sub.php">Add Users</a></li>
          <li><a href="users.php">View Users</a></li>
        </ul>
      </li>';
}
	  ?>
    
    </ul>
  </div>
  </div>
 
<div class="divider">
</div>
<div class="body-container">
<div class="table-wrapper-scroll-y my-custom-scrollbar">
  <table class="table table-sm table-striped" style="border: 2px solid black" id="table">
        <thead style="background-color:#396967; color:white;">
        <tr>
            <th>Items</th>
            <th>Requester</th>
            <th>Department</th>
            <th>Date</th>
            <th>Status</th>
            <th>Next signee</th>
            <th>View details</th>
            <th>Print</th>
            <th>Notes</th>
        </tr>
        </thead>

        <tbody id="tbody">
		<?php
      // Retrieve data from MySQL database
	   if ($dep == "Finance" || $dep == "Information Technology") {
		   //echo phpAlert($_POST['filter1']);
			$query="SELECT * FROM pettycashrequest WHERE 1=1  AND (Approver='$user') ";
			if (!empty($_POST['filter1'])) {
				$query .= ' AND department = "'.$_POST['filter1'].'"';
			}
			if (!empty($_POST['filter2'])) {
				$query .= ' AND status = "'.$_POST['filter2'].'"';
			}
			if (!empty($_POST['start_date'])) {
				$query .= ' AND date >= "'. $_POST['start_date'].'"';
			}
			if (!empty($_POST['end_date'])) {
				$query .= ' AND date <= "'.$_POST['end_date'].'"';
			}
			$query .= ' ORDER BY id DESC';
	   }
	   elseif ($dep == "Rooms"){
		   $query = "SELECT * FROM pettycashrequest WHERE 1=1 AND (department='Rooms' OR department='Front Office' OR department='Reservations' OR department='Laundry' 
				OR department='Guest Service' OR department='SPA' OR department='Housekeeping') AND (Approver='$user')";
			if (!empty($_POST['filter2'])) {
				$query .= ' AND status = "'.$_POST['filter2'].'"';
			}
			if (!empty($_POST['start_date'])) {
				$query .= ' AND date >= "'. $_POST['start_date'].'"';
			}
			if (!empty($_POST['end_date'])) {
				$query .= ' AND date <= "'.$_POST['end_date'].'"';
			}
			$query .= ' ORDER BY id DESC';	
	   }
	   elseif ($dep == "Sales and Marketing"){
		   $query = "SELECT * FROM pettycashrequest WHERE 1=1 AND (department='Sales' OR department='Catering' OR department='Social Media')  AND (Approver='$user')";
		   if (!empty($_POST['filter2'])) {
				$query .= ' AND status = "'.$_POST['filter2'].'"';
			}
			if (!empty($_POST['start_date'])) {
				$query .= ' AND date >= "'. $_POST['start_date'].'"';
			}
			if (!empty($_POST['end_date'])) {
				$query .= ' AND date <= "'.$_POST['end_date'].'"';
			}
			$query .= ' ORDER BY id DESC';	
	   }else {
            $query = "SELECT * FROM pettycashrequest WHERE 1=1 AND (department='$dep') AND (Approver='$user')";
			if (!empty($_POST['filter2'])) {
				$query .= ' AND status = "'.$_POST['filter2'].'"';
			}
			if (!empty($_POST['start_date'])) {
				$query .= ' AND date >= "'. $_POST['start_date'].'"';
			}
			if (!empty($_POST['end_date'])) {
				$query .= ' AND date <= "'.$_POST['end_date'].'"';
			}
			$query .= ' ORDER BY id DESC';	
        }
		//echo phpAlert($query);
		$stmt = $connect->prepare($query);
		$stmt->execute();
		$result = $stmt->fetchAll(PDO::FETCH_ASSOC);
		
		$number_of_results = count($result);
        $number_of_pages = ceil ($number_of_results / $results_per_page);
        $query = $query . " LIMIT " . $page_first_result . ',' . $results_per_page;
        $stmt = $connect->prepare($query);
        $stmt->execute();
        $result = $stmt->fetchAll();

      // Display data in table
      foreach ($result as $row) {
        echo "<tr>
	<td>" . $row['id'] . "</td>
	<td>" . $row['requestor'] . "</td>
	<td>" . $row['department'] . "</td>
	<td>" . $row['date'] . "</td>
	<td>" . $row['status'] . "</td>
	<td>" . $row['approver'] . "</td>
	<td>
		<form method='POST'>
			<input type='hidden' name='status' value='" . $row['status'] . "'/>
			<input type='hidden' name='approver' value='" . $row['approver'] . "'/>
			<input type='hidden' name='department' value='" . $row['department'] . "'/>
			<input type='hidden' name='approveorder' value='" . $row['approveorder'] . "'/>
			<input type='hidden' name='status' value='".$row['status']."' />
			<input type='hidden' name='filter1' value='".$filter1."' />
			<input type='hidden' name='filter2' value='".$filter2."' />
			<input type='hidden' name='start_date' value='".$start_date."' />
			<input type='hidden' name='end_date' value='".$end_date."' />
			<button id='showdetailsbtn' type='submit' name='id' value='" . $row['id'] . "' class='btn btn-warning btn-circle btn-sm' ></button>
			</td>
		</form>";
        if ($row['status'] == 'PAID') {
			echo "</form>
				<td>
					<form method='POST' target='_blank' action='print petty cash.php'>
						<input type='hidden' name='department' value='" . $row['department'] . "'/>
						<input type='hidden' name='requestor' value='" . $row['requestor'] . "'/>
						<input type='hidden' name='date' value='" . $row['date'] . "'/>
						<button type='submit' class='btn btn-info btn-circle btn-sm' name='print' value='" . $row['id'] . "'></button></form>
						<td colspan='2'>&nbsp;</td>

				</td>
		";
      }
	  elseif($row['status']=='Rejected'){
		echo "<td></form><td><form method='POST' >
		<input type='hidden' name='department' value='".$row['department']."'/>
		<input type='hidden' name='requestor' value='".$row['requestor']."'/>
		<input type='hidden' name='date' value='".$row['date']."'/>
		<button id= 'viewnotes' type='submit' name='viewnotes' value='".$row['id']."' class='btn btn-success btn-circle btn-sm' ></button></form>
		</td>
		";
	}
	  }
    ?>
	</tbody>
  </table>
  
    </div>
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

<?php
if (isset($_POST['id'])) {
    $id = $_POST['id'];
    $status = $_POST['status'];
    $approver = $_POST['approver'];
    $department = $_POST['department'];
    $approveorder = $_POST['approveorder'];
    $query = "select * from pettycashdetails where pettycashid='$id'";
    $statement = $connect->prepare($query);
    if ($statement->execute()) {
        $result = $statement->fetchAll();
        echo '
<div id="details" class="modal">
<div class="modal-dialog modal-dialog-scrollable" style="overflow-y: scroll; max-height:90%; max-width: 70%; margin-top: 50px; margin-bottom:50px;" >
	<div class="modal-content">
		<span class="close x">&times;</span>  
		<table id="tbl" width="100%">
			<tr>
				<th>Item ID</th>
				<th>GL-Code</th>
				<th>Currency</th>
				<th>Description</th>
				<th>Amount</th>
			</tr>';
        foreach ($result as $row) {
            echo "	<tr>
				<td>" . $row['itemid'] . "</td>
				<td>" . $row['glcode'] . "</td>
				<td>" . $row['currency'] . "</td>
				<td>" . $row['description'] . "</td>
				<td>" . $row['amount'] . "</td>
			</tr>";
        }
        echo "</table>

		";

        if ($status != "PAID") {
            if ($approver == $user && $status != "Rejected") {
                if ($occid == "General Cashier")
                    echo '<form method="POST">

		<input type="hidden" name="dep" value="' . $department . '"/>
		<input type="hidden" name="order" value="' . $approveorder . '"/>
		<button class="btn btn-success btn-circle btn-sm" type="submit" name="approve" value="' . $id . '">Pay</button>
		<button class="btn btn-danger btn-circle btn-sm" type="submit" name="cancel" value="' . $id . '">Cancel</button></form>';
                else
                    echo '<div><form method="POST">
		<input type="hidden" name="dep" value="' . $department . '"/>
		<input type="hidden" name="order" value="' . $approveorder . '"/>
        <input type="text" name="note" id="note" style="width:300px; height:50px;" placeholder="Notes"  ;/>
		<p><button class="btn btn-success btn-circle btn-sm" type="submit" name="approve" value="'. $id .'"></button>
	    <button class="btn btn-danger btn-circle btn-sm" type="submit" name="rejectnote" value="'.$id.'"></button></p> 
		</form></div>';
            }
        }
        $path = "none";
        $query = "SELECT * FROM pettyattachs WHERE pettycashid='$id'";
        $statement = $connect->prepare($query);
        if ($statement->execute()) {
            $result = $statement->fetchAll();
            foreach ($result as $row) {
                $path = $row['path'];
            }
        }
        if ($path != "none") {
            echo '<a class="btn btn-outline-primary" style="width:100px" style="width:80px" href="' . $path . '" target="_blank">Attachment</a></div>';
        } else
            echo "</div>";
        echo "
        </div>

	</div>
</div>
";

        echo '<script>document.getElementById("details").style.display="block";
					
					document.getElementsByClassName("close x")[0].onclick = function closespan() {
                    document.getElementById("details").style.display = "none";
           };</script>';
    }
}

?>
<?php
if(isset($_POST['viewnotes'])){
	$id=$_POST['viewnotes'];
	$query="select notes from pettynotes where pettycashid= '$id'";
	$statement=$connect->prepare($query);
		if($statement->execute()){
		$result=$statement->fetchAll();	
		foreach($result as $row) {
	
	$note=$row['notes'];						
	}
	echo PhpAlert($note);
		}
				
}

?>
</body>
</html>
