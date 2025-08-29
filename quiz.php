<?php
session_start();


function displayQuestions($qNum, $question, $choices)
{
    echo "
<strong>
    <h2>$qNum $question</h2>
</strong>";

    foreach ($choices as $choice) {
        echo "<input type=radio name='q$qNum' value='$choice'> $choice <br>";
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $score = 0;
    // Check answers
    switch ($_POST['q1']) {
        case 'white':
            $score++;
            break;
    }

    switch ($_POST['q2']) {
        case 46:
            $score++;
            break;
    }

    switch ($_POST['q3']) {
        case 'glycolisis':
            $score++;
            break;
    }

    $_SESSION['score'] = $score;
    header("Location: result.php");
    exit();
}





?>
<form action="" method="post">
    <?php
    displayQuestions(1, "Whats the color of the moon", ["blue",  "violet", "white"]);
    displayQuestions(2, "How many chromosomes does a human have", [46, 23, 24]);
    displayQuestions(3, "It is the cycle of breaking down glucose", ["citric acid cycle", "glycolisis", "glycogenesis"]);
    ?>
    <input type="submit" name="submit-quiz" id="">
</form>