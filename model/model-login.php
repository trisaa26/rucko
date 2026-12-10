<?php

/* Odjava korisnika. Redirekcija na pocetnu stranu */
if ($_action == 'logout') {
    setcookie('username', '');
    $_SESSION['loggedin'] = USER_LEVEL_ANONYMOUS;
    core_redirect(FILE_INDEX);
    // header(
    //     sprintf(
    //         'location: %s',
    //         FILE_INDEX
    //         )
    //     );
}

/* Prijava greske ukoliko prijavljen korisnik pokusa da pristupi login obrascu */
if ($_SESSION['loggedin']) {
    $_output['errors'][] = 'Vec ste ulogovani';
}
/* Prijem podataka iz login obrasca, provera i podesavanje sesije ukoliko su podaci tacni */
else if ($_POST) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if($username == '') 
        $_output['errors'][] = 'Unesite korisnicko ime';
    if($password == '') 
        $_output['errors'][] = 'Unesite lozinku';

    if(!$_output['errors']) {
        /* Kontrola razlicitih korisnickih nivoa. Dodati po potrebi nove nivoe. */
    if(
        $username == 'admin'
        && $password == 'admin'
    ) 
        $user_level = USER_LEVEL_ADMIN;
    else if(
        $username == 'superadmin'
        && $password == 'superadmin'
    ) 
        $user_level = USER_LEVEL_SUPERADMIN;
    else if (
        $username == 'mod'
        && $password == 'mod'
    )
        $user_level = USER_LEVEL_MOD;
    else if (
        $username == 'user'
        && $password == 'user'
    )
        $user_level = USER_LEVEL_USER;
    else 
        $user_level = USER_LEVEL_ANONYMOUS;
        $_output['errors'][] = 'Uneti podaci nisu tacni';
    
    if(in_array($user_level, [USER_LEVEL_USER,USER_LEVEL_MOD, USER_LEVEL_ADMIN, USER_LEVEL_SUPERADMIN]))    {
        setcookie('username', $username);
        $_SESSION['loggedin'] = $user_level;
        core_redirect(FILE_INDEX);
        
        // header(
        //     sprintf(
        //         'location: %s',
        //         FILE_INDEX
        //         )
        // );
        // exit;
        }
    }
}
$_output['page_title'] = 'Prijava';
$_output['html_module'] = 'login';
$_output['view_filename'] = 'model-login.php';
$_output['breadcrumbs'] = [];

?>