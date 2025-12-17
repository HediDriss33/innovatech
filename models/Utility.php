<?php
// models/Utility.php

class Utility {
    
    // Liste des mots interdits pour le forum
    private static $motsInterdits = [
        'idiot',
        'stupide',
        'fuck',
        'merde',
        'con',
        'salope',
        'connard'
    ];

    /**
     * Censure les mots inappropriés dans un texte
     */
    public static function censurerMots($texte) {
        if (empty($texte)) return $texte;

        // On crée un pattern avec \b pour ne cibler que les mots entiers (pas "con" dans "concept")
        // L'option /i permet d'ignorer la casse (Majuscules/Minuscules)
        $pattern = '/\b(' . implode('|', array_map('preg_quote', self::$motsInterdits)) . ')\b/i';
        
        return preg_replace($pattern, '****', $texte);
    }

    /**
     * Optionnel : Tu peux ajouter ici d'autres outils plus tard 
     * comme formaterDate($date) etc.
     */
}