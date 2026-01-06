<?php
require_once("./misc/connect.php");

header('Content-Type: application/json');

$id = intval($_GET['id']);
$odpowiedz = mysqli_real_escape_string($c, $_GET['odpowiedz']);

$query = mysqli_query($c, "SELECT Ok, Odp_a, Odp_b, Odp_c, Odp_d FROM questions WHERE Id = $id");
$question = mysqli_fetch_assoc($query);
$poprawna_odpowiedz = strtoupper($question['Ok']);

$czy_poprawna = (strtoupper($odpowiedz) === $poprawna_odpowiedz);

$check = mysqli_query($c, "SELECT id_pytania FROM ukonczone WHERE id_pytania = $id");

if (mysqli_num_rows($check) == 0) {
    mysqli_query($c, "INSERT INTO ukonczone (id_pytania, dobrze, zlePoRazPierwszy) VALUES ($id, " . ($czy_poprawna ? '1' : '0') . ", " . ($czy_poprawna ? '0' : '1') . ")");
} else {
    mysqli_query($c, "UPDATE ukonczone SET dobrze = " . ($czy_poprawna ? '1' : '0') . " WHERE id_pytania = $id");
}

$correctAnswerText = $question['Odp_' . strtolower($poprawna_odpowiedz)];

if ($czy_poprawna) {
    echo json_encode([
        "correct" => true,
        "message" => "Gratulacje, odpowiedź była poprawna!"
    ]);
} else {
    echo json_encode([
        "correct" => false,
        "message" => "Niestety, odpowiedź była błędna.",
        "correctAnswer" => $poprawna_odpowiedz,
        "correctAnswerText" => $correctAnswerText
    ]);
}
?>
