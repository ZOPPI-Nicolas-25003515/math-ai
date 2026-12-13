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

            $teacherid = (int) $request->get('user')['id'];;

            $fileTmpPath = $_FILES['csv_file']['tmp_name'];

            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="utilisateurs_avec_mdp.csv"');

            $output = fopen('php://output', 'w');

            if (($handle = fopen($fileTmpPath, 'r')) !== FALSE) {

                $isFirstRow = true;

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

                        $classroom = $this->repository->createClassroom($teacherid,$titleclass);
                        $user = $this->repository->createUser($nom,$prenom,'',$hashedPassword);
                        $student = $this->repository->createStudent($user->id,$studentname,$highschoolid,$levelid,$educationid,$specialityid);
                        $participant = $this->repository->createParticipantClassroom($student->id,$classroom->id);

                        $row = [...$data, $studentname, $plainPassword];
                    }

                    fputcsv($output, $row);
                }

                fclose($handle);
            }

            fclose($output);
            return Response::redirect('/');
        }
        return $this->view->render('Addclassroom', array('errors' => [], 'formData' => []));
    }
    public function addclassroomForm(): Response
    {
        return $this->view->render('Addclassroom', array('errors' => [], 'formData' => []));
    }
}