<?php

function core_action_confirm() {
    return
        (isset ($_POST['-action-confirm'])
        && $_POST['-action-confirm'] == 1) ? true : false;
}

// Funkcije vezane za korisnicki nalog i autorizaciju

function core_auth_is_loggedin() {
    return $_SESSION['loggedin'];
}

function core_auth_user_level($user_level) {
    return 
        $_SESSION['loggedin'] == $user_level ? true : false;

}


function core_redirect($url) {
    if ($url == '')
        return;
    header("location: {$url}");
    exit;
}

?>