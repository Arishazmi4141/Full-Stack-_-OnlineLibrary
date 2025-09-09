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
            width: 350px;
            margin: 30px auto;
            color: white;
            background-color: #013220;
            padding: 20px;
            border-radius: 10px;
        }

        .wrapper img {
            border-radius: 50%;
            margin-bottom: 15px;
        }

        .wrapper table {
            color: white;
            font-size: 16px;
            width: 100%;
        }

        .wrapper h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #9de4f0ff;
        }

        .edit-btn {
            float: right;
            width: 70px;
            margin: 10px;
            background: #9de4f0ff;
            color: black;
            font-weight: bold;
        }
    </style>
</head>
<body style="background-color:#004528;">

<div class="container">
    <form action="" method="post">
        <button class="btn btn-default edit-btn" name="submit1">Edit</button>
    </form>

    <div class="wrapper">
        <?php
        if (isset($_POST['submit1'])) {
            echo "<script>window.location='edit.php'</script>";
        }

        $q = mysqli_query($db, "SELECT * FROM student WHERE username='$_SESSION[login_user]';");
        $row = mysqli_fetch_assoc($q);
        ?>

        <h2>My Profile</h2>

        <div style="text-align:center;">
            <!-- Display Profile Image -->
            <img class="img-circle profile-img" height="110" width="120" src="images/<?php echo $row['pic']; ?>">
            <br>
            <b>Welcome,</b>
            <h4><?php echo $_SESSION['login_user']; ?></h4>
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
