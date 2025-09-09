<?php
include "connection.php";
include "navbar.php";
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Issued Books</title>
    <style type="text/css">
        body {
            background-image: url("images/aa.jpg");
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center;
            margin: 0;
            padding: 0;
            font-family: "Lato", sans-serif;
        }

        .container {
            width: 90%;
            margin: 50px auto;
            background-color: black;
            opacity: 0.85;
            color: white;
            padding: 20px;
            border-radius: 8px;
        }

        table {
            width: 100%;
            color: white;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 10px;
            text-align: center;
            border: 1px solid white;
        }

        th {
            background-color: #46001a;
        }

        .scroll {
            max-height: 400px;
            overflow-y: auto;
            margin-top: 10px;
        }

        h3 {
            text-align: center;
            margin-bottom: 20px;
        }

        .expired {
            color: yellow;
            background-color: red;
            padding: 5px;
            border-radius: 4px;
        }

    </style>
</head>
<body>
<div class="container">
    <h3>My Issued Books</h3>

    <?php
    if (isset($_SESSION['login_user'])) {
        $username = $_SESSION['login_user'];

        $sql = "SELECT books.bid, books.name, books.authors, books.edition, 
                       issue_book.issue_date, issue_book.return_date, issue_book.approve
                FROM issue_book 
                INNER JOIN books ON issue_book.bid = books.bid
                WHERE issue_book.username = '$username' 
                ORDER BY issue_book.return_date ASC";

        $res = mysqli_query($db, $sql);

        if (mysqli_num_rows($res) > 0) {
            echo "<div class='scroll'>";
            echo "<table>";
            echo "<tr>
                    <th>Book ID</th>
                    <th>Book Name</th>
                    <th>Author</th>
                    <th>Edition</th>
                    <th>Issue Date</th>
                    <th>Return Date</th>
                    <th>Status</th>
                  </tr>";

            while ($row = mysqli_fetch_assoc($res)) {
                $today = date("Y-m-d");
                $status = $row['approve'];

                if ($status == 'yes') {
                    if ($today > $row['return_date']) {
                        $status = "<span class='expired'>Expired</span>";
                    } else {
                        $status = "Issued";
                    }
                }

                echo "<tr>
                        <td>{$row['bid']}</td>
                        <td>{$row['name']}</td>
                        <td>{$row['authors']}</td>
                        <td>{$row['edition']}</td>
                        <td>{$row['issue_date']}</td>
                        <td>{$row['return_date']}</td>
                        <td>$status</td>
                      </tr>";
            }

            echo "</table>";
            echo "</div>";
        } else {
            echo "<h4 style='text-align:center; color:violet;'>No books issued yet.</h4>";
        }
    } else {
        echo "<h4 style='text-align:center; color:violet;'>Please login to see your issued books.</h4>";
    }
    ?>
</div>
</body>
</html>
