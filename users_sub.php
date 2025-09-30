
<!DOCTYPE html>
<?php
				include('dbconnection.php');
				session_start();
				$user = $_SESSION['empname'];
                $dep = $_SESSION['dep'];
                $occid = $_SESSION['occid'];
                ?>
<html>
<head>
    <title>Users</title>
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="css/style3.css"/>
    <link rel="stylesheet" href="css/stylesidebar.css">
    <link rel="stylesheet" href="css/styleheader.css">

    <link rel="stylesheet" type="text/css" href="bootstrap-4.5.0-dist/css/bootstrap.min.css" />
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.10.1/jquery.min.js"></script>
</head>
<body style="background-color:#FAFAFA">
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
        <button type="button" class="btn btn-outline-info dropdown-toggle" data-toggle="dropdown"><?php echo $_SESSION['empname']; ?></button>
        <div class="dropdown-menu" style=background-color:white;>
             <button id="passwordbtn" name="changePassword" type="button" class="dropdown-item" >Change Password</button>
            <div class="dropdown-divider"></div>
            <a href="index.php" class="dropdown-item">Log Out</a>
            </div> 
        </div>
</form>



</nav>
<div class="sidebar">
    <div class="logo-details">
        <img src="./images/Logo2.png"  >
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
  <form method="POST">
            <div class="body-container" >
              <div class="content">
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
            
    </form>
  
       <script src="js/script.js"></script>

</body>
</html>