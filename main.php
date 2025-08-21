<?php

    $message = "No comments yet..";

    include("database.php");

    if (!$conn) {
        die("Verbindung fehlgeschlagen: ". mysqli_connect_error());
    }

    $sql = "SELECT comment FROM comment";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<div class='card'>" . $row['comment'] . "</div>";
        }
    }
    else {
        echo"<h2>" . $message . "</h2>";
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comments</title>

    <style>

        body{
            display: flex;
            flex-direction: row;
            gap: 1rem;
            flex-wrap: wrap;

            overflow-x: hidden;
            background-color: gray;
            font-family:'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
        }

        h1{
            position: relative;
            color: greenyellow;
            text-decoration: underline;
            float: right;
            top: -14rem;
        }

        h2{
            color: greenyellow;
            text-align: center;
            text-decoration: underline;
        }

        .card{
            display: flex;
            flex-direction: row;
            flex-wrap: wrap;
            width: 12rem;
            height: 12rem;
            background-color: black;
            border: solid 5px greenyellow;
            border-radius: 20px;
            box-shadow: 4px 4px 10px black;
            color: greenyellow;
            text-align: center;
            justify-content: center;
            align-items: center;
        }

    </style>

</head>
<body>
    
</body>
</html>