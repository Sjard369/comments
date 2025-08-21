<?php

    include("database.php");

    $comment = "";

    if (isset($_POST['submit'])) {
        $comment = $_POST["comment"];
        if (empty($comment)) {
            echo"<script>alert('Please write a comment')</script>";
        }
        elseif (isset($comment)) {
            $sql = "INSERT INTO `comment` (`comment`) VALUES ('$comment')";
            mysqli_query($conn, $sql);

            mysqli_close($conn);
            header("Location: main.php"); // Weiterleitung
        }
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
            background-color: gray;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
        }

        h1{
            align-items: center;
            text-align: center;
            color: greenyellow;
        }

        .card-login{
            background-color: black;
            border: 2.6px solid greenyellow;
            width: 50%;
            height:40vh;
            border-radius: 20px;
            left: 50%;
            top: 50%;
            transform: translate(50%, 50%);
            box-shadow: 4px 4px 10px black;
            color: greenyellow;
        }

        h3{
            color: greenyellow;
            text-align: center;
            text-decoration: underline;
        }

    
        form{
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }

        .Go{
            cursor: pointer;
            padding: 0.5rem 2rem;
        }

        .comment{
            width: 50%;
            height: 4rem;
        }

    </style>

</head>

<body>

    <h1>Comment</h1>

    <div class="card-login">
        
        <h3>Your message - choose !</h3>
        <form action="index.php" method="POST">
            <label for="comment">comment :</label> <br>
            <input type="text" name="comment" class="comment"> <br>
            <input type="submit" name="submit" value="Go" class="Go">
        </form>

    </div>
    
</body>

</html>