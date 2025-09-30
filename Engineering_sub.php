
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
    <title>Engineering request</title>
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="css/style3.css"/>
    <link rel="stylesheet" href="css/stylesidebar.css">
    <link rel="stylesheet" href="css/styleheader.css">
    <link rel="stylesheet" type="text/css" href="bootstrap-4.5.0-dist/css/bootstrap.min.css" />
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.10.1/jquery.min.js"></script>
</head>
<body style="background-color:#FAFAFA">

<script>
glfile=<?php echo "'GL Code/GLcode - ".$_SESSION['dep'].".json'";?>;
</script>
<?php

if (isset ($_POST['engorder'])){
    $reqacc=$_SESSION ['empname'];
    $dep=$_SESSION['dep'];
    $location=$_POST['location'];
    $team=$_POST['team'];
    $date=date('y-m-d H:i');
    $des=$_POST["desc"];
    $status = "Open";
$query = "insert into engorders values ('0', '$reqacc','$dep','$team','$location', '$des','$date' , '$status')";
$statement =$connect-> prepare ($query);
if($statement -> execute ()){
    echo phpalert ("posted successfully");
}			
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

<div class="divider" >
	</div>
    <form method="POST">
    <div class="body-container">
					<div class="row";>
					
						<div class="col-75">
                       <select id="Location" name="location" style="width:170px">
					     <option value="Loc">Choose Location</option>
                        <option value="Alqwatly Street">Alqwatly Street</option>
                      <option value="Amrit">Amrit</option>
					  <option value="Argentine Street">Argentine Street</option>
					  <option value="Ashtar">Ashtar</option>
					     <option value="BOH 1">BOH 1</option>
                        <option value="Electrical Room">Electrical Room</option>
                      <option value="EM Sherif">EM Sherif</option>
					  <option value="Employee entrance">Employee entrance</option>
					  <option value="Executive Offices">Executive Offices</option>
					     <option value="Finance Offices">Finance Offices</option>
                        <option value="Function Floor">Function Floor</option>
                      <option value="Guest Room">Guest Room</option>
					  <option value="Guest Room Corridor">Guest Room Corridor</option>
					  <option value="HR Offices">HR Offices</option>
					     <option value="IL DON">IL DON</option>
                        <option value="Kitchen<">Kitchen</option>
                      <option value="Kithara">Kithara</option>
					  <option value="Laundry">Laundry</option>
					  <option value="Levant">Levant</option>
					     <option value="Loading Dock">Loading Dock</option>
                        <option value="Lobby">Lobby</option>
                      <option value="Main Entrance">Main Entrance</option>
					  <option value="Main Lobby">Main Lobby</option>
					  <option value="Mechnical Room">Mechnical Room</option>
					     <option value="Offices">Offices</option>
                        <option value="Palmyra">Palmyra</option>
                      <option value="Parking">Parking</option>
					  <option value="Pool Area">Pool Area</option>
					  <option value="Public area">Public area</option>
					  <option value="SPA">SPA</option>
                        <option value="Ugarit">Ugarit</option>
                      <option value="VIP Parking">VIP Parking</option>
					  <option value="XO BAR">XO BAR</option>
					  <option value="XO Terrace">XO Terrace</option>
					  <option value="Zanobya">Zanobya</option>
                   </select>
				   </div>
						
                    </div>
					<div class="row">
				
						<div class ="col-75">
                       <select id="Team" name="team" style="width:170px">
					   <option value="Team">Choose team</option>
                        <option value="Handy Man">Handy Man</option>
                      <option value="Duty A">Duty A</option>
					  <option value="Duty B">Duty B</option>
					  <option value="Mechanical">Mechanical</option>
					  <option value="Painter">Painters</option>
					  <option value="Carpentry">Capentry</option>
					
                   </select>
				   </div>
						
                    </div>
                    <div class="row">
                     
                        <div class="col-75">
                            <textarea id="Desc" name="desc" placeholder="Description" style="height:100px" required></textarea>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" name="engorder" value="ENG Request" class="btn btn-outline-dark">Submit</button>
                    </div>
                </div>
            
    </form>   
       <script src="js/script.js"></script>

</body>
</html>