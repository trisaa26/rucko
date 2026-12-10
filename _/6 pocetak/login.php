<?php

define('USER_LEVEL_ANONYMOUS', 0);
define('USER_LEVEL_MOD', 1);
define('USER_LEVEL_ADMIN', 2);

session_start();

if (!isset($_SESSION['ulogovan']))
    $_SESSION['ulogovan'] = USER_LEVEL_ANONYMOUS;

if (($_GET['action'] ?? '') == 'logout') {
    setcookie('username', '');
    $_SESSION['ulogovan'] = USER_LEVEL_ANONYMOUS;
    header('location: ./login.php');
    exit;
}

if($_POST) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if(
        $username == 'admin'
        && $password == 'admin'
    ) 
        $user_level = USER_LEVEL_ADMIN;
    else if (
        $username == 'mod'
        && $password == 'mod'
    )
        $user_level = USER_LEVEL_MOD;
    else 
        $user_level = USER_LEVEL_ANONYMOUS;
    
    if(in_array($user_level, [USER_LEVEL_MOD, USER_LEVEL_ADMIN]))    {
        setcookie('username', $username);
        $_SESSION['ulogovan'] = $user_level;
        header('location: ./login.php');
        exit;
    }
}

print_r($_COOKIE);
print_r($_SESSION);

// if(!($COOKIE['PHPSESSID'] ?? '')) {
//     $_SESSION['nijeprvaposeta'] = 1;
// }

?>

<style>
    label, button { 
        display: block;
    }
</style>
<?php if ($_SESSION['ulogovan'] == USER_LEVEL_ANONYMOUS): ?>
<form method="post">
    <label>Username</label>
    <input type="text" name="username">
    <label>Password</label>
    <input type="password" name="password">
    <button>Submit</button>
</form>
<?php else: ?>
    Prijavljeni ste.
    <a href="./login.php?action=logout">Odjavi se.</a>
<?php endif; ?>