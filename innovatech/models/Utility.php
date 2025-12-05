<?php
class Utility {
    
    private static $motsInterdits = [
        'idiot',
        'stupide',
        'fuck',
        'merde',
        'con',
        'connard',
    ];

    public static function censurerMots($texte) {
        $pattern = '/\b(' . implode('|', self::$motsInterdits) . ')\b/i';
        return preg_replace($pattern, '****', $texte);
    }
}