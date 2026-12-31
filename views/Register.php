<?php
use App\Tags\{Alert,Button,Form,Input,Label,Layout,Link,Hypertext,Paragraph,Title,Container};

echo new Layout ('Register',isset($loggedUser),[
    new Title (1,['Inscription']),
    new Container ('ul',[
        new Container('li',[
            new Title(2,['Vous êtes...'])
        ]),
        new Container('li',[
            new Hypertext('/teacherregister',['Un professeur'],'class=fakeButton')
        ]),
        new Container('li',[
            new Title(3,['OU']),
        ]),
        new Container('li',[
            new Hypertext('/studentregister',['Un étudiant'],'class=fakeButton')
        ])
    ])
]);