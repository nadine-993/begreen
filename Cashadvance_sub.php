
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
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <link rel="stylesheet" type="text/css" href="bootstrap-4.5.0-dist/css/bootstrap.min.css"/>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.10.1/jquery.min.js"></script>
</head>
<body style="background-color:#FAFAFA">

<script>
glfile=<?php echo "'GL Code/GLcode - ".$_SESSION['dep'].".json'";?>;
</script>
<?php
			if(isset($_POST["cashadvance"])){
				$desc=$_POST["Desc"];
				$amount=$_POST["amount"];
				$date=date('y-m-d H:i');
				$reqname=$_POST["req"];
				$curr=$_POST["curr"];
				$accname=$_SESSION['empname'];
				$dep=$_SESSION['dep'];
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
                $query="insert into cashadvance values('','$accname', '$reqname','$dep', '$desc', '$amount', '$curr', '$date', '$approver', '$approveorder', 'Requested')";
				$statement = $connect->prepare($query);
				if($statement->execute()){
					echo "<h3>Cash Advance has been requested successfully ....<h3>";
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
<div class="body-container" >
<form method="POST">
                <div class="content">
                    <div class="row">
                      
                        <div class="col-75">
                            <input type="text" id="Requester" name="req" placeholder="Requester" style="width:400px" required/>
                        </div>
                    </div>
                    <div class="row">
                       
                        <div class="col-75">
                            <textarea id="Description" name="Desc" placeholder="Description" style="height:100px" required></textarea>
                        </div>
                    </div>
                    <div class="row">
                      
                        <div class="col-75">
                            <select id="Currency" name="curr" style="width:100px">
                                <option value="SYP">SYP</option>
                                <option value="Dollar">Dollar</option>
                                <option value="Euro">Euro</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                       
                        <div class="col-75">
                            <input type="text" id="Amount" name="amount" placeholder="Amount" style="width:120px" required/>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" name="cashadvance" value="Cash Advance Request" class="btn btn-outline-dark" >Submit</button>
                    </div>
        </div>  
    </form>

</div>
       </div>
       <script src="js/script.js"></script>

</body>
</html>