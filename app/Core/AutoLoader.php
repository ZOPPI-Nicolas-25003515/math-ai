<?php
namespace App\Core;
/**
 * Cette classe prévient l'utilisation des require pour inclure des classes, rendant le code plus propre.
 */

final class AutoLoader {
    /**
     * Inclut automatiquement la classe mise en paramètre dans le code
     *
     * @param string $class Le nom de classe que nous voulons inclure dans le code
     * @return void
     */
    public static function findClass(string $class): void {
        $class[0] = strtolower($class[0]);
        $file = __DIR__ . '/math-ai/' . str_replace('\\', '/', $class) . '.php';
        if (is_file($file)) {
            require $file;
        }
    }
}
spl_autoload_register(['App\Core\AutoLoader', 'findClass']);




