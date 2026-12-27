<?php
namespace App\Tags;
use App\Model\User;

/**
 * Construit chaque page du site avec le header, le body (qui contient le html de la page ou nous sommes actuellement sur le site) et le footer
 *
 */
final class Layout extends Component
{

    /**
     * @param string $title le titre de la page actuelle
     * @param bool $isLogged si l'utilisateur est connecté pour savoir quoi afficher
     * @param array $content le contenu de la page actuelle
     */
    public function __construct(
            private readonly string $title, private readonly bool $isLogged, private readonly array $content) {
    }

    /**
     * @return string Affiche le layout
     */
    public function render(): string
    {
        $title = $this->e($this->title);
        $nav = $this->renderAll(!$this->isLogged ?
                [new Container('div',[
                    new Container('ul',[
                        new Container('li',[
                            new Hypertext('/', ['MathAI'])])], ''),
                    new Container('ul',[
                        new Container('li',[
                            new Hypertext('/aiassistant', ['Assistant IA'])]),
                        new Container('li',[
                            new Hypertext('/login', ['Connexion'])]),
                        new Container('li',[
                            new Hypertext('/register', ['Inscription'])])
                    ],'')],'')]
                :
                [new Container('div',[
                    new Container('ul',[
                        new Container('li',[
                            new Hypertext('/', ['MathAI'])])]),
                    new Container('ul',[
                        new Container('li',[
                            new Hypertext('/aiassistant', ['Assistant IA'])]),
                        new Container('li',[
                            new Hypertext('/settings', ['Paramètres'])])
                ])],'')]);

        $footer = $this->renderAll([new Container('footer',
                [new Container('ul',[
                        new Container('li',[new Hypertext('/',['Accueil'])]),
                        new Container('li',[new Hypertext('/sitemap',['Plan du site'])]),
                        new Container('li',[new Hypertext('/contact',['Nous contacter'])]),
                        new Container('li',[new Hypertext('/mentions',['Mentions légales'])])])],
                'footer')]);
        $links = $this->renderAll([new Link ('icon', '/res/image/logoMathAi.ico','type="image/x-icon"'),new Link ('stylesheet', '/res/css/style.css')]);
        $par = $this->renderAll($this->content);
        return
                <<<HTML
                <!DOCTYPE html>
                <html lang="fr">
                <head>
                    <meta charset="UTF-8">
                    {$links}
                    <link rel="stylesheet" href="/res/katex/katex.min.css">
                    <script defer src="/res/katex/katex.min.js"></script>
                    <script defer src="/res/katex/contrib/auto-render.min.js"></script>
                    <script defer src="/res/js/math.js"></script>
                    <title>{$this->e($title)}</title>

                </head>
                <body>
                <header>
                <nav>
                    {$nav}
                </nav>
                </header>
                <main >
                     {$par}
                </main>
                {$footer}
                </body>
                </html>
                HTML;
    }
}


