<?php
namespace App\Core;
use PDO;
use PDOException;
/**
 * Permet la connexion à la base de données avec les identifiants récupérés depuis le fichier .env
 */
final class Database {
    /**
     * @var PDO|null Représente la connexion à la base de données, initialisée nulle
     */
    private static ?PDO $pdo = null;

    /**
     * Etablis la connexion avec la base de données
     *
     * @return PDO représentant la connexion avec la base de données
     */
    public static function connect(): PDO{
        try {
            // Construction du DSN (Data Source Name)
            $dsn = Env::get('DB_DRIVER') . ':dbname=' . Env::get('DB_NAME') . ';host=' . Env::get('DB_HOST') . ';charset=utf8mb4';

            // Options PDO pour plus de sécurité
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            // Création de la connexion PDO
            self::$pdo = new PDO($dsn,Env::get('DB_USERNAME'),Env::get('DB_PASSWORD'),$options);
            /*
             * /self::$pdo->exec('CREATE TABLE IF NOT EXISTS User (
        id INT NOT NULL AUTO_INCREMENT,
        email VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(250) NOT NULL,
        PRIMARY KEY(id),reset_token VARCHAR(255), reset_token_expiry DATETIME
    )');
             */
            return self::$pdo;

        }catch (PDOException $e){
            die ("Error :". $e->getMessage());
        }

    }
}