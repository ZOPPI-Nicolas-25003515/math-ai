<?php

namespace App\Controller;

use App\Model\UserFile;
use App\Model\UserRepository;
use App\Core\{View,Request,Response};

final class AddclassroomController
{
    private View $view;

    public function __construct(private readonly UserRepository $repository, View $view) {
        $this->view = $view;
    }
    public function addclassroomAction(Request $request): Response
    {
        if (!empty($_FILES['csv_file']) && $_FILES['csv_file']['error'] === UPLOAD_ERR_OK) {

            $titleclass = $request->post('titre_class') ?? '';
            $highschoolid = $request->post('highschool') ?? '';
            $levelid = $request->post('level') ?? '';
            $educationid = $request->post('education') ?? '';
            $specialityid =$request->post('speciality') ?? '';

            $user = $request->session('user');
            $userId = $user['id'] ?? null;

            $teacherid = (int) $this->repository->getTeacherid($userId);;

            $fileTmpPath = $_FILES['csv_file']['tmp_name'];

            while (ob_get_level() > 0) {
                ob_end_clean();
            }

            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="utilisateurs_avec_mdp.csv"');
            header('Cache-Control: no-store, no-cache, must-revalidate');

            $output = fopen('php://output', 'w');

            if (($handle = fopen($fileTmpPath, 'r')) !== FALSE) {

                $isFirstRow = true;
                $classroom = $this->repository->createClassroom($teacherid,$titleclass);

                while (($data = fgetcsv($handle, 1000, ',')) !== FALSE) {
                    if ($isFirstRow) {
                        $row = [...$data, 'nom utilisateur', 'MotDePasse'];
                        $isFirstRow = false;
                    } else {
                        $nom    = $data[0] ?? '';
                        $prenom = $data[1] ?? '';

                        $plainPassword = bin2hex(random_bytes(12));

                        $hashedPassword = password_hash($plainPassword, PASSWORD_BCRYPT);

                        $nbstudent = $this->repository->countStudent($nom, $prenom) + 1;

                        $studentname = $nom . '_' . $prenom . '_' . (string)$nbstudent;

                        $user = $this->repository->createUser($nom,$prenom,$hashedPassword);
                        $student = $this->repository->createStudent($user->id,$studentname,$highschoolid,$levelid,$educationid,$specialityid);
                        $participant = $this->repository->createParticipantClassroom($classroom->id, $student->id);

                        $row = [...$data, $studentname, $plainPassword];
                    }

                    fputcsv($output, $row);
                }

                fclose($handle);
            }

            fclose($output);
            exit;
        }
        return $this->view->render('Addclassroom', array('errors' => ['bonjour'], 'formData' => []));
    }
    public function addclassroomForm(): Response
    {
        return $this->view->render('Addclassroom', array('errors' => [], 'formData' => []));
    }
}