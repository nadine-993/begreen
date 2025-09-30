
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

    <link
            rel="stylesheet"
            type="text/css"
            href="bootstrap-4.5.0-dist/css/bootstrap.min.css"
    />
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.10.1/jquery.min.js"></script>
</head>
<body style="background-color:#FAFAFA">

<script>
glfile=<?php echo "'GL Code/GLcode - ".$_SESSION['dep'].".json'";?>;
</script>
<?php
			if(isset($_POST["expense"])){
				$reqacc=$_SESSION['empname'];
				$req=$_POST['req'];
				$dep=$_SESSION["dep"];
				$amount0=$_POST["amount0"];
				$amount1=$_POST["amount1"];
				$amount2=$_POST["amount2"];
				$amount3=$_POST["amount3"];
				$amount4=$_POST["amount4"];
				$amount5=$_POST["amount5"];
				$amount6=$_POST["amount6"];
				$amount7=$_POST["amount7"];
				$status="requested";
				$glcode=$_POST['glcode'];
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
				$curr=$_POST['curr'];
				$total=$amount0+$amount1+$amount2+$amount3+$amount4+$amount5+$amount6+$amount7;
				$query="INSERT INTO expense values('','$reqacc','$req','$dep','$approver','$approveorder',default,'$status','$amount0','$amount1','$amount2','$amount3','$amount4','$amount5','$amount6','$amount7','$curr','$total','$glcode');";
				$statement=$connect->prepare($query);
				if($statement->execute()){
					$id=$connect->lastInsertId();
					if($_FILES['attachments']['name']!=''){
								$image = $_FILES['attachments']['name'];
								$dir="dbimgs/uploads/".$id;
								if (!file_exists($dir)) {
									mkdir($dir, 0777, true);
								}
								$target = $dir."/".basename($image);
								$sql = "INSERT INTO expenseattachs (expenseid,filename,path) VALUES (?,?,?)";
								$statement = $connect->prepare($sql);
								$statement->bindParam(1,$id);
								$statement->bindParam(2,$image);
								$statement->bindParam(3,$target);
								if($statement->execute())
								if (move_uploaded_file($_FILES['attachments']['tmp_name'], $target)) {
									echo phpAlert("Image uploaded successfully");
								}else{
									echo phpAlert("Failed to upload image");
								}
					}
					echo "<h3>Expense Request has been added successfully</h3>";
				}
				else
					echo phpAlert("Error: Couldn't add expense request");
			}
            ?>
<body>
<nav class="navbar fixed-top navbar-expand-lg navbar-dark indigo" style="background-color: teal; height: 100px;">
    <a class="navbar-brand" href="webpage3.php" style="font-size:md-form ; font-family:Grotham pro" ;><strong>FOUR
            SEASONS <br> &nbsp; &nbsp; &nbsp; &nbsp;&nbsp;&nbsp;HOTEL DAMASCUS</br></strong></a>

    <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav mr-auto">
            <li class="nav-item active">
                <img src="./images/fsh_logo.png" height="75px" ; width="60px" ;>
            </li>

        </ul>
    </div>
    <form class="form-inline my-1">

        <div class="md-form form-sm my-0" style="margin-right:40px;">

            <input class="form-control mr-sm-1" type="text" placeholder="Search" id="mySearch" onkeyup="search()"
                   aria-label="Search">
        </div>
        <a href="index.php" style="color:white" ;>Log Out </a>

    </form>
