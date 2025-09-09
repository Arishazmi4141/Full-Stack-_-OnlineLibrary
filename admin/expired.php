<?php
include "connection.php";
include "navbar.php";
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Expired Books</title>
<style type="text/css">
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
    background-position: center 0px;
    margin: 0;
    padding: 0;
    font-family: "Lato", sans-serif;
    height: 900px;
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
    height: 600px;
    background-color: black;
    opacity: .8;
    color: white;
}
.scroll {
    width: 100%;
    height: 500px;
    overflow: auto;
}
th, td {
    width: 10%;
}
</style>
</head>
<body>

<div id="mySidenav" class="sidenav">
<a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>

<div style="color:white; margin-left: 60px;font-size: 20px;">
<?php
if (isset($_SESSION['login_user'])) {
    echo "<img class='img-circle profile-img' height=120 width=120 src='images/".$_SESSION['pic']."'>";
    echo "<br><br>";
    echo " Welcome ".$_SESSION['login_user'];
}
?>
</div>

<div class="h"><a href=""> Books</a></div>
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
    document.getElementById("main").style.marginLeft= "0";
    document.body.style.backgroundColor = "white";
}
</script>

<div class="container">
<?php
if (isset($_SESSION['login_user'])) {
?>
<div class="search">
<form method="post" action="" name="form1">
    <input type="text" name="username" class="form-control" placeholder="Username" required=""><br>
    <input type="text" name="bid" class="form-control" placeholder="Book ID" required=""><br>
    <button class="btn btn-default" name="submit" type="submit">Submit</button><br>
</form>
</div>

<?php
if (isset($_POST['submit'])) {
    $var1 = '<p style="color:white; background-color:green;">Returned</p>';
    mysqli_query($db, "UPDATE issue_book SET approve='$var1' WHERE username='$_POST[username]' AND bid='$_POST[bid]';");
    mysqli_query($db, "UPDATE books SET quantity=quantity+1 WHERE bid='$_POST[bid]';");
}
?>

<h3 style="text-align:center;">Date Expired List</h3>

<?php
$sql = "
SELECT a.username, a.roll, c.bid, c.name, c.authors, c.edition, 
       b.approve, b.issue_date, b.return_date
FROM student a 
INNER JOIN issue_book b ON a.username = b.username 
INNER JOIN books c ON b.bid = c.bid 
WHERE b.approve != '' AND b.approve != 'Yes' 
ORDER BY b.return_date ASC;
";

$res = mysqli_query($db, $sql);

// Check for SQL errors
if (!$res) {
    die("Query Failed: " . mysqli_error($db));
}

echo "<table class='table table-bordered' style='width:104%;'>";
echo "<tr style='background-color:#46001a;'>";
echo "<th>Student Username</th>";
echo "<th>Roll No.</th>";
echo "<th>Book ID</th>";
echo "<th>Book Name</th>";
echo "<th>Authors Name</th>";
echo "<th>Edition</th>";
echo "<th>Status</th>";
echo "<th>Issue Date</th>";
echo "<th>Return Date</th>";
echo "</tr>";
echo "</table>";

echo "<div class='scroll'>";
echo "<table class='table table-bordered'>";

while ($row = mysqli_fetch_assoc($res)) {
    echo "<tr>";
    echo "<td>".$row['username']."</td>";
    echo "<td>".$row['roll']."</td>";
    echo "<td>".$row['bid']."</td>";
    echo "<td>".$row['name']."</td>";
    echo "<td>".$row['authors']."</td>";
    echo "<td>".$row['edition']."</td>";
    echo "<td>".$row['approve']."</td>";
    echo "<td>".$row['issue_date']."</td>";
    echo "<td>".$row['return_date']."</td>";
    echo "</tr>";
}
echo "</table>";
echo "</div>";

} else {
    echo "<h4 style='text-align:center; color:violet;'>Login to see the Information of Borrowed Books!!</h4><br>";
}
?>
</div>
</div>
</body>
</html>
