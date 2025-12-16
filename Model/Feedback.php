<?php
class Feedback {

    // Propriétés de la classe
    private ?int $idFeedback = null;
    private ?int $note = null;
    private ?string $commentaire = null; 
    private ?int $idJeu = null;
    private ?int $idUtilisateur = null;

    public function __construct(
        ?int $note = null, 
        ?string $commentaire = null,
        ?int $idJeu = null,
        ?int $idUtilisateur = null,
        ?int $idFeedback = null 
    ) {
        $this->idFeedback = $idFeedback;
        $this->note = $note;
        $this->commentaire = $commentaire;
        $this->idJeu = $idJeu;
        $this->idUtilisateur = $idUtilisateur;
    }

    // Getters
    public function getIdFeedback(): ?int {
        return $this->idFeedback;
    }

    public function getNote(): ?int {
        return $this->note;
    }

    public function getCommentaire(): ?string {
        return $this->commentaire;
    }

    /*
    // La méthode getDateFeedback est supprimée
    public function getDateFeedback(): ?string {
        return $this->dateFeedback;
    }
    */

    public function getIdJeu(): ?int {
        return $this->idJeu;
    }

    public function getIdUtilisateur(): ?int {
        return $this->idUtilisateur;
    }

    // Setters
    public function setIdFeedback(?int $idFeedback): void {
        $this->idFeedback = $idFeedback;
    }

    public function setNote(?int $note): void {
        $this->note = $note;
    }

    public function setCommentaire(?string $commentaire): void {
        $this->commentaire = $commentaire;
    }

    /*
    // La méthode setDateFeedback est supprimée
    public function setDateFeedback(?string $dateFeedback): void {
        $this->dateFeedback = $dateFeedback;
    }
    */

    public function setIdJeu(?int $idJeu): void {
        $this->idJeu = $idJeu;
    }

    public function setIdUtilisateur(?int $idUtilisateur): void {
        $this->idUtilisateur = $idUtilisateur;
    }
}
?>