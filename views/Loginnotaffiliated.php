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
<<<<<<<< HEAD:views/Loginnotaffiliated.php
                    new Form('/loginnotaffiliated','post',[
========
                    new Form('/loginteacher','post',[
>>>>>>>> 715803c (modification des views et des controller pour correspondre):views/Loginteacher.php
                    new Container('ul',[
                            new Container('li',[
                                new Input('email', 'E-mail', 'email', '', '','')
                            ]),
                            new Container('li',[
                                new Input('password', 'Password', 'password', '', '','')
                            ]),
                            new Button('submit','Se connecter','')
                            ])
                    ])
            ])
                ,new Paragraph(['Vous n\'avez pas de compte ? Inscrivez-vous ',
                            new Hypertext('/register',['ici']), '.'])
                ,new Paragraph([new Hypertext('/forgottenpassword',['Mot de passe oublié ?'])])
            ]);
