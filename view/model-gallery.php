<?php if ($_output['messages']): ?>
    Vrati se na <a href="<?= FILE_INDEX ?>">pocetnu stranu</a>.
<?php else: ?>



<section class="gallery" id="gallery">
      <div
        class="bg"
        style="background-image: url(<?= DIR_PUBLIC_IMAGES ?>gallery-background-img.png)"
      > </div>

        <div class="container">
          <div class="first-row">
            <h2> Meni
    <?php if (core_auth_user_level(USER_LEVEL_ADMIN)): ?>
        <a href="<?= FILE_INDEX . "?page={$_page}&action=submit" ?>" >
            <i class="fa-solid fa-plus-circle" aria-hidden="true"></i>
        </a>
    </h2>
    <?php endif; ?>
          </div>
          <div class="row">
            <?php foreach ($food_index as $fi): ?>
            <div class="col-lg-3 col-md-4 col-sm-6">
              <div>
                <div class="column">
                  <div class="column-edit">
                    <?php if (core_auth_user_level(USER_LEVEL_ADMIN)): ?>
                <admin>
                <button-edit>
                    <!-- edit | delete  -->
                    <a href="<?= FILE_INDEX ?>?page=gallery&action=edit&id=<?= $fi['food_id'] ?>">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </a>
                </button-edit>
                <button-delete>
                    <a href="<?= FILE_INDEX ?>?page=gallery&action=delete&id=<?= $fi['food_id'] ?>">
                    <i class="fa-solid fa-trash" aria-hidden="true"></i>
                </a>
            </button-delete>
                </admin>
                <?php endif; ?>
                  </div>
                  <div class="column-div">
                    <a href="<?= FILE_INDEX . "?page=gallery&id={$fi['food_id']}" ?>">

                    <img src="<?= $fi['food_thumb_filename']?>" class="img-fluid">
                  </a>
                  </div>
                  
                  <div class="gallery-span-holder">
                <span><a href="<?= FILE_INDEX . "?page=gallery&id={$fi['food_id']}" ?>"><?= $fi['food_title'] ?></a></span>
                <span><a href="<?= FILE_INDEX . "?page=gallery&id={$fi['food_id']}" ?>"><?= $fi['food_price'] ?> KM</a></span>
                
                    
                  </div>
                </div>
              </div>
            </div>
            <?php endforeach; ?>
            </div>
            </div>
    </section>
            

<?php endif; ?>