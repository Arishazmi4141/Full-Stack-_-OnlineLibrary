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

	section{
		margin-top: -20px;
	}
	</style>


</head>
<body>
   
   <section>
   	<div class="reg_img">
   		
   	
   	
   	<div class="box2">
   		<h1 style="text-align:center; font-size:35px; font-family: Lucida Console;">Library Management System</h1>
   		<h1 style="text-align:center; font-size:25px; ">User Registration Form</h1>

   		<form name="Registrationn" action="" method="post">
   			
   			<div class="login">

   		   <input class="form-control" type="name" name="first" placeholder="First Name" required=""><br>

   		   <input class="form-control" type="name" name="last" placeholder="Last Name" required=""><br>
   		   
   		   <input class="form-control"  type="text" name="username" placeholder="Username" required=""><br>
   		   
   		   <input class="form-control" type=password name="password" placeholder="Password"required=""><br>
   		   
   		   <input class="form-control" type="text" name="roll" placeholder="Roll No." required=""><br>
   		   
   		   <input class="form-control" type="text" name="email" placeholder="E-mail Id" required=""><br>
   		   
   		   <input class="form-control" type="text" name="contact" placeholder="Phone No." required=""><br>
 
 	  	

   		  
   		   
   		   <input class="btn btn-default" type="submit" name="submit" value="Sign Up" style="color: black; width: 70px; height: 30px; text-align: center;">
   		   </div>
   		</form>
   		
   	</div>
   	</div>
   </section>

<?php
if (isset($_POST['submit'])) {
    // Ensure $db is a valid database connection

    $count=0;
    $sql="SELECT username from student";
    $res=mysqli_query($db,$sql);

    while($row=mysqli_fetch_assoc($res)){
    	if($row['username']==$_POST['username'])
    	{
    		$count=$count+1;
    	}
    }

if($count==0){
    mysqli_query($db,"INSERT INTO `student` (`first`, `last`, `username`, `password`, `roll`, `email`, `contact`,`pic`) 
    
    VALUES ('$_POST[first]', '$_POST[last]', '$_POST[username]', '$_POST[password]', '$_POST[roll]', '$_POST[email]', '$_POST[contact]' , 'abc.png')");

   

?>
	
 		<script type="text/javascript">
 			alert("Registered Successfully");
 			window.location="../login.php";
 		</script>
<?php
}

else{
?>
<script type="text/javascript">
	alert("This username already exist!");
</script>
<?php

}
}


?>



</body>