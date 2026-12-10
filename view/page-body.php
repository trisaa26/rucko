<main>
    <?php if ($_output['breadcrumbs'] ?? ''): ?>
    <breadcrumbs>
    <?php foreach ($_output['breadcrumbs'] AS $k => $v): ?>
    <a href="<?= $k ?>"><?= $v ?></a>
    <?php endforeach; ?>
    </breadcrumbs>
    <?php endif; ?>
    <h1 class="main-heading"><?= $_output['page_title'] ?> </h1>
    <?php if ($_output['errors'] ?? ''): ?>
    <errors>
    <h2>Greska</h2>
    <ul>
        <?php foreach($_output['errors'] AS $v): ?>
        <li><?= $v ?></li>
        <?php endforeach; ?>
        
    </ul>
    </errors>
    <?php endif; ?>
    <?php if ($_output['messages'] ?? ''): ?>
    <messages>
    <ul>
        <?php foreach($_output['messages'] AS $v): ?>
        <li><?= $v ?></li>
        <?php endforeach; ?>
        
    </ul>
    </messages>
    <?php endif; ?>
    <?php if ($_output['confirmation'] ?? ''): ?>
    <confirmation>
    <form method="post">
        Da li ste sigurni da zelite da nastavite sa akcijom
        <div class="actionbtn-holder">

        <button name="-action-confirm" value="1">Da</button>
        <button name="-action-deny" value="0">Ne</button>
        
        </div>

    </form>
    </confirmation>
    <?php endif; ?>
    <?php if (
            isset($_output['admin']['form_hide'])
            && $_output['admin']['form_hide'] === true): ?>
        Vrati se na <a href="<?= FILE_INDEX ?>">pocetnu stranu </a> 
    <?php else: ?>
    <model-<?= $_output['html_module'] ?>>
        <?php if ($_output['view_filename'] != '' && file_exists(DIR_VIEW . $_output['view_filename'])): ?>
            <?php @include(DIR_VIEW . $_output['view_filename']); ?>
        <?php endif; ?>
    </model-<?= $_output['html_module'] ?>>
    <?php endif; ?>



     
        
</main>