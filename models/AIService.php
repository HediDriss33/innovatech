<?php
// models/AIService.php

// Intégration de la configuration du nouveau projet
require_once __DIR__ . '/../config/db.php'; 

class AIService {
    private $apiKey;
    // Endpoint pour le modèle gemini-2.5-flash
    private $endpoint = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent";

    public function __construct() {
        // Clé API Gemini
        $this->apiKey = 'AIzaSyB825JAE7uT2oUjYCwa_6-msFaXOL5i1-c'; 
    }

    /**
     * Génère un résumé du post et de ses commentaires via l'API Gemini.
     */
    public function generateSummary($postTitle, $postContent, $comments) {
        
        // --- ANTI-COUPURE 1 : Augmenter le temps d'exécution PHP ---
        set_time_limit(60); 
        
        // 1. CONSTRUIRE LE PROMPT
        $fullText = "Titre du Post: " . $postTitle . "\n";
        $fullText .= "Contenu du Post: " . $postContent . "\n\n";
        $fullText .= "--- Commentaires ---\n";
        
        foreach ($comments as $comment) {
            // Assurez-vous de bien décoder pour un prompt propre
            $commentContent = htmlspecialchars_decode($comment['content'] ?? '', ENT_QUOTES); 
            $fullText .= " - " . ($comment['pseudo'] ?? 'Inconnu') . ": " . $commentContent . "\n";
        }

        $instruction = "Agis comme un modérateur de forum. Lis le fil de discussion complet ci-dessous et génère un résumé objectif et très concis (maximum 4 phrases) de l'idée principale et des conclusions atteintes. Rédige en français et commence le résumé par 'Synthèse :'.";

        // 2. PRÉPARATION DES DONNÉES (Payload JSON)
        $data = [
            "contents" => [
                [
                    "role" => "user",
                    "parts" => [
                        ["text" => $instruction . "\n\n" . $fullText]
                    ]
                ]
            ],
            "generationConfig" => [ 
                "maxOutputTokens" => 2048, 
                "temperature" => 0.2
            ]
        ];

        $payload = json_encode($data);
        
        // 3. ENVOI DE LA REQUÊTE cURL
        $ch = curl_init();
        
        $urlWithKey = $this->endpoint . "?key=" . $this->apiKey;

        curl_setopt($ch, CURLOPT_URL, $urlWithKey); 
        
        // --- ANTI-COUPURE 2 : Augmenter le Timeout cURL ---
        curl_setopt($ch, CURLOPT_TIMEOUT, 45); 
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 15); 
        
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Accept: application/json',
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        // 4. TRAITEMENT DE LA RÉPONSE
        if ($httpCode !== 200) {
            error_log("Erreur API Gemini (Code HTTP: $httpCode): $response");
            $errorData = json_decode($response, true);
            $errorMessage = $errorData['error']['message'] ?? "Erreur inconnue.";
            return "Erreur (Code $httpCode): " . $errorMessage;
        }

        $result = json_decode($response, true);
        
        if (isset($result['candidates'][0]['content']['parts'][0]['text'])) {
            return trim($result['candidates'][0]['content']['parts'][0]['text']);
        }
        
        if (isset($result['candidates'][0]['finishReason'])) {
            return "Erreur de génération (Raison: " . $result['candidates'][0]['finishReason'] . ")";
        }

        return "Erreur interne lors de la lecture de la réponse IA.";
    }
}