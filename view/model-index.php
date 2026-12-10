<section class="hero-section" id="home">
      <div
        class="bg"
        style="
          background-image: url(<?= DIR_PUBLIC_IMAGES ?>hero-section-background-img.png);
        "
      ></div>
        <div class="container">
          <div class="row">
            <div class="col-xl-5">
              <div class="wrapper">
                <span class="hero-span">Ukusno</span>
                <h1>
                  Jedini I Pravi <br />
                  Sarajevski Ćevap!
                  <iconify-icon
                    icon="noto:fire"
                    class="hero-icon"
                  ></iconify-icon>
                </h1>

                <p>
                  Prepustite se senzornom putovanju u vucko Oduševljenju, <br />
                  gdje je svako jelo remek djelo, a svaki posjet kulinarska
                  <br />
                  avantura
                </p>

                <div class="hero-button-holder">
                    <a href="<?= FILE_INDEX ?>?page=orders" class="hero-link hero-link-orange">Naručite</a>
                    <a href="<?= FILE_INDEX ?>?page=gallery" class="hero-link">Meni</a>
                </div>
                <img
                  src="<?= DIR_PUBLIC_IMAGES ?>hero-section-3-img.png"
                  alt=""
                  class="img-fluid hero-section-image"
                />
                <div class="hero-images-holder">
                  <img
                    src="<?= DIR_PUBLIC_IMAGES ?>hero-section-1-img.png"
                    alt=""
                    class="img-fluid"
                  />
                  <img
                    src="<?= DIR_PUBLIC_IMAGES ?>hero-section-2-img.png"
                    alt=""
                    class="img-fluid"
                  />
                </div>
              </div>
            </div>
            <div class="col-xl-7">
              <img
                src="<?= DIR_PUBLIC_IMAGES ?>hero-section-3-img.png"
                alt=""
                class="img-fluid"
              />
            </div>
          </div>
        </div>
      
    </section>

    <section class="special">
  <div class="container">
    <div class="row">
      <h2>Specijaliteti</h2>
      <div class="row">
        <?php if (!empty($_output['special_foods'])): ?>
          <?php foreach ($_output['special_foods'] as $food): ?>
            <div class="col-lg-4 col-sm-12">
              <div class="column">
                <div class="column-div">
                  <img
                    src="<?= $food['food_thumb_filename'] ?>"
                    alt="<?= htmlspecialchars($food['food_title']) ?>"
                    class="img-fluid"
                  />
                </div>
                <div class="gallery-span-holder">
                  <span><?= htmlspecialchars($food['food_title']) ?></span>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <p class="text-center">Trenutno nema specijaliteta za prikaz.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>


    <section class="modals">
      <div
        class="modal fade"
        id="uslugeModal-1"
        tabindex="-1"
        aria-labelledby="uslugeModal-1Label"
        aria-hidden="true"
      >
        <div class="modal-dialog modal-dialog-scrollable">
          <div class="modal-content">
           
            <div class="modal-body">
              
              <div class="modal-custom-title">
                <h3>Gradska Ćevabdžinica Vučko</h3>
                <a
                  type="button"
                  class="btn-close"
                  data-bs-dismiss="modal"
                  aria-label="Close"
                ></a>
              </div>
              <p>Ćevap</p>
              <p>Ćevap</p>

              <p>Ćevap</p>
            </div>
            
          </div>
        </div>
      </div>
    </section>