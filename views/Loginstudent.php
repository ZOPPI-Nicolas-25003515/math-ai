<?php
use App\View\{Alert,Button,Form,Input,Layout,Label,Link,Hypertext,Paragraph,Title,Container};

/**
 * @var array $errors
 */

echo new Layout ('Login',isset($loggedUser),
    [
        new Title (1,['Connexion']),
        new Paragraph(
            [new Alert ($errors)]),
        new Container ('span',[
            new Form('/loginstudent','post',[
                new Container('ul',[
                    new Container('li',[
                        new Input('name', 'Nom d\'utilisateur', 'name', '', '','')
                    ]),
                    new Container('li',[
                        new Input('password', 'mot de passe', 'password', '', '','')
                    ]),
                    new Button('submit','Se connecter','')
                ])
            ])
        ])
        ,new Paragraph(['Vous n\'avez pas de compte ? Inscrivez-vous ',
        new Hypertext('/register',['ici']), '.'])
        ,new Paragraph([new Hypertext('/forgottenpassword',['Mot de passe oublié ?'])])
    ]);

