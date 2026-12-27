<?php

namespace App\Controller;
use App\Core\{View,Request,Response};
use App\Service\OpenRouterService;

class AiassistantController

/**
 * Contrôleur pour gérer les interactions avec l'assistant IA.
 */
{
    private View $view;

    /**
     * @param View $view la vue de la page
     */
    public function __construct(View $view) {
        $this->view = $view;
    }

    /**
     * @return Response
     */
    public function aiassistantForm(): Response
    {
        return $this->view->render('Aiassistant', array( 'answer' => '',
                'errors' => [],
                'question' => '',
                'formData' => [],
                'models' => OpenRouterService::MODELS,
                'model' => OpenRouterService::DEFAULT_MODEL)
        );
    }

    /**
     * @param Request $request
     * @return Response
     */
    public function aiassistantAction(Request $request): Response
    {
        $answer = '';
        $errors = [];
        $question = trim($request->post('question') ?? '');
        $model = $request->post('model');
        $model = is_string($model) ? trim($model) : OpenRouterService::DEFAULT_MODEL;

        if ($question === '' || mb_strlen($question) > 2000) {
            $errors[] = 'Saisis une question de 1 à 2000 caractères.';
        }

        if (!array_key_exists($model, OpenRouterService::MODELS)) {
            $errors[] = 'Modèle invalide.';
            $model = OpenRouterService::DEFAULT_MODEL;
        }

        if ($errors === []) {
            try {
                $service = new OpenRouterService();
                $answer = $service->ask($question, $model);
            } catch (\Throwable $e) {
                error_log($e->getMessage());
                $errors[] = 'Impossible de contacter MathIA pour le moment.';
            }
        }

        return $this->view->render('Aiassistant', [
            'answer'   => $answer,
            'errors'   => $errors,
            'question' => $question,
            'formData' => $request->post,
            'models'   => OpenRouterService::MODELS,
            'model'    => $model,
        ]);
    }
}
