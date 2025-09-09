<?php
include "connection.php";
include "navbar.php";
?>

<!DOCTYPE html>
<html>
<head>
   <meta charset="utf-8">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <title>Profile</title>
   <style type="text/css">
      .wrapper {
         width: 400px;
         margin: 50px auto;
         color: white;
         background: rgba(0,0,0,0.6);
         padding: 20px;
         border-radius: 10px;
         text-align: center;
      }
      .profile-img {
         border-radius: 50%;
         object-fit: cover;
      }
      .table {
         width: 100%;
         margin-top: 20px;
         color: white;
      }
      .btn {
         margin-bottom: 15px;
      }
   </style>
</head>
<body style="background-color:#13132f;">

   <div class="container"> 
      <form action="" method="post">   
         <button class="btn btn-default" style="float:right; width: 70px;" name="submit1" type="submit"> Edit </button>
      </form>

      <div class="wrapper">
         <?php
         if(isset($_POST['submit1'])) {
            echo "<script>window.location='edit.php';</script>";
         }

         // Fetch user details from database
         $q = mysqli_query($db, "SELECT * FROM admin WHERE username='" . $_SESSION['login_user'] . "';");
         $row = mysqli_fetch_assoc($q);
         ?>

         <h2>My Profile</h2>

         <?php
         // Show Profile Image
         if(!empty($row['pic'])) {
            echo "<img class='profile-img' height='120' width='120' src='images/".$row['pic']."'>";
         } else {
            echo "<img class='profile-img' height='120' width='120' src='images/default.png'>";
         }
         ?>

         <div>
            <h4>Welcome, <?php echo $_SESSION['login_user']; ?></h4>
         </div>

         <table class="table table-bordered">
            <tr>
               <td><b>First Name:</b></td>
               <td><?php echo $row['first']; ?></td>
            </tr>
            <tr>
               <td><b>Last Name:</b></td>
               <td><?php echo $row['last']; ?></td>
            </tr>
            <tr>
               <td><b>Username:</b></td>
               <td><?php echo $row['username']; ?></td>
            </tr>
            <tr>
               <td><b>Password:</b></td>
               <td><?php echo $row['password']; ?></td>
            </tr>
            <tr>
               <td><b>Email:</b></td>
               <td><?php echo $row['email']; ?></td>
            </tr>
            <tr>
               <td><b>Contact No.:</b></td>
               <td><?php echo $row['contact']; ?></td>
            </tr>
         </table>
      </div>
   </div>

</body>
</html>
