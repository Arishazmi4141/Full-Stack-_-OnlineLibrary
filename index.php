<?php
  session_start();
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Library Management System</title>
	<link rel="stylesheet" type="text/css" href="style1.css">
</head>
<style type="text/css">
	nav{
    float: right;
    word-spacing: 30px;
    padding: 20px;
	/* width: 100%; */
	}
	nav li{
    display: inline-block;
    line-height: 80px;

}
</style>
<body>
	<div class="wrapper">
		
	
	<header>
   <div class="logo">
	<img  src="images/9.png">
	<h1 style="color: white;">ONLINE LIBRARY MANAGEMENT SYSTEM</h1>
	</div>
    <?php

      if (isset($_SESSION['login_user'])) {
      	?>
      	<nav>
			<ul>
				<li><a href="index.php">HOME</a></li>
			    <li><a href="books.php">BOOKS</a></li>
                <li><a href="logout.php">LOGOUT</a></li>
                <li><a href="feedback.php">FEEDBACK</a></li>
			</ul>
		</nav>
		<?php
      	
      }

      else{
       	 ?>
		       	 <nav>
					<ul>
						<li><a href="index.php">HOME</a></li>
					    <li><a href="books.php">BOOKS</a></li>
		                <li><a href="login.php">LOGIN</a></li>
		                <!-- <li><a href="">ADMIN-LOGIN</a></li> -->
		                <li><a href="feedback.php">FEEDBACK</a></li>
					</ul>
				</nav>
		<?php
      }
    	?>


	
		
	</header>
	<section>
		<div class="sec_img">
			
		
		<br><br><br><br><br><br>
		<div class="box">
			<br><br><br>
			<h1 style="text-align: center; font-size: 35px;">Welcome to Library</h1><br>
			<h1 style="text-align: center; font-size: 25px;">Opens at:9:00 </h1><br>
			<h1 style="text-align: center; font-size: 25px;">Closes at:15:00</h1><br>
			
		</div>
		</div>
	</section>
   
    </div>
    <?php
     include "footer.php"
    ?>
</body>
</html>