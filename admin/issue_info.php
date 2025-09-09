<?php
// session_start();
include "connection.php";
include "navbar.php";
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Issue Information</title>
  <style>
    .search {
      padding-left: 800px;
      margin-top: 20px;
    }
    .form-control {
      width: 300px;
      height: 40px;
      background-color: black;
      color: white;
    }
    body {
      background-image: url("images/aa.jpg");
      background-repeat: no-repeat;
      background-size: cover;
      background-position: center -100px;
      margin: 0;
      padding: 0;
      font-family: "Lato", sans-serif;
    }
    .sidenav {
      height: 100%;
      margin-top: 56px;
      width: 0;
      position: fixed;
      z-index: 1;
      top: 0;
      left: 0;
      background-color: #222;
      overflow-x: hidden;
      transition: 0.5s;
      padding-top: 60px;
    }
    .sidenav a {
      padding: 8px 8px 8px 32px;
      text-decoration: none;
      font-size: 25px;
      color: #818181;
      display: block;
      transition: 0.3s;
    }
    .sidenav a:hover {
      color: #f1f1f1;
    }
    .sidenav .closebtn {
      position: absolute;
      top: 0;
      right: 25px;
      font-size: 36px;
      margin-left: 50px;
    }
    #main {
      transition: margin-left .5s;
      padding: 16px;
    }
    @media screen and (max-height: 450px) {
      .sidenav { padding-top: 15px; }
      .sidenav a { font-size: 18px; }
    }
    .img-circle {
      margin-left: 20px;
    }
    .h:hover {
      color: white;
      width: 300px;
      height: 50px;
      background-color: #00544c;
    }
    .container {
      height: 800px;
      background-color: black;
      opacity: 0.8;
      color: white;
      padding: 20px;
    }
    .scroll {
      width: 100%;
      height: 400px;
      overflow: auto;
    }
    th, td {
      width: 12%;
      padding: 8px;
      text-align: center;
    }
    th {
      background-color: #46001a;
      color: white;
    }
  </style>
</head>
<body>

<!-- Side nav -->
<div id="mySidenav" class="sidenav">
  <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>

  <div style="color:white; margin-left: 60px; font-size: 20px;">
    <?php
    if (isset($_SESSION['login_user'])) {
        echo "<img class='img-circle profile-img' height=120 width=120 src='images/" . $_SESSION['pic'] . "'>";
        echo "<br><br> Welcome " . $_SESSION['login_user'];
    }
    ?>
  </div>

  <div class="h"><a href="#">Books</a></div>
  <div class="h"><a href="request.php">Book Request</a></div>
  <div class="h"><a href="issue_info.php">Issue Information</a></div>
  <div class="h"><a href="expired.php">Expired List</a></div>
</div>

<div id="main">
  <span style="font-size:30px;cursor:pointer" onclick="openNav()">&#9776; open</span>

  <script>
    function openNav() {
      document.getElementById("mySidenav").style.width = "300px";
      document.getElementById("main").style.marginLeft = "300px";
      document.body.style.backgroundColor = "rgba(0,0,0,0.4)";
    }
    function closeNav() {
      document.getElementById("mySidenav").style.width = "0";
      document.getElementById("main").style.marginLeft = "0";
      document.body.style.backgroundColor = "white";
    }
  </script>

  <div class="container">
    <h3 style="text-align:center;">Information of Borrowed Books</h3>
    <?php
    if (isset($_SESSION['login_user'])) {
        $sql = "
          SELECT a.username, a.roll, c.bid, c.name, c.authors, c.edition, b.issue_date, b.return_date 
          FROM student a 
          INNER JOIN issue_book b ON a.username = b.username 
          INNER JOIN books c ON b.bid = c.bid 
          WHERE b.approve = 'yes' 
          ORDER BY b.return_date ASC
        ";
        $res = mysqli_query($db, $sql);

        if (mysqli_num_rows($res) > 0) {
            echo "<table class='table table-bordered' style='width:100%;'>";
            echo "<tr>
                    <th>Student Username</th>
                    <th>Roll No.</th>
                    <th>Book ID</th>
                    <th>Book Name</th>
                    <th>Authors Name</th>
                    <th>Edition</th>
                    <th>Issue Date</th>
                    <th>Return Date</th>
                  </tr>";
            echo "</table>";

            echo "<div class='scroll'>";
            echo "<table class='table table-bordered'>";

            while ($row = mysqli_fetch_assoc($res)) {
                $d = date("Y-m-d");
                if ($d > $row['return_date']) {
                    $var = '<p style="color:yellow; background-color:red;">Expired</p>';
                    mysqli_query($db, "UPDATE issue_book SET approve='$var' WHERE return_date='{$row['return_date']}' AND approve='yes'");
                }

                echo "<tr>
                        <td>{$row['username']}</td>
                        <td>{$row['roll']}</td>
                        <td>{$row['bid']}</td>
                        <td>{$row['name']}</td>
                        <td>{$row['authors']}</td>
                        <td>{$row['edition']}</td>
                        <td>{$row['issue_date']}</td>
                        <td>{$row['return_date']}</td>
                      </tr>";
            }

            echo "</table>";
            echo "</div>";
        } else {
            echo "<p style='text-align:center; color:yellow;'>No books issued yet.</p>";
        }
    } else {
        echo "<h4 style='text-align:center; color:violet;'>Login to see the Information of Borrowed Books!!</h4>";
    }
    ?>
  </div>
</div>
</body>
</html>
