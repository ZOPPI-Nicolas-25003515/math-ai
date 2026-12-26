<?php

namespace App\Core;

/**
 * Créé le corps html pour afficher le site
 */
final class View
{

    /**
     * @var string le répertoire contenant l'entièreté des vues
     */
    public string $directory;

    public array $share;

    /**
     * @param string $directory
     * @param array $share
     */
    public function __construct(string $directory, array $share) {
        $this->directory = $directory;
        $this->share = $share;
    }

    /**
     * @return void ouvre le buffer qui va récupérer tous les corps html tant qu'il ne sera pas fermé
     */
    public static function openBuffer(): void
    {
        ob_start();
    }

    /**
     * @return string|false Affiche tout le contenu du buffer et le nettoie
     */
    public static function getBufferContent():string|false
    {
        return ob_get_clean();
        // ob_get_clean() equivalent a ob_get_contents() + ob_end_clean()
    }

    /**
     * Renvoie une réponse contenant le corps html entier de la page de la vue correspondante
     *
     * @param string $view le nom de la vue demandée
     * @param array $data le contenu important que contient la page (exemple : nous cochons une case dans la page, ce sera enregistré dans ce tableau)
     * @param int $status le statut de la réponse qui sera par défaut à 200
     * @return Response réponse renvoyée
     */
    public function render(string $view,array $data = [], int $status = 200):Response
    {
        return new Response($status, $this->catch($view . '.php', $data + $this->share));
    }

    /**
     * "Capture" tout le html de la vue demandée grâce au buffer, pour pouvoir l'afficher entièrement après
     *
     * @param string $file le chemin du fichier contenant la vue
     * @param array $data chaque variable du tableau est extraite et initialisée en tant que vraie variable
     * @return string
     */
    private function catch(string $file, array $data): string {
        extract($data, EXTR_SKIP);
        self::openBuffer();
        require $this->directory . '/' . $file;

        return self::getBufferContent();
    }
}
