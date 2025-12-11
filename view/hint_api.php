<?php

header("Content-Type: application/json");

$input = json_decode(file_get_contents("php://input"), true);
$userQuestion = $input["question"] ?? "";

/* 🔑 METS ICI TA CLÉ API OPENAI */
$apiKey = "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";

$payload = [
    "model" => "gpt-4o-mini",
    "messages" => [
        [
            "role" => "system",
            "content" =>
                "Tu donnes seulement des MOTS-CLES (max 5).
                 Jamais une phrase. Jamais la réponse exacte."
        ],
        [
            "role" => "user",
            "content" => $userQuestion
        ]
    ],
    "max_tokens" => 30,
];

$ch = curl_init("https://api.openai.com/v1/chat/completions");

curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Authorization: " . "Bearer $apiKey"
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // IMPORTANT POUR LOCALHOST

$response = curl_exec($ch);

/* 🔍 DEBUG SI CURL FAIL */
if (!$response) {
    echo json_encode(["hint" => "Erreur cURL : " . curl_error($ch)]);
    exit;
}

curl_close($ch);

$data = json_decode($response, true);

$hint = $data["choices"][0]["message"]["content"] ?? "Erreur API : réponse vide.";

echo json_encode(["hint" => $hint]);
