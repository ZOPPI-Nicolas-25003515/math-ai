<?php
use App\View\{Alert,Button,Form,Input,Layout,Label,Link,Hypertext,Paragraph,Title,Container};

/**
 * @var array $errors
 */

echo new Layout ('Login',isset($loggedUser),
    [
        new Title (1,['Connexion']),
        new Container ('span',[
            new Container('ul',[

                new Paragraph([new Hypertext('/loginteacher',['Professeur'])]),

                new Paragraph([new Hypertext('/loginstudent',['Eleve'])]),

                new Paragraph([new Hypertext('/loginnotaffiliated',['Non affilier'])]),

                new Paragraph([new Hypertext('/loginadministrator',['Administrateur'])]),
            ])
        ])
    ]);

