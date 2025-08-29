<?php
    session_start();

    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RESULTS</title>
</head>
<body>
    <div class="container">
        <div class="wrapper">
          
                <?php
                $finalScore = $_SESSION['score'];

                if($finalScore <= 1){
                    echo  "<h1>Nice Try!, Your final Score is</h1>";
                    echo "<h1> $finalScore</h1>"; 
                }

               else{
                    echo "<h1>Congrats your final score is</h1>";
                    echo "<h1> $finalScore</h1>";
                }
                ?>
        </div>
    </div>
</body>
</html>

<style>
    .container{
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 75vh;
    }

    .wrapper{
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        background-color: #0E0E0E;
        color: #F8F8F8;
        padding: 2rem;
        border-radius: 2rem;
        font-family: Arial, Helvetica, sans-serif;
    }
</style>