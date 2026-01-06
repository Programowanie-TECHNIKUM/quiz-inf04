<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<style>
    * {
        font-family: Arial, sans-serif;

        text-align: center;

    }
    .img {
        max-width: 400px;
        height: auto;
    }
    </style>

<body>
    <h1>Lista pytan na ktore odpowiedziales blednie po raz pierwszy</h1>
    <?php
    require_once("./misc/connect.php");
    $q = mysqli_query($c, "SELECT questions.Id, questions.Pytanie, questions.Odp_a, questions.Odp_b, questions.Odp_c, questions.Odp_d FROM questions JOIN ukonczone ON questions.Id = ukonczone.id_pytania WHERE ukonczone.zlePoRazPierwszy = 1");
    while ($row = mysqli_fetch_assoc($q)) {
        $id = $row['Id'];
        $questionText = htmlspecialchars($row['Pytanie']);
        $odp_a = htmlspecialchars($row['Odp_a']);
        $odp_b = htmlspecialchars($row['Odp_b']);
        $odp_c = htmlspecialchars($row['Odp_c']);
        $odp_d = htmlspecialchars($row['Odp_d']);
        echo "<h2>Pytanie ID: $id</h2>";
        echo "<p>$questionText</p>";
        echo "<li>A: $odp_a</li>";
        echo "<li>B: $odp_b</li>";
        echo "<li>C: $odp_c</li>";
        echo "<li>D: $odp_d</li>";
        echo "<hr />";
    }
    ?>
    <button onclick="location.href='index.php'">pokaz wszystkie</button>
    <button onclick="location.href='lista.php'">pokaz liste</button>
</body>

</html>