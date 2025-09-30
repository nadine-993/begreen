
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


    <link rel="stylesheet" type="text/css" href="bootstrap-4.5.0-dist/css/bootstrap.min.css" />
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.10.1/jquery.min.js"></script>
</head>
<body style="background-color:#FAFAFA">

<script>
glfile=<?php echo "'GL Code/GLcode - ".$_SESSION['dep'].".json'";?>;
</script>
<?php
			if (isset ($_POST['beo'])){
				$reqacc=$_SESSION ['empname'];
				$datefrom=$_POST['datefrom'];
				$dateto=$_POST['dateto'];
				$notes=$_POST["notes"];
			//	$path=$_post ["amount1"];
			$query = "insert into beo values ('0', '$reqacc',default,'$datefrom', '$dateto', '$notes', 'no')";
			
			$statement =$connect-> prepare ($query);
			if($statement -> execute ()){
				$id=$connect->lastInsertId();
				if($_FILES['beoattachements']['name']!=''){
								$image = $_FILES['beoattachements']['name'];
								$dir="dbimgs/beoattachements/".$id;
								if (!file_exists($dir)) {
									mkdir($dir, 0777, true);
								}
								$target = $dir."/".basename($image);
								echo phpalert ("$target");
								$sql = "INSERT INTO beoattachs values ('0','$id','$image','$target')";
								$statement = $connect->prepare($sql);
								if($statement->execute())
								if (move_uploaded_file($_FILES['beoattachements']['tmp_name'], $target)) {
									echo phpAlert("Image uploaded successfully");
									$query = "UPDATE beo SET hasattach='YES' where id='$id'";
									$statement =$connect-> prepare ($query);
									$statement -> execute ();
								}else{
									echo phpAlert("Failed to upload image");
								}
								else phpAlert($_FILES['beoattachements']['tmp_name']);
							}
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
      <li class="dropdown">
        <a href="#"> <i class='bx bx-plus-medical'></i>
            <span class="link_name">Settings</span>
       </a>
        <ul class="dropdown-menu">
          <li><a href="#">Add Users</a></li>
          <li><a href="#">Add Department</a></li>
          <li><a href="#">Add Cycle Rule</a></li>
        </ul>
      </li>
      
    </ul>
  </div>
  </div>

<div class="divider">
	</div>
      <form method="POST" enctype="multipart/form-data">
                <div class="body-container">
                  <div class="content">
					<div class="row">
                        
                        <div class="col-75">
						 <label for="Date">From</label>
                            <input type="date" id="Date" name="datefrom" min="2021-01-01" max="2026-12-31" style="width:200px" required/>
							 <label for="Date">To</label>
						    <input type="date" id="Dateto" name="dateto" min="2021-01-01" max="2026-12-31" style="width:200px" required/>

                        </div>
						
                    </div>
                    <div class="row">
                        <div class="col-75">
                            <textarea id="Notes" name="notes" placeholder="Special Notes" style="height:100px" required></textarea>
                        </div>
                    </div>

                    <div class="modal-footer">
						<button class="btn btn-outline-dark" type="button" onclick="document.getElementById('getFilebeo').click()">Add Attachments</button>
						 <input type='file' id="getFilebeo" name="beoattachements" value="no" accept=".jpg, .jpeg, .pdf" hidden />
                        <button type="submit" name="beo" value="Beo" class="btn btn-outline-dark">Submit</button>
                    </div>
                </div>
                </div>
    </form>   

       <script src="js/script.js"></script>

</body>
</html>