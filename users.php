<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width,initial-scale=1">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.10.1/jquery.min.js"></script>
<link rel="stylesheet" type="text/css" href="bootstrap-4.5.0-dist/css/bootstrap.min.css" />
<link rel="stylesheet" href="css/stylesidebar.css">

<link rel="stylesheet" href="css/styledasboard.css">
<link rel="stylesheet" href="css/styleheader.css">
<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"/>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</head>
<body style="background-color:#F7F7F7">
<?php
				include('dbconnection.php');
				session_start();
				$user=$_SESSION['empname'];
				$dep=$_SESSION['dep'];
			
				
				?>
			<?php	
				if(isset($_POST['account'])){
	           $reqacc=$_SESSION ['empname'];
			   $dep=$_SESSION['dep'];
			   $id=$_SESSION['id'];
	           $empemail=$_POST['empemail'];
	           $empname=$_POST ['empname'];
			   $login=$_POST ['login'];
				$empass=$_POST ['empass'];
				$divid=$_POST ['divid'];
				$depid=$_POST ['depid'];
				$occid=$_POST ['occid'];
				$query = "insert into accounts values ('0', '$empemail','$empname','$login','$empass', '$divid','$depid' , '$occid', 'Default', 'Default', 'no')";
			$statement =$connect-> prepare ($query);
			if($statement -> execute ()){
				echo phpAlert ("posted successfully");
			}
			else echo phpAlert($query);
			}
			?>
<body>
<nav class="filter-header" >


<form class="form-inline my-1">

<div class="dropdown">
  <button type="button" class="btn btn-outline-info dropdown-toggle"  data-toggle="dropdown"><?php echo $_SESSION['empname']; ?></button>
  <div class="dropdown-menu" style="background-color:white; top:100%; left:0%";>
       <button id="passwordbtn" name="changePassword" type="button" class="dropdown-item" >Change Password</button>
      <div class="dropdown-divider"></div>
      <a href="index.php" class="dropdown-item">Log Out</a>

  </div>
</div>
</form>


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
<div class="body-container">
<div class="table-wrapper-scroll-y my-custom-scrollbar">
  <table class="table table-sm table-striped" style="border: 2px solid black" id="table">
        <thead style="background-color:#396967; color:white";>
     <thead>
	 <tr>
       <th>ID</th>
       <th>Email</th>
	    <th>Employee Name</th>
		<th>Login Name</th>
		<th>Password</th>
		<th>Division</th>
		<th>Deparment</th>
		<th>Occupation</th>
		<th></th>
	  
	  </tr>
     </thead>
	 <form method="GET">
       <tbody id="tbody">
<?php


                    // Get the current page number of view
                    if (!isset ($_GET['page']) ) {
                        $page = 1;
                    } else {
                        $page = $_GET['page'];
                    }

                    // Pagination Formula
                    $results_per_page = 20;
                    $page_first_result = ($page-1) * $results_per_page;


				if($dep=="Information Technology"){
					$query="select * from accounts order by id asc";
					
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
								<td>".$row['email']."</td>
								<td>".$row['empname']."</td>
								<td>".$row['login']."</td>
								<td>".$row['password']."</td>
								<td>".$row['divisionid']."</td>
								<td>".$row['departmentid']."</td>
								<td>".$row['occupationid']."</td>
								";
						}
								} else {
				    $number_of_pages = 0;
                }
				}
					?>

