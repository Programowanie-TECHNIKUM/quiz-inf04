<?php

require_once("./misc/connect.php");

function completedQuestions()
{
    global $c;
    $completed = mysqli_query($c, "SELECT COUNT(*) FROM questions, ukonczone WHERE questions.Id = ukonczone.id_pytania AND ukonczone.dobrze = TRUE");
    $howManyQuestions = mysqli_query($c, "SELECT COUNT(*) FROM questions");

    $fetchNumberCompleted = mysqli_fetch_array($completed)[0];
    $fetchhowManyQuestions = mysqli_fetch_array($howManyQuestions)[0];

    $roznica = $fetchhowManyQuestions - $fetchNumberCompleted;

    echo "<h2>$fetchNumberCompleted/$fetchhowManyQuestions (pozostało: $roznica)</h2>";
}

function randomQuestion()
{
    global $c;
    $question = mysqli_query($c, "SELECT * FROM questions WHERE Id NOT IN (SELECT id_pytania FROM ukonczone) ORDER BY RAND() LIMIT 1");
    $fetchQuestion = mysqli_fetch_assoc($question);
    
    if (!$fetchQuestion) {
        echo "<h1>Brak pytań!</h1>";
        return;
    }
    
    $id = $fetchQuestion['Id'];

    echo "<h1>" . htmlspecialchars($fetchQuestion['Pytanie']) . "</h1>";
    echo "<p>ID pytania: $id (dla testow)</p>";

    if (strlen($fetchQuestion['Zalacznik']) != 0) {
        $path = "./images/" . $fetchQuestion['Zalacznik'];

        if (!str_contains($fetchQuestion['Zalacznik'], ".")) {
            $path .= file_exists($path . ".jpg") ? ".jpg" : ".png";
        }

        echo "<img src='" . htmlspecialchars($path) . "' />";
    }

    echo "<div id='answers'>";
    echo "<button class='answer-btn' onclick='handleSubmit(event, \"A\", " . $id . ")'>" . htmlspecialchars($fetchQuestion['Odp_a']) . "</button>";
    echo "<button class='answer-btn' onclick='handleSubmit(event, \"B\", " . $id . ")'>" . htmlspecialchars($fetchQuestion['Odp_b']) . "</button>";
    echo "<button class='answer-btn' onclick='handleSubmit(event, \"C\", " . $id . ")'>" . htmlspecialchars($fetchQuestion['Odp_c']) . "</button>";
    echo "<button class='answer-btn' onclick='handleSubmit(event, \"D\", " . $id . ")'>" . htmlspecialchars($fetchQuestion['Odp_d']) . "</button>";
    echo "</div>";
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Egzamin - powtórka</title>
    <style>
        * {
            font-family: Arial, sans-serif;

            text-align: center;

        }
        .img {
            max-width: 400px;
            height: auto;
        }
        .answer-btn {
            display: block;
            width: 100%;
            margin: 10px 0;
            padding: 15px;
            font-size: 16px;
            cursor: pointer;
            border: 2px solid #ccc;
            background: white;
            transition: all 0.3s;
        }
        .answer-btn:hover:not(:disabled) {
            background: #f0f0f0;
        }
        .answer-btn.correct {
            background: #4CAF50;
            color: white;
            border-color: #4CAF50;
        }
        .answer-btn.incorrect {
            background: #f44336;
            color: white;
            border-color: #f44336;
        }
        .answer-btn:disabled {
            cursor: not-allowed;
        }
    </style>
</head>

<body>
    <?php
    completedQuestions();
    randomQuestion();
    ?>

    <button onclick="location.href='bledne.php'">pokaz tylko niepoprawne</button>
    <button onclick="location.href='lista.php'">pokaz liste</button>
    <script>
    function handleSubmit(event, odpowiedz, id) {
        const clickedButton = event.target;
        const buttons = document.querySelectorAll('.answer-btn');
        buttons.forEach(btn => btn.disabled = true);
        
        fetch(`sprawdz.php?id=${id}&odpowiedz=${odpowiedz}`)
            .then(response => response.json())
            .then(data => {
                if (data.correct) {
                    clickedButton.classList.add('correct');
                } else {
                    clickedButton.classList.add('incorrect');
                    buttons.forEach(btn => {
                        if (btn.onclick.toString().includes(`"${data.correctAnswer}"`)) {
                            btn.classList.add('correct');
                        }
                    });
                }
                
                setTimeout(() => location.reload(), 2000);
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Wystąpił błąd!');
                buttons.forEach(btn => btn.disabled = false);
            });
    }
    </script>
</body>
</html>
