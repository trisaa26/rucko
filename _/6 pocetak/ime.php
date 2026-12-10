<style>
.errors {
    font-weight: bold;
    color: red;
}
.messages {
    font-weight: bold;
    color: blue;
}
</style>

<?php 

$errors = [];
$messages = [];

if ($_POST) {

    $ime = $_POST['ime'] ?? '';
    $prezime = $_POST['prezime'] ?? '';
    
    if ($ime == '' || $prezime == '')
        $errors[] = 'Unesi ime i prezime';
    else 
        $messages[] = 'Podaci su korektno uneti';
}


?>
<h1>Unesite vase ime i prezime</h1>
<?php if ($messages): ?>
    <ul class="messages">
    <?php foreach($messages AS $m): ?>
        <li><?= $m ?></li>
    <?php endforeach; ?>
    </ul>
<?php else: ?>
    <?php if ($errors): ?>
    <ul class="errors">
    <?php foreach($errors AS $e): ?>
        <li><?= $e ?></li>
    <?php endforeach; ?>
    </ul>
    <?php endif; ?>

    <form method="post">
        
        <label>Ime:</label>
        <input type="text" name="ime" value="<?= $_POST['ime'] ?? '' ?>">
        <label>Prezime</label>
        <input type="text" name="prezime" value="<?= $_POST['prezime'] ?? '' ?>">
        <button>Unos</button>
    </form>
<?php endif; ?>