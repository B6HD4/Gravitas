
<?php

header('Content-Type: application/json; charset=utf-8');

$directory = '../pages/';

if (!is_dir($directory)) {
    mkdir($directory, 0755, true);
}

$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['projectData'], $data['filename'])) {
    http_response_code(400);
    echo json_encode(['success' => false]);
    exit;
}

// Sécuriser le nom du fichier
$filename = preg_replace('/[^a-zA-Z0-9_-]/', '', $data['filename']);

if (empty($filename)) {
    http_response_code(400);
    echo json_encode(['success' => false]);
    exit;
}

$html = $data['html'] ?? '';
$css = $data['css'] ?? '';
$cssCanvas = $data['cssCanvas'] ?? '';

$page = '<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="stylesheet" href="../node_modules/bootstrap/dist/css/bootstrap.css">
<link rel="stylesheet" href="../src/style.css">

<style>
' . $cssCanvas . '
' . $css . '
</style>

</head>
<body>


' . $html . '


<script>
document.addEventListener("DOMContentLoaded", function () {

    document.querySelectorAll(".quiz-item").forEach(function (item, index) {

        const button = item.querySelector(".quiz-submit");
        const feedback = item.querySelector(".quiz-feedback");
        const answerElements = item.querySelectorAll(".quiz-answer");

        if (!button || !feedback || answerElements.length === 0) {
            return;
        }

        // Créer un groupe radio indépendant pour cette question
        const groupName = "question-" + index;

        answerElements.forEach(function (answer) {

            const input = answer.querySelector("input");

            if (!input) return;

            // Une seule réponse peut être choisie par question
            input.type = "radio";
            input.name = groupName;

            // Récupérer la valeur définie dans GrapesJS
            input.value = answer.getAttribute("data-value") || "";

        });

        if (button.dataset.quizInitialized === "true") {
            return;
        }

        button.dataset.quizInitialized = "true";

        button.addEventListener("click", function (event) {

            event.preventDefault();

            if (button.disabled) return;

            // Récupérer la réponse sélectionnée dans cette question
            const selectedAnswer = item.querySelector(
                ".quiz-answer input[type=\"radio\"]:checked"
            );

            if (!selectedAnswer) {

                feedback.textContent = "Veuillez sélectionner une réponse.";
                feedback.style.color = "orange";

                return;
            }

            // Trouver la bonne réponse de cette question
            let correctAnswer = null;

            answerElements.forEach(function (answer) {

                const isCorrect = answer.getAttribute("data-correct");

                if (isCorrect === "true") {
                    correctAnswer = answer.getAttribute("data-value");
                }

            });

            // Comparer la réponse choisie avec la bonne réponse
            if (
                correctAnswer !== null &&
                selectedAnswer.value === correctAnswer
            ) {

                feedback.textContent = "Bonne réponse !";
                feedback.style.color = "green";

            } else {

                feedback.textContent = "Mauvaise réponse !";
                feedback.style.color = "red";

            }

            // Bloquer uniquement les réponses de cette question
            answerElements.forEach(function (answer) {

                const input = answer.querySelector("input");

                if (input) {
                    input.disabled = true;
                }

            });

            button.disabled = true;
            button.textContent = "Réponse validée";

        });

    });

});
</script>


</body>
</html>';

// Enregistrer le HTML
file_put_contents(
    $directory . $filename . '.html',
    $page,
    LOCK_EX
);

// Enregistrer le JSON
file_put_contents(
    $directory . $filename . '.json',
    json_encode($data['projectData'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
    LOCK_EX
);

echo json_encode([
    'success' => true,
    'filename' => $filename
]);

?>
