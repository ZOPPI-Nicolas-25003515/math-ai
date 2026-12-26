<?php
namespace App\Controller;

use App\Core\{View,Request,Response};
use App\Model\UserRepository;

/**
 * Contrôleur gérant la réinitialisation du mot de passe avec l'option dédiée dans les paramètres
 */
final class Profileresetpassword {

    /**
     * @param UserRepository $repository L'objet permettant des requêtes dans la base de données
     */
    public function __construct(private readonly UserRepository $repository) {}

    /**
     * Créé le jeton de réinitialisation et renvoie directement vers la page de réinitialisation du mot de passe
     *
     * @param Request $request Permet d'utiliser les superglobales stockées à l'intérieur
     * @return Response la réponse de la page affichant le corps html et d'éventuelles variables nécessaires pour faire fonctionner la page
     * @throws \DateMalformedStringException la date d'expiration du jeo=ton de réinitialisation
     * @throws \Random\RandomException
     */
    public function profileresetpasswordAction(Request $request) : Response {
        if ($request->session('user')['email'] !== null) {
            $email = $request->session('user')['email'];
            $reset_token = bin2hex(random_bytes(32));
            $timezoneFrance = new \DateTimeZone('Europe/Paris');
            $expiry = (new \DateTimeImmutable('+15 minutes', $timezoneFrance))->format('Y-m-d H:i:s');
            $this->repository->setResetToken($email, $reset_token, $expiry);
            $resetLink = '/resetpassword?reset&token=' . urlencode($reset_token);
            return Response::redirect($resetLink);
        }
        return Response::redirect('/');
    }
}