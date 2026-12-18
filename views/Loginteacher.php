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
                    new Form('/loginteacher','post',[
                    new Container('ul',[
                            new Container('li',[
                                new Input('email', 'Adresse mail', 'email', '', '','')
                            ],''),
                            new Container('li',[
                                new Input('password', 'Mot de passe', 'password', '', '',''),
                                new Container('div',[
                                        new Hypertext('/forgottenpassword',['Mot de passe oublié ?'],'class=forgotpassword')],'class=rightPlaced')
                            ],'')
                            ],''),
                        new Container('li',[
                            new Button('submit','Se connecter','postButton')
                        ])

                    ])
                ,new Paragraph(['Vous n\'avez pas de compte ? Inscrivez-vous ',
                    new Hypertext('/register',['ici']), '.'],'')
            ],'')

            ]);