</form>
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

 <div  id="account" class="modal">
    <form method="POST" enctype="multipart/form-data">
        <div class="modal-dialog " style=" max-height:50%; max-width: 40%; margin-top: 50px; margin-bottom:50px;" >   
            <div class="modal-content">
                <span class="closeacc">&times;</span>
                <div class="modal-body">
				<div class = "column">
					<div class="row">
                        <div class="col-75">
                            <label for = "empemail"> <strong> Employee Email</strong></label>
                        </div>
                        <div class="col-75">
                            <input type="empemail" id="empemail" name="empemail" placeholder="" style="width:200px" required/>
                        </div>
                    </div>
					<div class="row">
                        <div class="col-75">
                            <label for = "empname"> <strong> Employee Name</strong></label>
                        </div>
                        <div class="col-75">
                            <input type="empname" id="empname" name="empname" placeholder="" style="width:200px" required/>
                        </div>
                    </div>
					<div class="row">
                        <div class="col-75">
                            <label for = "login"> <strong> Login name</strong></label>
                        </div>
                        <div class="col-75">
                            <input type="login" id="login" name="login" placeholder="" style="width:200px" required/>
                        </div>
                    </div>
					<div class="row">
                        <div class="col-75">
                            <label for = "empass"> <strong> Employee password</strong></label>
                        </div>
                        <div class="col-75">
                            <input type="empass" id="empass" name="empass" placeholder="" style="width:200px" required/>
                        </div>
                    </div>
						<div class="row">
                        <div class="col-75">
                            <label for = "divisionid"> <strong> Division</strong></label>
                        </div>
                         <div class="col-75">
                        <select id="divid" name="divid" style="width:220px">
                            <option value="Admin and General">Admin and General</option>
                          <option value="Finance">Finance</option>
                          <option value="Engineering">Engineering</option>
						  <option value="People and Culture">People and Culture</option>
						  <option value="Rooms">Rooms</option>
						<option value="Food and Beverage">Food and Beverage</option>
						<option value="Sales and Marketing">Sales and Marketing</option>
						<option value="Food and Beverage">Food and Beverage</option>
                        </select>
                      </div>
                    </div>
						<div class="row">
                        <div class="col-75">
                            <label for = "depid "> <strong> Department</strong></label>
                        </div>
						<div class="col-75">
                           <select id="depid" name="depid" style="width:220px">
                            <option value="Information Technology">Information Technology</option>
                          <option value="Finance">Finance</option>
                          <option value="Engineering">Engineering</option>
						  <option value="Security">Security</option>
						  <option value="Purchasing">Purchasing</option>
						<option value="People and Culture">People and Culture</option>
						<option value="Front Office">Front Office</option>
						<option value="Laundry">Laundry</option>
						<option value="Guest Service">Guest Service</option>
						<option value="SPA">SPA</option>
						<option value="Rooms">Rooms</option>
						<option value="F&B Kitchen">F&B Kitchen</option>
						<option value="F&B Stewarding">F&B Stewarding</option>
						<option value="F&B ">F&B </option>
						<option value="Room Service">Room Service</option>
						<option value="Em Sherif">Em Sherif</option>
						<option value="Sales">Sales</option>
						<option value="Catering">Catering</option>
						<option value="Social Media">Social Media</option>
						<option value="Sales and Marketing">Sales and Marketing</option>
						<option value="Admin And General">Admin And General</option>
                        </select>
						</div>
                    </div>
						<div class="row">
                        <div class="col-75">
                            <label for = "occid"> <strong> Occupation</strong></label>
                        </div>
                         <div class="col-75">
                        <select id="occid" name="occid" style="width:220px">
                            <option value="Assistant Manager">Assistant Manager</option>
                          <option value="Specialist">Specialist</option>
                          <option value="Assistant Director">Assistant Director</option>
						  <option value="Manager">Manager</option>
						  <option value="Supervisor">Supervisor</option>
						<option value="Director">Director</option>
						<option value="Assistant Director">Assistant Director</option>
						<option value="Assistant Manager">Assistant Manager</option>
                        </select>
                      </div>
                    </div>
					</div>
                    <div class="modal-footer">
                      <button type="submit" name="account" value="confirm" class="btn btn-outline-dark">Confirm</button>
                    </div>
                </div>
            </div> 
        </div>  
    </form>   
</div>


<script>

var modalacc=document.getElementById("account");
var btnacc=document.getElementById("accountbtn");
var spanacc=document.getElementsByClassName("closeacc")[0];
btnacc.onclick=function(){
    modalacc.style.display="block";
    spanacc.onclick=function(){
        modalacc.style.display = "none";
    }
}

</script>
<script src="js/script.js"></script>
</body>
</html>
