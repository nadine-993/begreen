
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
    <title>Cash Advance Requests</title>
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="css/style3.css"/>
    <link rel="stylesheet" href="css/stylesidebar.css">
    <link rel="stylesheet" href="css/styleheader.css">
    <link rel="stylesheet" type="text/css"href="bootstrap-4.5.0-dist/css/bootstrap.min.css"/>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.10.1/jquery.min.js"></script>
</head>
<body style="background-color:#FAFAFA">

<script>
glfile=<?php echo "'GL Code/GLcode - ".$_SESSION['dep'].".json'";?>;
</script>
<?php
if (isset ($_POST ['upgrade'])){
    $reqacc=$_SESSION ['empname'];
    $dep=$_SESSION['dep']; 
    $guestname=$_POST["guestname"];
    $companyname=$_POST["companyname"];
    $guestprofession=$_POST["guestprofession"];
    $arrdate=$_POST['arrdate'];
    $depdate=$_POST['depdate'];
    $rtc=$_POST["rtc"];
    $roomtype=$_POST["roomtype"];
    $rateofferd=$_POST["rateofferd"];
    $reason=$_POST["reason"];
    //Get Department's Rule
    $query = "SELECT * from upgraderule where approveOrder=1";
    $statement=$connect->prepare($query);
    $statement->execute();
    $result=$statement->fetchAll();
    $approverID=0;
    $approveOrder=0;
    $approverName = "";
    foreach($result as $row){
        $approverID=$row['approverID'];
        $approveOrder=$row['approveOrder'];
        $approverName = $row['approverName'];
        
    }

    $now = date_create()->format('YY-mm-dd H:i:s');
    $query = "insert into upgradereq (requester,department,guestname,companyname,guestprofession,arrdate,depdate,rtc,roomtype,rateofferd,reason,approver,approveorder,status) values ('$reqacc' , '$dep', '$guestname', '$companyname', '$guestprofession', '$arrdate','$depdate', '$rtc', '$roomtype', '$rateofferd', '$reason', '$approverName', '$approveOrder', 'Requested')";
    $statement = $connect->prepare($query);

    if($statement->execute()) {
        echo phpAlert("Posted Successfully");
    } else {
        echo phpAlert("SESO MESO");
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
        <img src="./images/Logo2.png" style="height: 70px ;width:70px;" >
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
 
	            <div class="body-container" >
               <form method="POST">
                <div class="content">
                    <div class="row">
                        <div class="col-75">
                            <input type="text" id="guestname" name="guestname" placeholder="Guest Name" style="width:400px" required/>
                        </div>
                    </div>
					<div class="row">
                        
                        <div class="col-75">
                            <input type="text" id="companyname" name="companyname" placeholder="Company Name" style="width:400px" required/>
                        </div>
                    </div>
					<div class="row">
                  
                        <div class="col-75">
                            <input type="text" id="profession" name="guestprofession" placeholder="Guest Profession" style="width:400px" required/>
                        </div>
                    </div>
					<div class="row">
                       
                        <div class="col-75">
						<input type="date" id="arrdate" name="arrdate" min="2021-01-01" max="2026-12-31" style="width:200px" required/>

                        </div>
						
                    </div>
					<div class="row">
                        
                        <div class="col-75">
						<input type="date" id="depate" name="depdate" min="2021-01-01" max="2026-12-31" style="width:200px" required/>

                        </div>
						
                    </div>
					 <div class="row">
                 
                        <div class="col-75">
                            <input type="text" id="rtc" name="rtc" placeholder="RTC" style="width:400px" required/>
                        </div>
                    </div>
					 <div class="row">
                 
                        <div class="col-75">
                            <input type="text" id="roomtype" name="roomtype" placeholder="Room Type" style="width:400px" required/>
                        </div>
                    </div>
                   <div class="row">
                        
                        <div class="col-75">
                            <input type="text" id="rateofferd" name="rateofferd" placeholder="Rate Offered" style="width:400px" required/>
                        </div>
                    </div>
					<div class="row">
                        
                        <div class="col-75">
                            <textarea id="reason" name="reason" placeholder="Upgrade Reason" style="height:100px" required></textarea>
                        </div>
                    </div>
					
                    <div class="modal-footer">
                        <button type="submit" name="upgrade" value="upgrade" class="btn btn-outline-dark">Submit</button>
                    </div>
                </div>
    </form>
    </div>


       <script src="js/script.js"></script>

</body>
</html>