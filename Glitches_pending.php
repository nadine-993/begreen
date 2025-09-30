	<!DOCTYPE HTML>
<?php
				include('dbconnection.php');
				session_start();
				$user=$_SESSION['empname'];
				$dep=$_SESSION['dep'];
				$occid=$_SESSION['occid'];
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
        
				
				?>
<html>
<head>
<title>Glitches </title>
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<link rel="stylesheet" type="text/css" href="css/style3.css" />
<link rel="stylesheet" href="css/stylesidebar.css">
<link rel="stylesheet" href="css/styleheader.css">

<link rel="stylesheet" type="text/css" href="bootstrap-4.5.0-dist/css/bootstrap.min.css"/>
<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.10.1/jquery.min.js"></script>
</head>

<body>
<nav class="filter-header">
 <script>
function submitFilterForm() {
			document.getElementById("filter-form").submit();
		}
</script>
<div class="container">

	<form method="POST" id="filter-form" action="Glitches_pending">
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
				<option value="Closed" <?php if ($filter2 == 'Closed') { echo 'selected'; } ?>>Closed</option>
				<option value="Open" <?php if ($filter2 == 'Open') { echo 'selected'; } ?>>Open</option>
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
            <span class="link_name">Dashboard</span> </a></li>
      <li class="dropdown">
        <a href="#"> <i class='bx bx-collection'> </i>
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
<div class="body-container" >
<div class="table-wrapper-scroll-y my-custom-scrollbar">
	 
<?php
if(isset($_POST['close'])){
	$id=$_POST['close'];
	$query="UPDATE glitchrequest SET status='Closed' WHERE id='$id'";
	$statement=$connect->prepare($query);
	if($statement->execute()){
		echo phpAlert("closed Successfully");
	}
	else
		echo phpAlert("error");
}


if(isset($_POST['add'])){
	$id=$_POST['add'];
	$note=$_POST['note'];
	$query="INSERT INTO glitchdetails VALUES (0,'$id','$note','$user', default)";
	$statement=$connect->prepare($query);
	if($statement->execute()){
		echo phpAlert("Note Added");
	}
	else
		echo phpAlert("error");
}
	



if(isset($_POST['gid'])){
		$id=$_POST['gid'];
		$status = $_POST['status'];
		$query="select * from glitchdetails where gid='$id'";
		$statement=$connect->prepare($query);
		if($statement->execute()){
			$result=$statement->fetchAll();
			echo '
				<div id="details" class="modal">
				<div class="modal-dialog modal-dialog-scrollable">
				<div class="modal-content">
				<span class="close x">&times;</span>  
				<table id="tbl" width="100%">
					<tr>
						<th>Glitch Detail ID</th>
						<th>Glitch Detail Note</th>
						<th>User</th>
						<th>Date</th>
					</tr>';
			foreach($result as $row){
				echo "	<tr>
							<td>".$row['id']."</td>
							<td>".$row['note']."</td>
							<td>".$row['user']."</td>
							<td>".$row['addedon']."</td>
						</tr>";
			}
			echo '</table>';

			if($status != "Closed") {
                echo '
                    <form method="POST">
                        <div class="modal-center">
                            <input type="text" name="note" placeholder="Write Your Follow-up Notes" ;/>
                        </div>
                        <div class="modal-footer">
                            <button name="add" type="Submit" value="'.$id.'" class="btn btn-success">Add Note</button>
                            <button name="close" type="Submit" value="'.$id.'" class="btn btn-info">No more Follow-up</button>
                        </div>
                    </form>
                ';
            }

			echo '
			</div>
			</div>
			</div>';
		
		}
	}
	?>
  
  <table class="table table-sm table-striped" sid="myTable">
        <thead >
     
	 <tr>
       <th>ID</th>
       <th>Requester</th>
	    <th>Departmtent</th>
		<th>Glitch Type</th>
		<th>Guest Name</th>
		<th>Description</th>
		<th>Date</th>
		<th>Status</th>
		<th>View Details</th>
		<th>Print</th>
	  
	  </tr>
     </thead>
	 <tbody id="tbody">
	 
   <?php
      // Retrieve data from MySQL database
	   if ($dep == "Finance" || $dep == "Information Technology" || $dep == "Front Office") {
		   //echo phpAlert($_POST['filter1']);
			$query="SELECT * FROM glitchrequest WHERE 1=1 AND (status='Open')";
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
	  else {
            $query = "SELECT * FROM glitchrequest WHERE 1=1 AND department='$dep'";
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
   
			foreach($result as $row){
				echo "<tr>
				
					<td>".$row['id']."</td>
					<td>".$row['requester']."</td>
					<td>".$row['department']."</td>
					<td>".$row['glitchtype']."</td>
					<td>".$row['guestname']."</td>
					<td>".$row['desc']."</td>
					<td>".$row['date']."</td>
					<td>".$row['status']."</td>
					<td>
					<form method='POST'>
					<input type='hidden' name='status' value='".$row['status']."' />
					<input type='hidden' name='filter1' value='".$filter1."' />
					<input type='hidden' name='filter2' value='".$filter2."' />
					<input type='hidden' name='start_date' value='".$start_date."' />
					<input type='hidden' name='end_date' value='".$end_date."' />
					<button type='submit' name='gid' value='".$row['id']."' class='btn btn-warning btn-circle btn-sm'></button>
		
					</form>
					</td>";
					if ($row ['status']=='' || $row ['status']== 'Closed')
                        echo "<td><form method='POST' target='_blank' action='printGlitch.php'>
                        <input type='hidden' name='department' value='".$row['department']."'/>
                        <input type='hidden' name='requestor' value='".$row['requester']."'/>
                        <input type='hidden' name='date' value='".$row['date']."'/>
                        <button type='submit' class='btn btn-info btn-circle btn-sm' name='print' value='".$row['id']."'></button></form>
                        </td>
                        ";
			}
			echo "</tr>";
		

	echo '<script>document.getElementById("details").style.display="block";
					
					document.getElementsByClassName("close x")[0].onclick = function closespan() {
                    document.getElementById("details").style.display = "none";
           };</script>';		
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
