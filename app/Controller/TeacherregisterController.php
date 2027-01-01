<?php
namespace App\Controller;
use App\Core\{Request, Response, View};
use App\Model\ClassroomRepository;
use App\Model\SchoolRepository;
use App\Model\TeacherRepository;
use App\Validate\TeacherValidate;
use PDO;

/**
 * Contrôleur gérant l'inscription de professeurs
 */
final class TeacherregisterController {
    private View $view;

    /**
     * @var TeacherRepository pour créer des professeurs et récupérer leur données depuis la base
     */
    private TeacherRepository $repository;

    /**
     * @var SchoolRepository pour créer des écoles et récupérer leur données depuis la base
     */
    private SchoolRepository $schoolRepository;

    /**
     * @var ClassroomRepository pour créer des classes et récupérer leur données depuis la base
     */
    private ClassroomRepository $classroomRepository;

    /**
     * @param PDO $pdo Représente la connection entre la base de données et le site, pour faire fonctionner les requêtes dans la base
     * @param View $view La vue de la page
     */
    public function __construct(private PDO $pdo,View $view) {
        $this->view = $view;
        $this->repository = new TeacherRepository($pdo);
        $this->schoolRepository = new SchoolRepository($pdo);
        $this->classroomRepository = new ClassroomRepository($pdo);
    }

    /**
     * La page en cas d'action à l'intérieur, vérifie la conformité (taille du mot de passe, validié de l'adresse mail...) des valeurs entrée et si l'adresse mail n'est pas déjà prise, créé et connecte l'utilisateur.
     *
     * @param Request $request Permet d'utiliser les superglobales stockées à l'intérieur
     * @return Response la réponse de la page affichant le corps html et d'éventuelles variables nécessaires pour faire fonctionner la page
     */
    public function teacherregisterAction(Request $request): Response
    {
        $schools = $this->schoolRepository->getAllSchools();
        $schoolList = [];
        $schoolList['0'] = '-- Choisissez une école --';
        foreach ($schools as $school) {
            $schoolList[$school['id']] = $school['name'];
        }

        if (!empty($request->post)) {
            $schoolId = $request->post('schoolList') ?? null;
            $newSchool = $request->post('school') ?? '';
            $name = $request->post('name') ?? '';
            $surname = $request->post('surname') ?? '';
            $username = $request->post('username') ?? '';
            $email =filter_var(trim($request->post('email') ?? ''),FILTER_VALIDATE_EMAIL);
            $password = $request->post('password') ?? '';
            $confirmation = $request->post('confirmation') ?? '';

            $userValidate = new TeacherValidate($schoolId,$newSchool,$name, $surname,$username,$email,$password,$confirmation);
            $errors = $userValidate->checkAllEntries();

            if (empty($errors)) {
                if ($this->repository->emailExists($email)) {
                    $errors[] = 'Un compte existe déjà avec cet email.';
                }
                else if ($this->repository->usernameExists($username)) {
                    $errors[] = 'Un compte existe déjà avec ce nom d\'utilisateur.';
                }
                else{
                    $schoolId = (int)$schoolId;
                    $school = !empty($newSchool) ? $this->schoolRepository->createSchool($newSchool) : $this->schoolRepository->findById($schoolId);
                    $user = $this->repository->createTeacher($name,$surname,$username,$email, $password);

                    $classroom = $this->classroomRepository->createClassroom("Classe 1 de $name $surname",$user,$school);

                    $user->addClassroom($classroom);
                    $school->addClassroom($classroom);
                    $user->addSchool($school);


                    $request->setSession('id', $user->id);
                    $request->setSession('email', $user->email);
                    $request->setSession('name', $user->name);
                    $request->setSession('user', ['id' => $user->id, 'email' => $user->email, 'username' => $user->username, 'status' => 'Professeur']);
                    return Response::redirect('/');
                }
            }
        }
        return $this->view->render('Teacherregister', array( 'errors' => $errors,'schools' => $schoolList, 'formData' => $request->post));
    }

    /**
     * La page sans aucune action, demande seulement l'affichage de la page.
     *
     * @return Response La réponse envoyée par la page pour afficher le corps html correspondant
     */
    public function teacherregisterForm(): Response {
        $schools = $this->schoolRepository->getAllSchools();
        $schoolList = [];
        $schoolList['0'] = '-- Choisissez une école --';
        foreach ($schools as $school) {
            $schoolList[$school['id']] = $school['name'];
        }
        return $this->view->render('Teacherregister', array( 'errors' => [],'schools' => $schoolList, 'formData' => []));
    }
}
