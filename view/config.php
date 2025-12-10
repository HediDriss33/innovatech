<?php
class config
{
    private static ?PDO $pdo = null;

    public static function getConnexion(): PDO
    {
        if (self::$pdo === null) {

            $host = "localhost";
            $dbname = "innovatech";
            $username = "root";
            $password = "";

            try {
                self::$pdo = new PDO(
                    "mysql:host=$host;dbname=$dbname;charset=utf8",
                    $username,
                    $password,
                    [
                        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                    ]
                );

            } catch (Exception $e) {
                die("DB ERROR: " . $e->getMessage());
            }
        }
        return self::$pdo;
    }
}
?>
