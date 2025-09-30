<!DOCTYPE html>
<?php
				include('dbconnection.php');
				session_start();
				$user = $_SESSION['empname'];
                $dep = $_SESSION['dep'];
                $occid = $_SESSION['occid'];
				$ex=$_SESSION['expiredate'];
				$expiredate=strtotime($_SESSION['expiredate']);
				// 31 days is equal to: 2678400
				$x=$expiredate-2678400;
				
				$note=date("Y-m-d", $x);
				$expire=date("Y-m-d",$expiredate);
				//echo phpAlert("Expire Date: ".$expire);
				//echo phpAlert("Notification Date: ".$note);
				//echo phpAlert("Current Date: ".date("Y-m-d"));
				if($dep == "Information Technology" && $note<=date("Y-m-d")){
					echo phpAlert("Your License will be expired on $ex , please contact your provider to renew the license...");
				}
				
				 
			?>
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
<script>
glfile=<?php echo "'GL Code/GLcode - ".$_SESSION['dep'].".json'";?>;
</script>
<?php
			
			
			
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
				   echo phpAlert ("Password Not match");}
	       
}      
?>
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

<div class="body-container">
      <div class="scrollable-container">
        <div class="row">
          <div class="dash-card">
            <div class="card-header">Petty Cash Requests</div>
            <div class="card-body">
                <a href="pettycashrequests_pending.php" class="card-text">Pending Requests</a>
                <table class="table table-sm table-striped" id="myTable">
                  <thead>
                    <tr>
                    <th>Item</th>
                    <th>Requester</th>
                    <th>Status</th>
                  </tr>
                  </thead>
                  <tbody id="tbody">
					<?php
						$query="SELECT * FROM pettycashrequest WHERE department='$dep' AND status!='PAID' ORDER BY id DESC LIMIT 5";
						
						$statment = $connect  -> prepare ($query);
						$statment->execute();
						$result = $statment->fetchAll();
						$n=5-count($result);
						if(count($result)>0){
							foreach ($result as $row) {
								echo 	"<tr>
											<td>" . $row['id'] . "</td>
											<td>" . $row['requestor'] . "</td>
											<td>" . $row['status'] . "</td>
										</tr>";
							}
							while($n>0){
								echo "<tr><td colspan='3'>&nbsp;</td></tr>";
								$n=$n-1;
							}
						}
						else{
							echo "<tr>
									<td colspan='3'>there is no pending requests for you</td>
								</tr>
								";
						}
					?>
					
                  </tbody>
                </table>
				<?php
					$query="SELECT * FROM pettycashrequest WHERE requestor='$user' AND status!='PAID'";
					$statment = $connect  -> prepare ($query);
					$statment->execute();
					$result = $statment->fetchAll();
					$n=count($result);
				?>
				<div>
					<p style="display: inline-block;">Your pending requests:</p>
					<p style="display: inline-block; float:right;" ><?php echo $n; ?></p>
				</div>
				<?php
					$query="SELECT * FROM pettycashrequest WHERE approver='$user'";
					$statment = $connect  -> prepare ($query);
					$statment->execute();
					$result = $statment->fetchAll();
					$n=count($result);
				?>
				<div>
					<p style="display: inline-block;">Requests require your approval:</p>
					<p style="display: inline-block; float:right;"><?php echo $n; ?></p>
				</div>
            </div>
        </div>
        <div class="dash-card">
          <div class="card-header">Cash Advance Requests</div>
          <div class="card-body">
              <a href="cashadveq_pending.php" class="card-text">Pending Requests</a>
              <table class="table table-sm table-striped" id="myTable">
                <thead>
                  <tr>
                  <th>Item</th>
                  <th>Requester</th>
                  <th>Status</th>
                </tr>
                </thead>
                <tbody id="tbody">
                <?php
						$query="SELECT * FROM cashadvance WHERE department='$dep'  ORDER BY id DESC LIMIT 5";
						
						$statment = $connect  -> prepare ($query);
						$statment->execute();
						$result = $statment->fetchAll();
						$n=5-count($result);
						if(count($result)>0){
							foreach ($result as $row) {
								echo 	"<tr>
											<td>" . $row['id'] . "</td>
											<td>" . $row['requestor'] . "</td>
											<td>" . $row['status'] . "</td>
										</tr>";
							}
							while($n>0){
								echo "<tr><td colspan='3'>&nbsp;</td></tr>";
								$n=$n-1;
							}
						}
						else{
							echo "<tr>
									<td colspan='3'>there is no pending requests for you</td>
								</tr>
								";
						}
					?>
					
                </tbody>
              </table>
			  <?php
					$query="SELECT * FROM cashadvance WHERE requestor='$user' AND status!='PAID'";
					$statment = $connect  -> prepare ($query);
					$statment->execute();
					$result = $statment->fetchAll();
					$n=count($result);
				?>
				<div>
					<p style="display: inline-block;">Your pending requests:</p>
					<p style="display: inline-block; float:right;" ><?php echo $n; ?></p>
				</div>
				<?php
					$query="SELECT * FROM pettycashrequest WHERE approver='$user'";
					$statment = $connect  -> prepare ($query);
					$statment->execute();
					$result = $statment->fetchAll();
					$n=count($result);
				?>
				<div>
					<p style="display: inline-block;">Requests require your approval:</p>
					<p style="display: inline-block; float:right;"><?php echo $n; ?></p>
				</div>
          </div>
      </div>
      <div class="dash-card">
        <div class="card-header">Beo </div>
        <div class="card-body">
			
            <a href="beo_latest.php" class="card-text">Latest events</a>
            <table class="table table-sm table-striped" id="myTable">
              <thead>
                <tr>
                <th>Item</th>
                <th>Requester</th>
                <th>Notes</th>
              </tr>
              </thead>
              <tbody id="tbody">
              <?php
						$query="SELECT * FROM beo ORDER BY id DESC LIMIT 5";
						
						$statment = $connect  -> prepare ($query);
						$statment->execute();
						$result = $statment->fetchAll();
						$n=5-count($result);
						if(count($result)>0){
							foreach ($result as $row) {
								echo 	"<tr>
											<td>" . $row['id'] . "</td>
											<td>" . $row['requester'] . "</td>
											<td>" . $row['notes'] . "</td>
										</tr>";
							}
							while($n>0){
								echo "<tr><td colspan='3'>&nbsp;</td></tr>";
								$n=$n-1;
							}
						}
						else{
							echo "<tr>
									<td colspan='3'>there is no pending requests for you</td>
								</tr>
								";
						}
					?>
              </tbody>
            </table>
        </div>
    </div>
        </div>
        <div class="row">
          <div class="dash-card">
            <div class="card-header">IT Workorder</div>
            <div class="card-body">
                <a href="IT_pending.php" class="card-text">Pending Requests</a>
                <table class="table table-sm table-striped" id="myTable">
                  <thead>
                    <tr>
                    <th>Item</th>
                    <th>Requester</th>
                    <th>System Name</th>
                  </tr>
                  </thead>
                  <tbody id="tbody">
                  <?php
						$query="SELECT * FROM itorders WHERE dep='$dep' ORDER BY id DESC LIMIT 5";
						
						$statment = $connect  -> prepare ($query);
						$statment->execute();
						$result = $statment->fetchAll();
						$n=5-count($result);
						if(count($result)>0){
							foreach ($result as $row) {
								echo 	"<tr>
											<td>" . $row['id'] . "</td>
											<td>" . $row['requester'] . "</td>
											<td>" . $row['sysname'] . "</td>
										</tr>";
							}
							while($n>0){
								echo "<tr><td colspan='3'>&nbsp;</td></tr>";
								$n=$n-1;
							}
						}
						else{
							echo "<tr>
									<td colspan='3'>there is no pending requests for you</td>
								</tr>
								";
						}
					?>
                  </tbody>
                </table>
				 <?php
					$query="SELECT * FROM itorders WHERE requester='$user' AND status!='closed'";
					$statment = $connect  -> prepare ($query);
					$statment->execute();
					$result = $statment->fetchAll();
					$n=count($result);
				?>
				<div>
					<p style="display: inline-block;">Your pending requests:</p>
					<p style="display: inline-block; float:right;" ><?php echo $n; ?></p>
				</div>
				<?php
					$query="SELECT * FROM itorders WHERE dep='$dep' AND status!='Done'";
					$statment = $connect  -> prepare ($query);
					$statment->execute();
					$result = $statment->fetchAll();
					$n=count($result);
				?>
				<div>
					<p style="display: inline-block;">Department pending requests:</p>
					<p style="display: inline-block; float:right;" ><?php echo $n; ?></p>
				</div>
            </div>
        </div>
        <div class="dash-card">
          <div class="card-header">Engineering Workorder</div>
          <div class="card-body">
              <a href="Engineering_pending.php" class="card-text">Pending Requests</a>
              <table class="table table-sm table-striped" id="myTable">
                <thead>
                  <tr>
                  <th>Item</th>
                  <th>Requester</th>
                  <th>Location</th>
                </tr>
                </thead>
                <tbody id="tbody">
                <?php
						$query="SELECT * FROM engorders WHERE dep='$dep' ORDER BY id DESC LIMIT 5";
						
						$statment = $connect  -> prepare ($query);
						$statment->execute();
						$result = $statment->fetchAll();
						$n=5-count($result);
						if(count($result)>0){
							foreach ($result as $row) {
								echo 	"<tr>
											<td>" . $row['id'] . "</td>
											<td>" . $row['requester'] . "</td>
											<td>" . $row['location'] . "</td>
										</tr>";
							}
							while($n>0){
								echo "<tr><td colspan='3'>&nbsp;</td></tr>";
								$n=$n-1;
							}
						}
						else{
							echo "<tr>
									<td colspan='3'>there is no pending requests for you</td>
								</tr>
								";
						}
					?>
                </tbody>
              </table>
			  <?php
					$query="SELECT * FROM engorders WHERE requester='$user' AND status!='Done'";
					$statment = $connect  -> prepare ($query);
					$statment->execute();
					$result = $statment->fetchAll();
					$n=count($result);
				?>
				<div>
					<p style="display: inline-block;">Your pending requests:</p>
					<p style="display: inline-block; float:right;" ><?php echo $n; ?></p>
				</div>
				<?php
					$query="SELECT * FROM engorders WHERE dep='$dep' AND status!='closed'";
					$statment = $connect  -> prepare ($query);
					$statment->execute();
					$result = $statment->fetchAll();
					$n=count($result);
				?>
				<div>
					<p style="display: inline-block;">Department pending requests:</p>
					<p style="display: inline-block; float:right;" ><?php echo $n; ?></p>
				</div>
          </div>
      </div>
      <div class="dash-card">
        <div class="card-header">Outgoing Record</div>
        <div class="card-body">
            <a href="outgoing record_pending.php" class="card-text">Pending Requests</a>
            <table class="table table-sm table-striped" id="myTable">
              <thead>
                <tr>
                <th>Item</th>
                <th>Requester</th>
                <th>Status</th>
              </tr>
              </thead>
              <tbody id="tbody">
              <?php
						$query="SELECT * FROM outgoingrecords WHERE department='$dep' ORDER BY id DESC LIMIT 5";
						
						$statment = $connect  -> prepare ($query);
						$statment->execute();
						$result = $statment->fetchAll();
						$n=5-count($result);
						if(count($result)>0){
							foreach ($result as $row) {
								echo 	"<tr>
											<td>" . $row['id'] . "</td>
											<td>" . $row['requester'] . "</td>
											<td>" . $row['status'] . "</td>
										</tr>";
							}
							while($n>0){
								echo "<tr><td colspan='3'>&nbsp;</td></tr>";
								$n=$n-1;
							}
						}
						else{
							echo "<tr>
									<td colspan='3'>there is no pending requests for you</td>
								</tr>
								";
						}
					?>
              </tbody>
            </table>
			<?php
					$query="SELECT * FROM outgoingrecords WHERE requester='$user' AND status!='Approved'";
					$statment = $connect  -> prepare ($query);
					$statment->execute();
					$result = $statment->fetchAll();
					$n=count($result);
				?>
				<div>
					<p style="display: inline-block;">Your pending requests:</p>
					<p style="display: inline-block; float:right;" ><?php echo $n; ?></p>
				</div>
				<?php
					$query="SELECT * FROM outgoingrecords WHERE approver='$user'";
					$statment = $connect  -> prepare ($query);
					$statment->execute();
					$result = $statment->fetchAll();
					$n=count($result);
				?>
				<div>
					<p style="display: inline-block;">Requests require your approval:</p>
					<p style="display: inline-block; float:right;" ><?php echo $n; ?></p>
				</div>
        </div>
    </div>
        </div>
        <div class="row">
          <div class="dash-card">
            <div class="card-header">Glitch</div>
            <div class="card-body">
                <a href="Glitches_pending.php" class="card-text">Pending Requests</a>
                <table class="table table-sm table-striped" id="myTable">
                  <thead>
                    <tr>
                    <th>Item</th>
                    <th>Requester</th>
                    <th>Status</th>
                  </tr>
                  </thead>
                  <tbody id="tbody">
                  <?php
						$query="SELECT * FROM glitchrequest WHERE department='$dep' ORDER BY id DESC LIMIT 5";
						
						$statment = $connect  -> prepare ($query);
						$statment->execute();
						$result = $statment->fetchAll();
						$n=5-count($result);
						if(count($result)>0){
							foreach ($result as $row) {
								echo 	"<tr>
											<td>" . $row['id'] . "</td>
											<td>" . $row['requester'] . "</td>
											<td>" . $row['status'] . "</td>
										</tr>";
							}
							while($n>0){
								echo "<tr><td colspan='3'>&nbsp;</td></tr>";
								$n=$n-1;
							}
						}
						else{
							echo "<tr>
									<td colspan='3'>there is no pending requests for you</td>
								</tr>
								";
						}
					?>
                  </tbody>
                </table>
				<?php
					$query="SELECT * FROM glitchrequest WHERE requester='$user' AND status!='Closed'";
					$statment = $connect  -> prepare ($query);
					$statment->execute();
					$result = $statment->fetchAll();
					$n=count($result);
				?>
				<div>
					<p style="display: inline-block;">Your opened Glitches:</p>
					<p style="display: inline-block; float:right;" ><?php echo $n; ?></p>
				</div>
				<?php
					$query="SELECT * FROM glitchrequest WHERE status!='Closed'";
					$statment = $connect  -> prepare ($query);
					$statment->execute();
					$result = $statment->fetchAll();
					$n=count($result);
				?>
				<div>
					<p style="display: inline-block;">Total opened Glitches:</p>
					<p style="display: inline-block; float:right;" ><?php echo $n; ?></p>
				</div>
            </div>
        </div>
        <div class="dash-card">
          <div class="card-header">Upgrade</div>
          <div class="card-body">
              <a href="upgrade_pending.php" class="card-text">Pending Requests</a>
              <table class="table table-sm table-striped" id="myTable">
                <thead>
                  <tr>
                  <th>Item</th>
                  <th>Requester</th>
                  <th>Status</th>
                </tr>
                </thead>
                <tbody id="tbody">
                <?php
						$query="SELECT * FROM upgradereq WHERE department='$dep' ORDER BY id DESC LIMIT 5";
						
						$statment = $connect  -> prepare ($query);
						$statment->execute();
						$result = $statment->fetchAll();
						$n=5-count($result);
						if(count($result)>0){
							foreach ($result as $row) {
								echo 	"<tr>
											<td>" . $row['id'] . "</td>
											<td>" . $row['requester'] . "</td>
											<td>" . $row['status'] . "</td>
										</tr>";
							}
							while($n>0){
								echo "<tr><td colspan='3'>&nbsp;</td></tr>";
								$n=$n-1;
							}
						}
						else{
							echo "<tr>
									<td colspan='3'>there is no pending requests for you</td>
								</tr>
								";
						}
					?>
                </tbody>
              </table>
			  <?php
					$query="SELECT * FROM upgradereq WHERE requester='$user' AND status!='Closed'";
					$statment = $connect  -> prepare ($query);
					$statment->execute();
					$result = $statment->fetchAll();
					$n=count($result);
				?>
				<div>
					<p style="display: inline-block;">Your pending requests:</p>
					<p style="display: inline-block; float:right;" ><?php echo $n; ?></p>
				</div>
				<?php
					$query="SELECT * FROM upgradereq WHERE approver='$user'";
					$statment = $connect  -> prepare ($query);
					$statment->execute();
					$result = $statment->fetchAll();
					$n=count($result);
				?>
				<div>
					<p style="display: inline-block;">Requests pending your approval:</p>
					<p style="display: inline-block; float:right;" ><?php echo $n; ?></p>
				</div>
          </div>
      </div>
      <div class="dash-card">
        <div class="card-header">Transportation</div>
        <div class="card-body">
            <a href="taxi_pending.php" class="card-text">Pending Requests</a>
            
               <div class="table-wrapper-scroll-y my-custom-scrollbar">
            <table class="table table-sm table-striped" id="myTable">
              <thead>
                <tr>
                <th>Item</th>
                <th>Requester</th>
                <th>Status</th>
              </tr>
              </thead>
              <tbody id="tbody">
               <?php
						$query="SELECT * FROM taxiorder WHERE dep='$dep' ORDER BY id DESC LIMIT 5";
						
						$statment = $connect  -> prepare ($query);
						$statment->execute();
						$result = $statment->fetchAll();
						$n=5-count($result);
						if(count($result)>0){
							foreach ($result as $row) {
								echo 	"<tr>
											<td>" . $row['id'] . "</td>
											<td>" . $row['requester'] . "</td>
											<td>" . $row['status'] . "</td>
										</tr>";
							}
							while($n>0){
								echo "<tr><td colspan='3'>&nbsp;</td></tr>";
								$n=$n-1;
							}
						}
						else{
							echo "<tr>
									<td colspan='3'>there is no pending requests for you</td>
								</tr>
								";
						}
					?>
              
           
              </tbody>
            </table>
			</div>
        </div>
    </div>
        </div>
      </div>
    
  
</div>  
  
<script src="js/script.js"></script>
</body>
</html>
