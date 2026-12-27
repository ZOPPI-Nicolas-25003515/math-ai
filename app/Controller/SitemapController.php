<?php
namespace App\Controller;
use App\Core\{View,Request,Response};

/**
 * Contrôleur gérant le plan du site
 */
final class SitemapController
{
    private View $view;

    /**
     * @param View $view la vue de la page
     */
    public function __construct(View $view) {
        $this->view = $view;
    }

    /**
     * La page sans aucune action, demande seulement l'affichage de la page.
     *
     * @return Response La réponse envoyée par la page pour afficher le corps html correspondant
     */
    public function sitemapForm(): Response
    {
        return $this->view->render('Sitemap');
    }
}
