<?php
session_start();
include('header/header.php');
include('header/connection.php');
if(isset($_SESSION['loggedin'])==true){
	include('header/navadmin.php');
}
else {
	include('header/navuser.php');
}
?>

<!DOCTYPE html>
<head>
<title>Donor List | Welcome</title>
<link rel="stylesheet" href=
"https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity=
"sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
<style>
	input {
		border:1px solid black;
		border-radius:4px;
		padding:8px 10px;
		width:100px;
		
	}
	input:hover{
		background:rgb(110,110,110);
	color:white;
	}
#customers {
  font-family: "Trebuchet MS", Arial, Helvetica, sans-serif;
  border-collapse: collapse;
  width: 90%;
	margin: 5px;
  text-align: center;
}
#customers td, #customers th {
  border: 1px solid #ddd;
  padding: 18px;
}

#customers tr:nth-child(even){background-color: #f2f2f2;}

#customers tr:hover {background-color: #ddd;}

#customers th {
  padding-top: 12px;
  padding-bottom: 12px;
  text-align: center;
  background-color: #FF5733;
  color: white;
}
</style>
</head>
  <br>
  <div class="blood">
    <label>Search The Donors</label>
    <br><br>
  <label><i class="fas fa-droplet"></i>  Blood Group: </label>
<form class="" action="" method="post">
  <select name="bgroup">
    <option>Select</option>
    <option>A+</option>
    <option>A-</option>
    <option>B+</option>
    <option>B-</option>
    <option>AB+</option>
    <option>AB-</option>
    <option>O+</option>
    <option>O-</option>

    </select>
    <br>
	<input type="submit" value="Search" name="sub" >

<?php// include 'map.php'; ?>
    </form>
</div>
<br></br>

<?php
if(isset($_POST['sub']))
{
  $bgroup=$_POST['bgroup'];
	//$latitude=$_POST['latitude'];
	//$longitude=$_POST['longitude'];


?>
	<h1 align="center">Donor List</h1>
	<br>
	<table id="customers" style="margin: 0px auto;">

	  <tr>
			<th>ID</th>
	    <th>Name</th>
	    <th>Blood Group</th>
	    <th>Gender</th>
			<th>Age</th>
			<th>Weight</th>
			<th>Last Donated</th>
			<th>Phone Number</th>
			<th>Address</th>

	  </tr>
		<?php
		//$ql=$db->query("SELECT id, abs('$latitude' - latitude) AS a FROM location ORDER BY a LIMIT 2");
		//while ($pl=$ql->fetch(PDO::FETCH_OBJ)) {
		//$id=$pl->id;

	$q=$db->query("SELECT * FROM donor WHERE bgroup='$bgroup'");
	//$count=0;
	while ($p=$q->fetch(PDO::FETCH_OBJ)) {
		
            
	        $d=$p->date;
	        $current=date("Y/m/d");
	        $month=((strtotime($current) - strtotime($d))/60/60/24)/30;

	     if($month>=3.0) {
	      ?>
		  <tr>
	      <td><?= $p->id; ?></td>
	      <td><?= $p->name; ?></td>
	      <td><?= $p->bgroup; ?></td>
	  	  <td><?= $p->gender; ?></td>
	  	  <td><?= $p->age; ?></td>
	  	  <td><?= $p->weight; ?></td>
	      <td><?= $p->date; ?></td>
	      <td><?= $p->number; ?></td>
	    	<td><?= $p->address; ?></td>
		 </tr>
	  <?php
		 }
	    }

	    ?>
		</table>
		<?php
	}
		 ?>
	

</body>
</html>