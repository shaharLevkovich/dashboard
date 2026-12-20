<?php

use Core\Authenticator;
use Http\Forms\LoginForm;
use Core\Session;


$email = $_POST['email'];
$password = $_POST['password'];

$form = new LoginForm();

//try to validate the log in credentials
if($form->validate($email, $password)){
    //if we successful then we authenticate the user

    //if we successful redirect
    if((new Authenticator)->attempt($email, $password)){
        redirect('/'); 
    }
    //otherwise update our error list
    $form->error('email', 'No matching account for that email address and password');
}

Session::flash('errors', $form->errors());
Session::flash('old',[
    'email' => $_POST['email']
]);

return redirect('/login');

//return to the login page for another attempt
// return view('session/create.view.php',[
//     'errors' => $form->errors()
// ]);




