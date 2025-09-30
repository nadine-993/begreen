<?php
include('dbconnection.php');
session_start();
if(!isset($_POST["print"])){
    echo phpAlert("Faild to retrive Printable Document. You will be redirected to current requests page","outgoing record.php");
}
else{
    $reqid=$_POST["print"];
    $requestor=$_POST['requestor'];
    $date=$_POST['date'];
    $dep = $_POST['department'];
    $query="select * from outgoingrecords where id='$reqid'";
    $total=0;
    $statement=$connect->prepare($query);
    if($statement->execute()){
        $result=$statement->fetchAll();
    }
}
?>
    <!DOCTYPE HTML>
    <html>
    <head>
        <title>Print Outgoing Request</title>
        <link href="css/print.css" rel="stylesheet"/>
    </head>
    <body>
    <div align="center">
        <button id="printButton" onclick="printPage()">Print</button>
    </div>
    <div id="header">
        <h3>Outgoing Request</h3>
    </div>
    <div id="info">
        <table width="100%" style="margin-top:50px;">
            <tr>
                <td style='text-align:center;' width="50%" colspan="5">Request Date: <?php echo $date; ?></td>
            </tr>
            <tr>
                <td>Department:</td>
                <td><?php echo $dep; ?></td>
                <td width="200px"></td>
                <td style='text-align:"right";'>Requested By:</td>
                <td><?php echo $requestor; ?></td>
            </tr>
        </table>
    </div>
    <div id="requestdetails">
        <?php
			foreach($result as $row){
                echo "<table border='thin' width='100%' style='margin-top:100px;border-collapse: collapse;'>
        <tr>
            <th>ID</th>
            <th>Requester</th>
            <th>Department</th>
            <th>Item Name</th>
            <th>No. of Items</th>
            <th>Reason</th>
            <th>Date</th>
            <th>Approver</th>
        </tr>
        <tr style='text-align:center;'>
            <td>".$row['id']."</td>
            <td>".$row['requester']."</td>
            <td>".$row['department']."</td>
            <td>".$row['itemname']."</td>
            <td>".$row['numberofitems']."</td>
            <td>".$row['reason']."</td>
            <td>".$row['date']."</td>
            <td>".$row['approver']."</td>
        </tr>
        </table>";
        }
        ?>
    </div>
    <div id="footer " style="position: absolute;
  width:21cm;
  top: 20.5cm;">
        <table style= "width:100%; text-align: center">
            <?php
            $query="SELECT * FROM outgoingrecordsactions where recordid='$reqid'";
            $statement=$connect->prepare($query);
            $statement->execute();
            $signees=array();
            $signs=array();
            $dates=array();
            $occs=array();
            $deps=array();
            $i=0;
            $result=$statement->fetchAll();
            foreach($result as $row){
                $signees[$i]=$row['approver'];
                $dates[$i]=$row['date'];
                $occs[$i]=$row['occupation'];
                $deps[$i]=$row['department'];
                $query="SELECT * FROM accounts where empname='$signees[$i]'";
                $statement=$connect->prepare($query);
                $statement->execute();
                $result2=$statement->fetchAll();
                foreach($result2 as $row){
                    $signs[$i]=$row['signature'];
                    $i++;
                }
            }
            ?>
            <tr>
                <?php
                for($index=0;$index<$i;$index++){
                    echo "<th>".$deps[$index]."</th>";
                }
                ?>
            </tr>
            <tr>
                <?php
                for($index=0;$index<$i;$index++){
                    echo "<th>".$signees[$index]."</th>";
                }
                ?>
            </tr>
            <tr>
                <?php
                for($index=0;$index<$i;$index++){
                    echo "<th>".$occs[$index]."</th>";
                }
                ?>
            </tr>
            <tr>
                <?php
                for($index=0;$index<$i;$index++){
                    echo "<td>".$dates[$index]."</td>";
                }
                ?>
            </tr>
            <tr>
                <?php
                for($index=0;$index<$i;$index++){
                    echo "<td><img src='".$signs[$index]."' width='100px' alt='signature'/></td>";
                }
                ?>
            </tr>
        </table>

    </div>
    <script>
        function printPage(){
            btprint=document.getElementById("printButton");
            btprint.style.display="none";
            window.print();
            btprint.style.display="block";
        }
    </script>
    </body>
    </html>
