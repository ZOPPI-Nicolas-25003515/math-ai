<?php
use App\View\{Alert,Button,Form,Input,Layout,Link,Hypertext,Paragraph,Title,Container};
use App\Core\{View,Request,Response};

$options = [];
/**
 * @param array $loggedUser
 * @var array $users
 */
if ($users['role'] === 'teacher') {
    $options[] =new Hypertext('/addclass',['ajouter cours']);
    $options[] =new Hypertext('/addexercise',['ajouter exercise']);
    $options[] =new Hypertext('/addclassroom',['ajouter class']);
}

echo (new Layout('MathAi',isset($loggedUser),[
isset($loggedUser) ? new Title(
        3,['Bonjour, ' . $loggedUser['email']]) : '',
    new Container('div',[ new Title(
        1,['Accueil'])],''),
    new Paragraph(['Une application web interactive destinée aux lycéens, permettant d’explorer l’utilisation des intelligences artificielles génératives, et notamment des LLM, pour apprendre les mathématiques.'],'class=homeDescription'),
    ...$options,
    new Container('div',[
            new Hypertext('/analyseia',[
                    new Container('div',[
                            new Title(2,['Analyse la réponse d\'une LLM']),
                        new Paragraph(['Description'])
                    ], 'class=infoCard')
            ],'class=cardTitle')
    ],'class=infoCard-grid')
]))->render();