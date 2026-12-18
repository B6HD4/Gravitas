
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
<link rel="stylesheet" href="../css/styleArticle.css">

<style>
' . $cssCanvas . '
' . $css . '
</style>

</head>
<body>


' . $html . '


<script>

document.addEventListener("DOMContentLoaded", function () {

    // Parcourir chaque quiz indépendamment
    document.querySelectorAll(".quiz-container").forEach(function (quiz, quizIndex) {

        const items = Array.from(quiz.querySelectorAll(".quiz-item"));
        const resultButton = quiz.querySelector(".quiz-result-button");
        const totalResult = quiz.querySelector(".quiz-total-result");

        if (items.length === 0) return;

        // Désactiver le bouton de résultat au départ
        if (resultButton) {
            resultButton.disabled = true;
        }

        // Initialiser chaque question
        items.forEach(function (item, index) {

            const button = item.querySelector(".quiz-submit");
            const feedback = item.querySelector(".quiz-feedback");
            const answerElements = item.querySelectorAll(".quiz-answer");

            if (!button || !feedback || answerElements.length === 0) {
                return;
            }

            // Groupe radio indépendant pour chaque question
            const groupName = "question-" + quizIndex + "-" + index;

            answerElements.forEach(function (answer) {

                const input = answer.querySelector("input");

                if (!input) return;

                input.type = "radio";
                input.name = groupName;
                input.value = answer.getAttribute("data-value") || "";

            });

            if (button.dataset.quizInitialized === "true") {
                return;
            }

            button.dataset.quizInitialized = "true";

            button.addEventListener("click", function (event) {

                event.preventDefault();

                if (button.disabled) return;

                // Récupérer la réponse sélectionnée
                const selectedAnswer = item.querySelector(
                    ".quiz-answer input[type=\"radio\"]:checked"
                );

                if (!selectedAnswer) {

                    feedback.textContent = "Veuillez sélectionner une réponse.";
                    feedback.style.color = "orange";

                    return;
                }

                // Trouver la bonne réponse
                let correctAnswer = null;

                answerElements.forEach(function (answer) {

                    if (answer.getAttribute("data-correct") === "true") {
                        correctAnswer = answer.getAttribute("data-value");
                    }

                });

                // Vérifier la réponse
                const isCorrect =
                    correctAnswer !== null &&
                    selectedAnswer.value === correctAnswer;

                if (isCorrect) {

                    feedback.textContent = "Bonne réponse !";
                    feedback.style.color = "green";

                } else {

                    feedback.textContent = "Mauvaise réponse !";
                    feedback.style.color = "red";

                }

                // Enregistrer le résultat de cette question
                item.dataset.quizValidated = "true";
                item.dataset.quizCorrect = isCorrect ? "true" : "false";

                // Bloquer les réponses de cette question uniquement
                answerElements.forEach(function (answer) {

                    const input = answer.querySelector("input");

                    if (input) {
                        input.disabled = true;
                    }

                });

                button.disabled = true;
                button.textContent = "Réponse validée";

                // Vérifier si toutes les questions de ce quiz sont terminées
                const allValidated = items.every(function (question) {
                    return question.dataset.quizValidated === "true";
                });

                if (allValidated && resultButton) {
                    resultButton.disabled = false;
                }

            });

        });

        // Afficher la note globale du quiz
        if (resultButton && totalResult) {

            resultButton.addEventListener("click", function (event) {

                event.preventDefault();

                if (resultButton.disabled) return;

                const allValidated = items.every(function (question) {
                    return question.dataset.quizValidated === "true";
                });

                if (!allValidated) return;

                // Compter les bonnes réponses
                let score = 0;

                items.forEach(function (question) {

                    if (question.dataset.quizCorrect === "true") {
                        score++;
                    }

                });

                const total = items.length;
                const percentage = Math.round((score / total) * 100);

                // Afficher le résultat
                totalResult.textContent =
                    score + " bonne(s) réponse(s) sur " +
                    total + " questions. Note : " +
                    percentage + " %.";

                totalResult.style.color = "#198754";
                totalResult.style.fontWeight = "bold";

                // Empêcher de demander le résultat plusieurs fois
                resultButton.disabled = true;
                resultButton.textContent = "Résultat affiché";

            });

        }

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
