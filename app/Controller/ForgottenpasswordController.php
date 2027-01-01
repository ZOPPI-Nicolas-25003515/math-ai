<?php
namespace App\Controller;
use App\Core\{Request, Response, View};
use App\Model\UserRepository;
use App\Service\MailService;
use PDO;

/**
 * Contrôleur gérant la page pour demander la réinitialisation de son mot de passe
 */
final class ForgottenpasswordController
{
    private View $view;

    private UserRepository $repository;
    /**
     * @param PDO $pdo Représente la connection entre la base de données et le site, pour faire fonctionner les requêtes dans la base
     * @param View $view La vue de la page
     */
    public function __construct(private PDO $pdo,View $view) {
        $this->view = $view;
        $this->repository = new UserRepository($pdo);
    }

    /**
     * La page en cas d'action à l'intérieur, elle récupère l'adresse mail de l'utilisateur et envoie un mail de réinitialisation à cette dernière adresse
     *
     * @param Request $request Permet d'utiliser les superglobales stockées à l'intérieur
     * @return Response la réponse de la page affichant le corps html et d'éventuelles variables nécessaires pour faire fonctionner la page
     * @throws \DateMalformedStringException pour gérer la date d'expiration du jeton de réinitialisation
     * @throws \Random\RandomException
     */
    public function forgottenpasswordAction(Request $request): Response
    {
        $message = '';
            $email = $request->post('email');
            if (!$this->repository->emailExists($email)) {
                $message = 'Si votre adresse e-mail existe, un email de réinitialisation a été envoyé.';
            } else {
                $reset_token = bin2hex(random_bytes(32));
                $timezoneFrance = new \DateTimeZone('Europe/Paris');
                $expiry = (new \DateTimeImmutable('+15 minutes', $timezoneFrance))->format('Y-m-d H:i:s');
                $this->repository->setResetToken($email, $reset_token, $expiry);
                $resetLink = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https://' : 'http://')
                    . ($_SERVER['HTTP_HOST'] ?? 'localhost')
                    . '/resetpassword?reset&token=' . urlencode($reset_token);
                $userMail = new MailService($email);
                $content = $userMail->createResetPasswordMessage($email, $resetLink);
                if ($userMail->sendMail($content)) {
                    $message = 'Si votre adresse e-mail existe, un email de réinitialisation a été envoyé.';
                } else $message = 'Une erreur est survenue lors de l\'envoi de l\'email.';
            }
        return $this->view->render('Forgottenpassword', ['message' => $message, 'formData' => $request->post]);
    }

    /**
     * La page sans aucune action, demande seulement l'affichage de la page.
     *
     * @return Response La réponse envoyée par la page pour afficher le corps html correspondant
     */
    public function forgottenpasswordForm(): Response
    {
        return $this->view->render('Forgottenpassword', ['message' => '', 'formData' => []]);
    }
}
