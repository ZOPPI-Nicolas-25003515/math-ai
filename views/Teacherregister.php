<?php
use App\Tags\{Alert,Button,Form,Input,Label,Layout,Link,Hypertext,Paragraph,Title,Container,Select};

/**
 * @var array $errors
 * @var array $schools
 */

echo new Layout ('Teacher register',isset($loggedUser),[
        new Title (1,['Inscription']),
    new Paragraph([new Alert ($errors)]),
    new Container ('span',[
            new Form('/teacherregister','post',[
                    new Container('ul',[
                            new Container ('li',[
                                new Label('name','name',['Prénom']),
                                new Input('text','name','name','required')
                            ]
                            ),
                            new Container ('li',[
                                    new Label('surname','surname',['Nom']),
                                    new Input('text','surname','surname','required')
                            ]
                            ),
                            new Container ('li',[
                                    new Label('username','username',['Nom d\'utilisateur']),
                                    new Input('text','username','username','required minlength=4 maxlength=12')
                                ]
                            ),
                            new Container ('li',[
                                    new Label('email','email',['E-mail']),
                                            new Input('email','email','email','required')
                                    ]
                            ),
                            new Container ('li',[
                                            new Label('password','password',['Mot de passe']),
                                            new Input('password','password','password','required')
                                    ]
                            ),
                            new Container ('li',[
                                            new Label('confirmation','confirmation',['Confirmation du mot de passe']),
                                            new Input('password','confirmation','confirmation','required')
                                    ]
                            ),
                            new Container ('li',[
                                new Container ('ul', [
                                    new Container ('li', [
                                        new Label('schoolList','schoolList',['Sélectionnez un de vos établissements ']),
                                        new Select('schoolList',$schools,'0'),
                                        new Label('schoolList','schoolList',['( Note : vous pourrez en ajouter d\'autre plus tard.)'])
                                    ]),
                                    new Container ('li',[
                                            new Paragraph(['Si aucune de vos écoles n\'est répertoriée :'])
                                        ]
                                    ),
                                    new Container ('li',[
                                            new Label('school','school',['Ajoutez une école']),
                                            new Input('text','school','school',''),
                                            new Label('school','school',['L\'école doit avoir la syntaxe suivante :']),
                                            new Label('school','school',['Lycée Nom, Ville'])
                                        ]
                                    ),
                                ])
                            ]),
                            new Container('li',[new Button('submit','class=postButton',['S\'inscrire'])])
                    ]),


            ]),
            new Paragraph(['Vous avez déjà un compte ? Connectez-vous ', new Hypertext('/login',['ici']),'.'])
    ]),
]);
