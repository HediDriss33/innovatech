<?php

require_once(__DIR__ . '/../Model/Feedback.php'); // Assuming you have a Feedback model

class IARecommender
{
    /**
     * Génère des recommandations basées sur :
     * - la catégorie
     * - la note moyenne des feedbacks
     */
    public function recommendGames(array $games): array
    {
        $scoredGames = [];

        foreach ($games as $game) {

            $score = 0;

            // Bonus catégorie
            if (isset($game['categorie'])) {
                $score += $this->categoryBonus($game['categorie']);
            }

            // Note moyenne des feedbacks
            $avgNote = $this->getAverageFeedback($game['idJeu'] ?? 0);
            if ($avgNote !== null) {
                $score += $avgNote * 10; // pondération : 1 note = 10 points
            }

            $scoredGames[] = [
                'idJeu' => $game['idJeu'] ?? 0,
                'nom' => $game['titre'] ?? 'Titre Inconnu',
                'categorie' => $game['categorie'] ?? '',
                'score' => $score
            ];
        }

        // Trier par score décroissant
        usort($scoredGames, fn($a, $b) => $b['score'] <=> $a['score']);

        // Garder les 3 meilleurs
        return array_slice($scoredGames, 0, 3);
    }

    /**
     * Retourne un bonus de score selon la catégorie
     */
    private function categoryBonus(string $cat): int
    {
        $cat = strtolower($cat);

        return match ($cat) {
            'aventure' => 20,
            'sport' => 15,
            'rpg' => 25,
            'stratégie' => 10,
            default => 5,
        };
    }

    /**
     * Récupère la note moyenne pour un jeu
     */
    private function getAverageFeedback(int $idJeu): ?float
    {
        if ($idJeu <= 0) return null;

        $sql = "SELECT AVG(note) as moyenne FROM feedback WHERE idJeu = :idJeu";
        $db = config::getConnexion();

        try {
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':idJeu', $idJeu, PDO::PARAM_INT);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            return $result['moyenne'] !== null ? (float)$result['moyenne'] : null;
        } catch (Exception $e) {
            return null; // si erreur, ignorer le score feedback
        }
    }
}
