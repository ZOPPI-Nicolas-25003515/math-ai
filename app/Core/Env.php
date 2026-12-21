<?php

/*
 * Lit dans le fichier dédié .env les informations nécessaires pour le bon fonctionnement du site (bases de données,mail...)
 */

namespace App\Core;

use function PHPUnit\Framework\isEmpty;

/**
 * Charge les variables d'environnement depuis le fichier .env.
 * Inspiré de https://github.com/hadeli/MVC-Explication/
 */

final class Env
{
    /**
     * Méthode principale de la classe. Lit les valeurs du fichier .env et les range chacunes dans un tableau
     *
     * @param string $path le chemin du fichier .env
     * @return void
     */
    public static function load(string $path): void
    {
        if (!is_file($path)) {
            throw new \RuntimeException("Fichier de configuration introuvable : $path\n"
                . "Copiez .env.example vers .env puis adaptez les values.");
        }
        foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $row) {
            // ignorer commentaires, découper sur le premier "=", retirer les guillemets,
            if (str_starts_with($row, '#')) continue;
            [$key, $value] = explode('=', $row, 2);
            $value = trim($value,"\"'");
            // ne rien écraser si la variable existe déjà (getenv() ou $_ENV)...
            if (isset($_ENV[$key]) || getenv($key) !== false) continue;
            $_ENV[$key] = $value;
            putenv("$key=$value");
        }
    }


    /**
     * Récupère la variable d'environnement demandée et la renvoie
     *
     * @param string $key l'identifiant de la valeur demandée dans le tableau
     * @param string|null $default une valeur par défaut si rien n'a été trouvée
     * @return mixed|null Retourne une valeur par rapport au contenu qui était dans l'identifiant du tableau
     */
    public static function get(string $key, ?string $default = null)
    {
        $value = $_ENV[$key] ?? getenv($key);
        return $value === false ? $default : $value;
    }
}
