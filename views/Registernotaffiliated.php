<?php

use App\View\{Alert,Button,Form,Input,Label,Layout,Link,Hypertext,Paragraph,Title,Container};

$A_view = $A_view ?? [];
$error = $A_view['errors'];



/**
 * @var array $errors
 */

echo new Layout ('Register not_affiliated',isset($loggedUser),[
        new Title (1,['Inscription']),
        new Paragraph([new Alert ($errors)]),
        new Container ('span',[
                new Form('/registernotaffiliated','post',[
                        new Container('ul',[
                                new Container ('li',[
                                        new Input('name', 'Nom', 'name', '', '','')
                                        ]
                                ),
                                new Container ('li',[
                                        new Input('surname', 'Prenom', 'surname', '', '','')
                                        ]
                                ),
                                new Container ('li',[
                                        new Input('email', 'E-mail', 'email', '', '','')
                                        ]
                                ),
                                new Container ('li',[
                                        new Input('password', 'Mot de passe', 'password', '', '','')
                                        ]
                                ),
                                new Container ('li',[
                                        new Input('confirmation', 'Confirmation du mot de passe', 'password', '', '','')
                                        ]
                                ),
                                new Button('submit','S\'inscrire','')
                        ]),


                ]),
                new Paragraph(['Vous avez déjà un compte ? Connectez-vous ', new Hypertext('/login',['ici']),'.'])
        ]),
]);

/*

<h1>Inscription</h1>

<?php
if(!empty($error)){?>
    <p style="color: red;"><?=htmlspecialchars($error[0])?></p><?php
}
?>

<span>
   <form action="/registernotaffiliated" method="post">
     <ul>
         <li>
            <p>
                <label for="name">Nom</label>
                <input type="text" name="name" value="" required>
            </p>
        </li>
        <li>
            <p>
                <label for="surname">Prenom</label>
                <input type="text" name="surname" value="" required>
            </p>
        </li>
           <li>
              <li>
                <label id = "email" for = "email">E-mail</label>
                 <input class="textInput" type="email" name="email" required>
             </li>
         </li>
         <li>
             <li>
                 <label id = "password" for = "password" >Mot de passe</label>
                <input class="textInput" type="password" name="password" value="" required>
            </li>
         </li>
         <li>
            <li>
                <label id = "confirmation" for = "confirmation">Confirmation du mot de passe</label>
                <input class="textInput" type="password" name="confirmation" value="" required>
            </li>
         </li>
        <button type="submit">S'inscrire</button>
       </ul>
   </form>
   <p>vous avez déjà un compte ? Connectez vous <a href="/login">ici</a></p>
</span>
*/
?>