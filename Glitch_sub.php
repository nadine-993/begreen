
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
    <title>Glitches Request</title>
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

if (isset ($_POST['glitches'])){
    $reqacc=$_SESSION ['empname'];
    $dep=$_SESSION['dep'];
    $glitchtype=$_POST["glitchtype"];
    $guestname=$_POST["guestname"];
    $desc=$_POST["desc"];
    $recoverynote=$_POST["recoverynote"];
    $date=$_POST['date'];
    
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
$query = "insert into glitchrequest values (0, '$reqacc', '$dep', '$glitchtype', '$guestname', '$desc', '$recoverynote', '$date', 'Open')";
$statement =$connect-> prepare ($query);
if($statement -> execute ()){
    echo phpalert ("posted successfully");
}
else
        echo phpAlert($query);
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
     <form method="POST">
                       <form method="POST">
                        <div class="body-container">
                            <div class="row">
                                
                                <div class="col-75">
                                    <input type="text" id="rep" name="rep" placeholder="Reported By" style="width:400px" required/>
                                </div>
                            </div>
                            <div class="row">
                             
                                <div class="col-75">
                                    <input type="text" id="dep" name="dep" placeholder="Department" style="width:400px" required/>
                                </div>
                            </div>
                             <div class="row">
                                
                                <div class="col-75">
                                    <input type="text" id="glitchtype" name="glitchtype" placeholder="Glitch Type" style="width:400px" required/>
                                </div>
                            </div>
                             <div class="row">
                              
                                <div class="col-75">
                                    <input type="text" id="guestname" name="guestname" placeholder="Guest name" style="width:400px" required/>
                                </div>
                            </div>
                            <div class="row">
                              

                                <div class="col-75">
                                    <textarea id="desc" name="desc" placeholder="Description" style="height:100px" required></textarea>
                                </div>
                            </div>
                            <div class="row">
                              
                                <div class="col-75">
                                    <textarea id="recoverynote" name="recoverynote" placeholder="Recovery Description" style="height:100px" required></textarea>
                                </div>
                            </div>
                            <div class="row">
                              
                                <div class="col-75">
                                <input type="date" id="date" name="date" min="2021-01-01" max="2026-12-31" style="width:200px" required/>

                                </div>

                            </div>
                            <div class="modal-footer">
                                <button type="submit" name="glitches" value="Glitches" class="btn btn-outline-dark">Submit</button>
                            </div>
                        </div>
                    
    </form>
       <script src="js/script.js"></script>

</body>
</html>