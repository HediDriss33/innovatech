<?php


class Utility {
    
    
    private static $motsInterdits = [
        'idiot',
        'stupide',
        'fuck',
        'merde',
        'con',
        
    ];

  
    
    
    public static function censurerMots($texte) {
        $remplacement = [];
        
        
        foreach (self::$motsInterdits as $mot) {
            $remplacement[] = str_repeat('*', mb_strlen($mot));
        }
        
        
        $pattern = '/\b(' . implode('|', self::$motsInterdits) . ')\b/i';
        
        return preg_replace($pattern, '****', $texte);
    }
}