</nav>
<div class="container" style="margin-top:120px;";>
	</div>
    <div class="modal-body">
        <form method="POST" enctype="multipart/form-data">
        <table id="extable">
            <tr>
                <td>
                <div class="col-25">
                    <label for="Req">Requester</label>
                  </div>     
                </td>
                <td></td>
                <td>
                    <div class="col-75">
                    <input type="text" id="Requester" name="req" placeholder="Requester" style="width:400px" required/>
                  </div>
                </td>
				<td > 
				 <select id="Glcode2" name="glcode" style="width:200px;" >
					<option value="">-- Select --</option>
					</select>
				 </td>
                </tr>
                <!--<tr>
                    <td>
                        <div class="col-25">
                            <label for="Dep">Department</label>
                          </div>   
                    </td>
                    <td></td>
                    <td>
                        <div class="col-75">
                            <input type="text" id="Department" name="Dep" placeholder="Department" style="width:400px">
                          </div>
                    </td>
                </tr>-->
                <tr>
                    <td >
                        <div class="col-25" >
                            <label for="myCheck" >Meals And Entertainment:</label> 
                            </div>  
                    </td>
                    <td>
                        <div>
                            <input type="checkbox" id="myCheck0" onclick="myFunction0()">

                        </div>
                    </td>
                    <td>
                        <div class="col-75">
                            <input  type="amount" id="amount0" style="display:none" name="amount0" placeholder="amount" value="0">
                           </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="col-25">
                            <label for="myCheck">Hotel Room charges:</label> 
                            </div>  
                    </td>
                    <td>
                        <div>
                            <input type="checkbox" id="myCheck1" onclick="myFunction1()">
                        </div>
                    </td>
                    <td>
                        <div class="col-75">
                            <input  type="amount" id="amount1" style="display:none" name="amount1" placeholder="amount" value="0">
                            </div> 
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="col-25">
                            <label for="myCheck">Car Rental:</label> 
                            </div>
                    </td>
                    <td>
                        <div>
                            <input type="checkbox" id="myCheck2" onclick="myFunction2()">

                        </div>
                    </td>
                    <td>
                        <div class="col-75">
                            <input  type="amount" id="amount2" style="display:none" name="amount2" placeholder="amount" value="0">
                            </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="col-25">
                            <label for="myCheck">Fuel:</label> 
                            </div>
                    </td>
                    <td>
                        <div>
                            <input type="checkbox" id="myCheck3" onclick="myFunction3()">

                        </div>
                    </td>
                    <td>
                        <div class="col-75">
                            <input  type="amount" id="amount3" style="display:none" name="amount3" placeholder="amount" value="0">
                            </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="col-25">
                            <label for="myCheck">Parking:</label> 
                            </div>
                    </td>
                    <td>
                        <div>
                            <input type="checkbox" id="myCheck4" onclick="myFunction4()">

                        </div>
                    </td>
                    <td>
                        <div class="col-75">
                            <input  type="amount" id="amount4" style="display:none" name="amount4" placeholder="amount" value="0">
                            </div>  
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="col-25">
                            <label for="myCheck">Taxi,Lemo:</label> 
                            </div>   
                    </td>
                    <td>
                        <div>
                            <input type="checkbox" id="myCheck5" onclick="myFunction5()">

                        </div>
                    </td>
                    <td>
                        <div class="col-75">
                            <input  type="amount" id="amount5" style="display:none" name="amount5" placeholder="amount" value="0">
                            </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="col-25">
                            <label for="myCheck">Tips, Other For Meals:</label> 
                            </div>   
                    </td>
                    <td>
                        <div>
                            <input type="checkbox" id="myCheck6" onclick="myFunction6()">

                        </div>
                    </td>
                    <td>
                        <div class="col-75">
                            <input  type="amount" id="amount6" style="display:none" name="amount6" placeholder="amount" value="0">
                            </div>   
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="col-25">
                            <label for="myCheck">OTHER:</label> 
                            </div>   
                    </td>
                    <td>
                        <div>
                            <input type="checkbox" id="myCheck7" onclick="myFunction7()">

                        </div>
                    </td>
                    <td>
                        <div class="col-75">
                            <input  type="amount" id="amount7" style="display:none" name="amount7" placeholder="amount" value="0">
                            </div> 
                    </td>
                </tr>
               <tr>
                   <td>
                    <div class="col-25">
                        <label for="Currency">Currency</label>
                    </div>
                   </td>
                   <td>
                    <div class="col-75">
                        <select id="Currency" name="curr" style="width:100px">
                            <option value="SYP">SYP</option>
                          <option value="Dollar">Dollar</option>
                          <option value="Euro">Euro</option>
                        </select>
                      </div>  
                   </td>
               </tr> 
               <!--<tr>
                   <td>
                    <div class="col-25">
                        <label for="Amount">Amount</label>
                    </div>
                   </td>
                   <td>
                    <div class="col-75">
                        <input type="text" id="Amount" name="amount" placeholder="Amount" style="width:120px">
                    </div>
                </td>
               </tr>-->
        </table>
    </div>
   <div class="modal-footer">
	 <button class="btn btn-outline-dark" type="button" onclick="document.getElementById('getFile1').click()">Add Attachments</button>
	 <input type='file' id="getFile1" name="attachments" value="no" accept=".jpg, .jpeg, .pdf" hidden />
      <button type="submit" name="expense" value="Cash Advance Request" class="btn btn-outline-dark">Submit</button>
   </div>
</form>   
  </div>


       <script src="js/script.js"></script>

</body>
</html>