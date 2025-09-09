<?php
  include "connection.php";
  include "navbar.php";
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Student Registration</title>
	<link rel="stylesheet" type="text/css" href="style1.css">
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">	
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>	
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
<style type="text/css">

	section {
    margin: 0; /* Removes any default margin */
    padding: 0; /* Removes any default padding */
    height: 100vh; /* Ensures the section fills the viewport height */
    width: 100%; /* Ensures the section fills the viewport width */
    background-image: url(images/reg.jpeg);
    background-repeat: no-repeat; /* Prevents image repetition */
    background-size: cover; /* Makes the image cover the entire section */

	margin-top: -21px;
    background-position: center; /* Centers the image */
}
	.box{
    height: 400px;
    width: 450px;
    background-color: #030002;
    margin: 0px auto;
    position: relative;
/*    top: -100px !important;*/
    opacity: .8;
    color: white;
    padding: 20px;
    border-radius: 10px;
    text-align: center;
    top: 120px;
    padding-top: 150px;
}
	label{
	font-size: 18px;
	font-weight: 600;

}
	

	</style>


</head>
<body>
   
   <section>
   	<div class="box">	
   		<form name="signup" action="" method="post">
   			
   			<b><p style="text-align: left; padding-left:50px; font-size:15px;font-weight: 700;">Sign Up as:</p></b><br><br>

   			<input style="text-align: left;margin-left:-43px; width:18px;" type="radio" name="user" id="admin" value="admin">

   			<label for="admin">Admin</label>

   			<input  style=" width:18px;" type="radio" name="user" id="student" value="student" checked="">

   			<label for="student">Student</label>
   			&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp

   			<button class="btn btn-default" type="submit" name="submit1" style="color:black; font-weight:700;width: 70px;height: 30px;">OK</button>

   		</form>
   	</div>
   	<?php
   	if(isset($_POST['submit1']))
   	{

   		if($_POST['user']=='admin'){
   			?>


 		<script type="text/javascript">
 			window.location="admin/registration.php"
 		</script>
     	<?php
   		}

   		else{
   			?>


 		<script type="text/javascript">
 			window.location="student/registration.php"
 		</script>
     	<?php
   		}
   	}


   	?>
   </section>

</body>
</html>