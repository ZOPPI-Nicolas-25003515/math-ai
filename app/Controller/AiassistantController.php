<?php

namespace App\Controller;
use App\Core\{View,Request,Response};
use App\Service\OpenRouterService;

class AiassistantController
{
    private const MODELS = [
        'openai/gpt-4o-mini'                => 'GPT-4o',
        'meta-llama/llama-3.1-8b-instruct'  => 'Llama 3.1 8B',
        
    ];

    private const DEFAULT_MODEL = 'openai/gpt-4o-mini';

    private View $view;
    public function __construct(View $view) {
        $this->view = $view;
    }
    public function aiassistantForm(): Response
    {
        return $this->view->render('Aiassistant', array( 'answer' => '',
                'errors' => [],
                'question' => '',
                'formData' => [],
                'models' => self::MODELS,
                'model' => self::DEFAULT_MODEL)
        );
    }

    public function aiassistantAction(Request $request): Response
    {
        $question = trim($request->post('question') ?? '');
        $model = $request->post('model');
        $model = is_string($model) ? trim($model) : self::DEFAULT_MODEL;
        $answer = '';
        $errors = [];

        if ($question === '' || mb_strlen($question) > 2000) {
            $errors[] = 'Saisis une question de 1 à 2000 caractères.';
        } 

        if (!array_key_exists($model, self::MODELS)) {
        $errors[] = 'Modèle invalide.';
        $model = self::DEFAULT_MODEL;
    }

        if ($errors === []) {
            try {
                $service = new OpenRouterService();
                $answer = $service->ask($question, $model);
            } catch (\Throwable $e) {
                error_log($e->getMessage());
                $errors[] = 'Erreur : ' . $e->getMessage();
            }
        }
        return $this->view->render('Aiassistant', [
            'answer'   => $answer,
            'errors'   => $errors,
            'question' => $question,
            'formData' => $request->post,
            'models'   => self::MODELS,
            'model'    => $model,
        ]);
    }
}
