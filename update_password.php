<?php
	include "connection.php";
	include "navbar.php";


?>



<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Change Password</title>
	<style type="text/css">
		body{
			
			height: 650px;
			background-image: url(images/change.jpeg);
/*			background-repeat: no-repeat;*/
		    background-size: cover;
			background-position: center;
			position: relative; 
		}

		.wrapper{
			width: 400px;
			height: 400px;
			margin: 100px auto;
			background-color: black;
			opacity: .7;
			color: white;
			padding: 27px 15px;
			text-align: center;
			border-radius: 10px;

		}

		.form-control{
			width: 300px;

		}

		label{
	font-size: 18px;
	font-weight: 600;

}
	</style>
</head>
<body>
	<div class="wrapper">	
		<div style="text-align:center;">
		<h1 style="text-align:center; font-size:35px; font-family: Lucida Console;">Change Your Password</h1>
        </div>

        <div style="padding-left: 40px; text-align: center;">
      <form name="login" action="" method="post">
   			
   			<b><p style="text-align: left; padding-left:50px; font-size:15px;font-weight: 700;">Update as:</p></b>
        	<input style="margin-left:-70px ; width:18px;" type="radio" name="user" id="admin" value="admin">
   			<label for="admin">Admin</label>
   			<input  style="margin-left:70px ; width:18px;" type="radio" name="user" id="student" value="student" checked="">
   			<label for="student">Student</label>


        	<input type="text" name="username" class="form-control" placeholder="Username" required=""><br>
        	<input type="text" name="email" class="form-control" placeholder="E-mail" required=""><br>

        	<input type="text" name="password" class="form-control" placeholder="New Password" required=""><br>
        	<button class="btn btn-default" type="submit" name="submit">Update</button>
        	
        </form>
        </div>
	</div>
	<?php
        if(isset($_POST['submit'])){
        	if($_POST['user']=='admin'){
        	if(mysqli_query($db,"UPDATE admin SET password='$_POST[password]' WHERE username='$_POST[username]' AND email='$_POST[email]'; ")){
        		?>
        		<script type="text/javascript">
     		alert("This Password Updated Successfully");

     	</script>
        		<?php
        	}
        }
        else{
        	if(mysqli_query($db,"UPDATE student SET password='$_POST[password]' WHERE username='$_POST[username]' AND email='$_POST[email]'; ")){
        		?>
        		<script type="text/javascript">
     		alert("This Password Updated Successfully");

     	</script>
     	<?php
        }
    }

    ?>
    	<script type="text/javascript">
    		window.location="login.php";
    	</script>
    	<?php
        }
	?>

</body>
</html>