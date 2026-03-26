<?php
include('header/connection.php');
include('header/header.php');
include('header/navuser.php');
$page='http://localhost/bloodconnect/home.php';
 ?>
 <!DOCTYPE html>
 <html lang="en" dir="ltr">
   <head>
<style>
  #login{
      height: 400px;
		margin-left: 500px;
		border:none;
        background-color:rgba(255, 255, 255, 0.8);
		margin-left:5%;
		border-radius:5px;
		padding:20px 30px;
		box-shadow:0 0 20px 9px rgba(0, 0, 0, 0.12);
		
		width:600px;
    }
</style>
     <title>Blood Donation | Welcome</title>
     <link rel="stylesheet" href="./css/style.css">
     <link rel="stylesheet" href=
"https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity=
"sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
   </head>

   <body>

<div align="center" >
  <br><br>
<label><b><font size="6" color="#032B41">Admin Login</font></b></label>
<br><br>
  <form action="" method="post" id="login" >
  <table align="center" id="table">
    <tr>
      <td width="250px" height="80px"><b><font size="5"><i class="fas fa-user"></i> Username</b></td></tr>
      <tr><td width="250px" height="80px"><input type="text" name="un" placeholder="Enter username" style="font-size: 16px; width: 440px; height: 50px; border-radius: 10px;"></td>
    </tr>
    <tr>
      <td width="250px" height="80px"><b><font size="5"><i class="fas fa-key"></i> Password</font></b></td></tr>
      <tr><td width="250px" height="80px"> <input type="password" name="ps" placeholder="Enter password" style="font-size: 16px; width: 440px; height: 50px; border-radius: 10px" id="myInput"></td>
      <td width="250px" height="80px">  <input type="checkbox" onclick="myFunction()"><font size="4"> Show Password</font></td>
    </tr>

    <tr>
      <td></td><tr><td><input type="submit" name="sub" value="Login" style="font-size: 18px;margin-left:80px; width: 200px; height: 40px; border-radius: 5px;"></td>

    </tr>
  </table>
  </form>
  <br><br>

<?php
if(isset($_POST['sub']))
{
  $un=$_POST['un'];
  $ps=$_POST['ps'];
$q=$db->query("SELECT * FROM admin WHERE uname='$un' && pass='$ps'");
$q->execute();
$res=$q->fetchAll(PDO::FETCH_OBJ);
if($res)
{
  session_start();
    $_SESSION['loggedin'] = true;
    $_SESSION['uname'] = $un;
  header('Location: '.$page);
}
else {
  echo "<script>alert('Wrong User!')</script>";
}
}
?>

</div>
<script>
function myFunction() {
  var x = document.getElementById("myInput");
  if (x.type === "password") {
    x.type = "text";
  } else {
    x.type = "password";
  }
}
</script>

</body>
</html>