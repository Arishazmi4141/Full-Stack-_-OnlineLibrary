<?php
include "connection.php";
include "navbar.php";
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Profile</title>

    <style type="text/css">
        .form-control {
            width: 280px;
            height: 38px;
        }

        form {
            padding-left: 615px;
        }

        label {
            color: wheat;
            padding-left: 5px;
        }
    </style>
</head>
<body style="background-color:#6262bf">

<h2 style="text-align:center; color:black;"><b>Edit Information</b></h2>

<?php
$sql = "SELECT * FROM student WHERE username='" . $_SESSION['login_user'] . "'";
$result = mysqli_query($db, $sql) or die(mysqli_error($db));

while ($row = mysqli_fetch_assoc($result)) {
    $first = $row['first'];
    $last = $row['last'];
    $username = $row['username'];
    $password = $row['password'];
    $email = $row['email'];
    $contact = $row['contact'];
    $pic = $row['pic'];
}
?>

<div class="profile_info" style="text-align:center;">
    <span style="color:white; font-size:30px">Welcome,</span>
    <h4 style="color:white; font-size:20px;"><?php echo $_SESSION['login_user']; ?></h4>
</div><br>

<div class="form1">
    <form action="" method="post" enctype="multipart/form-data">

        <!-- Show Current Profile Image -->
        <?php if (!empty($pic)) { ?>
            <img src="images/<?php echo $pic; ?>" height="100" width="100" style="border-radius:50%;"><br><br>
        <?php } ?>

        <input class="form-control" type="file" name="file">

        <label><h4><b>First Name:</b></h4></label>
        <input class="form-control" type="text" name="first" value="<?php echo $first; ?>">

        <label><h4><b>Last Name:</b></h4></label>
        <input class="form-control" type="text" name="last" value="<?php echo $last; ?>">

        <label><h4><b>Username:</b></h4></label>
        <input class="form-control" type="text" name="username" value="<?php echo $username; ?>">

        <label><h4><b>Password:</b></h4></label>
        <input class="form-control" type="text" name="password" value="<?php echo $password; ?>">

        <label><h4><b>E-mail:</b></h4></label>
        <input class="form-control" type="text" name="email" value="<?php echo $email; ?>">

        <label><h4><b>Contact:</b></h4></label>
        <input class="form-control" type="text" name="contact" value="<?php echo $contact; ?>"><br>

        <div style="padding-left:100px"><button class="btn btn-default" type="submit" name="submit">Save</button></div>

    </form>
</div>

<?php
if (isset($_POST['submit'])) {
    $first = $_POST['first'];
    $last = $_POST['last'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];

    $update_image = ""; // To store image query if needed

    if (!empty($_FILES['file']['name'])) {
        $filename = $_FILES['file']['name'];
        $tempname = $_FILES['file']['tmp_name'];
        $folder = "images/";

        // Validate image type
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (in_array($ext, $allowed_ext)) {
            // Create unique file name to avoid overwrite
            $newfilename = uniqid() . "." . $ext;

            if (move_uploaded_file($tempname, $folder . $newfilename)) {
                $update_image = ", pic='$newfilename'";
            } else {
                echo "<script>alert('Image upload failed!');</script>";
            }
        } else {
            echo "<script>alert('Only JPG, JPEG, PNG, GIF files are allowed');</script>";
        }
    }

    $sql1 = "UPDATE student 
             SET first='$first', last='$last', username='$username', password='$password', email='$email', contact='$contact' $update_image 
             WHERE username='" . $_SESSION['login_user'] . "'";

    if (mysqli_query($db, $sql1)) {
        echo "<script>alert('Profile updated successfully'); window.location='profile.php';</script>";
    } else {
        echo "<script>alert('Error updating profile');</script>";
    }
}
?>

</body>
</html>
