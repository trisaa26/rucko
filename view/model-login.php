<?php if (!$_SESSION['loggedin']): ?>

<form method="post">
    <label>Username</label>
    <input type="text" name="username" value="<?= $_POST['username'] ?? '' ?>">
    <label>Password</label>
    <input type="password" name="password">
    <div class="button-holder">
        <button>Submit</button>
    </div>
</form>
<?php endif; ?>
