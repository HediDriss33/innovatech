<?php
class Utilisateur {
    private $id;
    private $nom;
    private $prenom;
    private $email;
    private $password;
    private $pseudo; // Spécifique au Joueur pour l'inscription simple

    public function __construct($nom, $prenom, $email, $password, $pseudo) {
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->email = $email;
        $this->password = $password;
        $this->pseudo = $pseudo;
    }

    // Getters
    public function getNom() { return $this->nom; }
    public function getPrenom() { return $this->prenom; }
    public function getEmail() { return $this->email; }
    public function getPassword() { return $this->password; }
    public function getPseudo() { return $this->pseudo; }
}
?>