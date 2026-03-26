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

<!DOCTYPE HTML>
<html lang="en-US">
<head>
	<meta charset="UTF-8">
	<title>Registration</title>
	<link rel="stylesheet" href=
"https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity=
"sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
	<link rel="icon" href="icon/reg.png" />
	<style type="text/css">

        label { display: inline-block; width: 130px; text-align: left;
		font-size:15px; }
#first{
	width:200px;
	height:30px;
}
#first:hover{
	
	border-color:black;
}
#color{
	color:black;
}
input[type="radio"]{
	accent-color:black;
}
		ul{
			margin:0px;
			padding:0px;
			list-style: none;
		}
		ul li{
			float:left;
			width:220px;
			height:40px;
			background-color:#27ae60;
			opacity:.8;
			line-height: 40px;

			font-size:20px;
			margin-right:2px;
		}

		ul li a{
			text-decoration: none;
			color:black;
			text-transform: uppercase;
			font-weight: bold;
			display:block;
		}
		ul li a:hover{
			background-color:red;
		}
		ul li ul li{
			display:none;
		}
		ul li:hover ul li{
			display:block;
		}
	.reg{
		height: 550px;
		margin-left: 500px;
		border:none;
        background-color:rgba(255, 255, 255, 0.8);
		margin-left:35%;
		border-radius:20px;
		padding:20px 30px;
		box-shadow:0 0 20px 9px rgba(0, 0, 0, 0.12);
		max-width:400px;
		width:100;
		align-items:center;
		justify-content:center;
		}
       #button{
		width:150px;
			padding: 8px;
			margin-left:40px;
			border-radius:20px;
			margin:35px 0;
			position:relative;
			outline:none;
			border:none;
			margin-right:20px;
			box-shadow:-3px -5px 10px white inset,3px 5px 10px rgba(114,113,113,0.4);
		}
#button:hover{
	
	color:white;
	box-shadow:-3px -5px 10px white inset,3px 5px 10px rgba(172, 169, 169, 0.4)inset;
}
	</style>
</head>
<body>
<h2 align="center">Donor Registration</h2>
    <br />

	<form style="text-align:justify;font-size:18px;color:#FF5733" method="post"> 
	
<div class="reg">
	<table><tr>
	<label for="first" id="color"><i class="fas fa-user"></i>  Full Name:</label>
	<input id="first" type="text" name="name" autofocus required />

	<br /><br />

	<label id="color"><i class="fa-solid fa-droplet"></i>  Blood Group:</label>

	<select name="bgroup" style="border-radius: 10px">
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

	<br /><br />

	<label for="Gender"id="color"><i class="fa-solid fa-person-half-dress"></i>   Gender:</label>
	<label style="color:black"><input type="radio" name="gender" value="Male" id="color"/>Male</label>
	<label style="color:black"><input type="radio" name="gender" value="Female" id="color"/>Female</label>
	

	<br /><br />

	<label for="age"id="color"><i class="fa-solid fa-calendar-days"></i>  Age:</label>
	<input id="first" type="number" placeholder="" name="age" required />
	<br /><br />
	<label for="weight"id="color"><i class="fa-solid fa-weight-scale"></i>  Weight:</label>
	<input id="first" type="text" name="weight" placeholder="" required />
	<br /> <br />

	<label id="color"><i class="fa-solid fa-calendar"></i>  Last Donated:</label>
			<input id="first" name="date" type="date" value="2019-01-01">
		 <br /><br />



	<label for="phone"id="color"><i class="fa-solid fa-phone"></i>  Phone Number:</label>
	<input id="first" type="tel" name="number" required />

	<br /><br />

	<label for="address"id="color"><i class="fa-solid fa-location-dot"></i>  Address:</label>
	<textarea name="address" id="first"  cols="35" rows="4"required></textarea>
	<br /><br />
	<b><input name="sub"id="button" type="submit" value="Submit" style="background:rgb(90, 149, 226);font-size:18px;" />
		<b><input type="reset" id="button" value="Reset" style="background:rgb(226, 65, 59);font-size:18px;" />
		<br /><br />
    </div>

	</div>
<br>

	</form>
	

    <?php
    if(isset($_POST['sub'])){
        $name=$_POST['name'];
        $bgroup=$_POST['bgroup'];
        $gender=$_POST['gender'];
        $age=$_POST['age'];
        $weight=$_POST['weight'];
        $date=$_POST['date'];
        $number=$_POST['number'];
        $address=$_POST['address'];
				$id=uniqid();

        $q=$db->prepare("INSERT INTO donor(id,name,bgroup,gender,age,weight,date,number,address) VALUES (:id,:name,:bgroup,:gender,:age,:weight,:date,:number,:address)");

        $q->bindValue('id',$id);
        $q->bindValue('name',$name);
        $q->bindValue('bgroup',$bgroup);
        $q->bindValue('gender',$gender);
        $q->bindValue('age',$age);
        $q->bindValue('weight',$weight);
        $q->bindValue('date',$date);
        $q->bindValue('number',$number);
        $q->bindValue('address',$address);

        if($q->execute()){

					//$latitude=$_POST['latitude'];
					//$longitude=$_POST['longitude'];
					//$l=$db->prepare("INSERT INTO location(id,latitude,longitude) VALUES (:id,:latitude,:longitude)");
					//$l->bindValue('id',$id);
					//$l->bindValue('latitude',$latitude);
					//$l->bindValue('longitude',$longitude);

        //if($l->execute()){
		if($age>=18){
	          echo "<script>alert('Registration Succesfull!')</script>";
              }
        else{
            echo "<script>alert('Registration Failed!.You are not eligible to donate blood')</script>";
        }
	}
	}
    ?>

</body>
</html>