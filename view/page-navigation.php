<header>
      <section class="header" id="navbar">
        <div class="container">
          <div class="row">
            <div class="col-2">
              <div class="header-wrapper-1">
                <img src="<?= DIR_PUBLIC_IMAGES ?>header-logo22.png" alt="Logo" />
              </div>
            </div>
            <div class="col-10 right-column">
              <div class="header-wrapper-2">
                <nav class="navbar navbar-expand-lg">
                  <button
                    class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navmenu"
                    aria-expanded="false"
                  >
                    <i class="fa-solid fa-bars open-menu"></i>
                    <i class="fa-solid fa-x close-menu"></i>
                  </button>

                  <div class="collapse navbar-collapse" id="navmenu">
                    <ul class="navbar-nav ms-auto">
                      <li class="nav-item">
                        <a
                          href="<?= FILE_INDEX ?>"
                          class="nav-link nav-black nav-actives"
                          >Početna</a
                        >
                      </li>
                      <li class="nav-item">
                        <a href="<?= FILE_INDEX ?>?page=orders" class="nav-link orange-link"
                          >Narudzbine</a
                        >
                      </li>
                      <li class="nav-item">
                        <a
                          href="<?= FILE_INDEX ?>?page=contact"
                          class="nav-link nav-actives"
                          >Kontaktirajte Nas</a
                        >
                      </li>
                      <li class="nav-item">
                        <a
                          href="<?= FILE_INDEX ?>?page=gallery"
                          class="nav-link nav-black nav-actives"
                          >Galerija</a
                        >
                      </li>
                      <?php if (core_auth_user_level(USER_LEVEL_ADMIN)): ?>
                      <li class="nav-item">
                          <a href="<?= FILE_INDEX ?>?page=analytics" class="nav-link nav-black nav-actives">
                              Analitika
                          </a>
                      </li>
                      <?php endif; ?>

                      <li class="nav-item">
                        <header-above>
                            <?php if (!$_SESSION['loggedin']): ?>
                            <a href="<?= FILE_INDEX ?>?page=login" class="nav-link nav-black nav-actives">Prijavi se</a>
                            <?php else: ?>
                            <a href="<?= FILE_INDEX ?>?page=login&action=logout" class="nav-link nav-black nav-actives">Odjavi se [<?= $_COOKIE['username']  ?>]</a>
                            <?php endif; ?>
                        </header-above>
                      </li>
                    </ul>
                  </div>
                </nav>
              </div>
            </div>
          </div>
        </div>
      </section>
    </header>






