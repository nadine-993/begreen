<!-- connection.php -->
<?php
$connect = new PDO("mysql:host=localhost:3308;dbname=fshticket_db;charset=utf8mb4", "root", "");
$connect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


function phpAlert($msg , $link = "") {
    echo '<script type="text/javascript">';
	echo 'alert("' . $msg . '");';
	if($link!='')
		echo 'window.location.href="'.$link.'";';
	echo '</script>';
}
?>
