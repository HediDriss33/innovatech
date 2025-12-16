<?php
class Jeu {

    private ?int $idJeu = null;
    private ?string $titre = null;
    private ?string $description = null;
    private ?string $lienJeu = null;
    private ?string $categorie = null;
    private ?string $niveauImpact = null;
    private ?int $idAdmin = null;

    // Constructor
    public function __construct(
        ?int $idJeu = null,
        ?string $titre = null,
        ?string $description = null,
        ?string $lienJeu = null,
        ?string $categorie = null,
        ?string $niveauImpact = null,
        ?int $idAdmin = null
    ) {
        $this->idJeu = $idJeu;
        $this->titre = $titre;
        $this->description = $description;
        $this->lienJeu = $lienJeu;
        $this->categorie = $categorie;
        $this->niveauImpact = $niveauImpact;
        $this->idAdmin = $idAdmin;
    }

    // Getters
    public function getIdJeu(): ?int {
        return $this->idJeu;
    }

    public function getTitre(): ?string {
        return $this->titre;
    }

    public function getDescription(): ?string {
        return $this->description;
    }

    public function getLienJeu(): ?string {
        return $this->lienJeu;
    }

    public function getCategorie(): ?string {
        return $this->categorie;
    }

    public function getNiveauImpact(): ?string {
        return $this->niveauImpact;
    }

    public function getIdAdmin(): ?int {
        return $this->idAdmin;
    }

    // Setters
    public function setIdJeu(?int $idJeu): void {
        $this->idJeu = $idJeu;
    }

    public function setTitre(?string $titre): void {
        $this->titre = $titre;
    }

    public function setDescription(?string $description): void {
        $this->description = $description;
    }

    public function setLienJeu(?string $lienJeu): void {
        $this->lienJeu = $lienJeu;
    }

    public function setCategorie(?string $categorie): void {
        $this->categorie = $categorie;
    }

    public function setNiveauImpact(?string $niveauImpact): void {
        $this->niveauImpact = $niveauImpact;
    }

    public function setIdAdmin(?int $idAdmin): void {
        $this->idAdmin = $idAdmin;
    }

}
?>
