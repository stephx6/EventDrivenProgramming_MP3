<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];

    // SET COOKIE
    setcookie('username', $username, time() + 3600);

    //SESSION 
    $_SESSION['username'] = $username;




    header("Location: quiz.php");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz</title>
    <script src="script.js" defer></script>
</head>

<body>

    <?php
    // Include the header
    include "header.html";
    ?>

    <form action="index.php" method="post">
        <div class="container">

            <?php
            if (isset($_COOKIE['username'])) {
                echo "<h2>Welcome back " . $_COOKIE['username'] . "!<br> </h2>";
            }
            ?>

            <label for="username">USERNAME:</label>
            <input type="text" name="username" id="username" >
            <input type="submit" name="submit-name" id="submit-name" class="submit-name">
        </div>
    </form>
</body>

</html>

<style>
    form {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 75vh;
    }

    .container {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        color: #F8F8F8;
        gap: 2rem;
        background-color: #0E0E0E;
        width: 400px;
        height: 400px;
        font-family: Arial, Helvetica, sans-serif;
        border-radius: 2.5rem;
    }

    .submit-name {
        padding: 0.8rem;
        border: none;
        background-color: aqua;
        border-radius: 0.8rem;
        cursor: pointer;
    }
</style>