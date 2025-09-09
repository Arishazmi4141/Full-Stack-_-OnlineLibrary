<?php
  include "navbar.php";
  include "connection.php";
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Feedback</title>
  <link rel="stylesheet" type="text/css" href="style1.css">
  
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">

  
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

  
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

<style type="text/css">
  body{
    margin-top: 0px;
    background-image: url(images/66.jpg);
     background-repeat: no-repeat;
    background-size: cover;
/*    background-position: center;*/
    position: relative; 
    }
    .wrapper{
      padding: 10px;
      margin: -20px auto;
      width:900px;
      height: 600px;
      background-color: black;
      opacity: .8;
      color: white;
      margin-top: 50px;
/*      top: 30px;*/
      
    }

  .form-control{
    height: 70px;
    width: 60%;
  }

  .scroll{
    width: 100%;
    height: 300px;
    overflow: auto;
  }
  
</style>


</head>
<body>
<div class="wrapper">
  <h4>If you have any suggestions or queries , please comment below:</h4>

  <form style="" action="" method="post">
    <input class="form-control" type="text" name="comment" placeholder="Write Something......."><br>
    <input class="btn btn-default" type="submit" name="submit" value="Comment" style="width: 100px; height: 35px;">
    
  </form>
  <br>

<div class="scroll ">
  
  <?php
    if(isset($_POST['submit'])) 
    {
     $sql="INSERT INTO `comment` VALUES('','$_SESSION[login_user]','$_POST[comment]');";
     if(mysqli_query($db,$sql)){
      $q="SELECT * FROM `comment` ORDER BY `comment`.`ID` DESC;";
      $res=mysqli_query($db,$q);

      echo "<table class='table table-bordered'>";
      while ($row=mysqli_fetch_assoc($res)) {
        echo "<tr>";
           echo "<td>"; echo $row['username']; echo "</td>";
          echo "<td>"; echo $row['comment']; echo "</td>";
 
        echo "</tr>";
        
      }
     }

    }
    else{

      $q="SELECT * FROM `comment` ORDER BY `comment`.`ID` DESC";
      $res=mysqli_query($db,$q);

      echo "<table class='table table-bordered'>";
      while ($row=mysqli_fetch_assoc($res)) {
        echo "<tr>";
            echo "<td>"; echo $row['username']; echo "</td>";
 
          echo "<td>"; echo $row['comment']; echo "</td>";
 
        echo "</tr>";
        
      }
    }


  ?>
  </div>
</div>
</body>
</html>
