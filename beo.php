<!DOCTYPE HTML>
<?php
				include('dbconnection.php');
				session_start();
				$user=$_SESSION['empname'];
				$dep=$_SESSION['dep'];
				$occid=$_SESSION['occid'];
				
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
        
              // Get the current page number of view
              if (!isset ($_GET['page']) ) {
                  $page = 1;
              } else {
                  $page = $_GET['page'];
              }
      
              // Pagination Formula
              $results_per_page = 25;
              $page_first_result = ($page-1) * $results_per_page;
        
				?>
<html>
<head>
<title>Banquet Event Orders</title>
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<link rel="stylesheet" type="text/css" href="css/style3.css" />
<link rel="stylesheet" href="css/stylesidebar.css">
<link rel="stylesheet" href="css/styleheader.css">

<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" type="text/css" href="bootstrap-4.5.0-dist/css/bootstrap.min.css" />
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

	<form method="POST" id="filter-form" action="beo">
		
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
<div class="body-container">
   <div class="table-wrapper-scroll-y my-custom-scrollbar;">
    <table class="table table-sm table-striped" id="myTable">
        <thead>
	      <tr>
       <th>ID</th>
       <th>Requester</th>
		<th>Request Date</th>
		<th>From Date</th>
		<th>To Date</th>
		<th>Notes</th>
		<th>Path</th>
	  
	  </tr>
     </thead>
	 
       <tbody id="tbody">
        <?php
      
            $query = "SELECT * FROM beo ";
			
			if (!empty($_POST['start_date'])) {
				$query .= ' AND date >= "'. $_POST['start_date'].'"';
			}
			if (!empty($_POST['end_date'])) {
				$query .= ' AND date <= "'.$_POST['end_date'].'"';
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
					foreach($result as $row){
						$x=$row['id'];
						$query1='select * from beoattachs where beoid='.$x;
						$statement1=$connect->prepare($query1);
						$path1="none";
						if($statement1->execute()){
							$result1=$statement1->fetchAll();
							foreach($result1 as $row1){
								$path1=$row1['path'];
							}
						}
						echo "<tr>
	<td>".$row['id']."</td>
	<td>".$row['requester']."</td>
	<td>".$row['requestdate']."</td>
	<td>".$row['datefrom']."</td>
	<td>".$row['dateto']."</td>
	<td>".$row['notes']."</td>
	<td><a class='btn btn-outline-primary' href='".$path1."' target='_blank'>VIEW Attachment</a></td>";
					}
				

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
</body>
</html>
