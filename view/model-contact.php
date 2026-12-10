<?php if ($_output['messages']): ?>
    Vrati se na <a href="<?= FILE_INDEX ?>">pocetnu stranu</a>.
<?php else: ?>



<section class="contact-us" id="contact-us">
     
      <div class="container">
        <div class="row">
          <div class="col-lg-6 col-12">
            <iframe
              src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d708.3128857796597!2d19.215909193588303!3d44.755284457646624!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x475be8e3bf4edc7d%3A0x2d4e6f44ac8b9f2c!2z0JPRgNCw0LTRgdC60LAg0ZvQtdCy0LDQsdGf0LjQvdC40YbQsCDQktGD0YfQutC-!5e0!3m2!1ssr!2sba!4v1699373781707!5m2!1ssr!2sba"
              width="650"
              height="870"
              style="border: 0"
              allowfullscreen=""
              loading="lazy"
              referrerpolicy="no-referrer-when-downgrade"
            ></iframe>
          </div>
          <div class="col-lg-6 contact-right-column col-12">
            <div
              class="bg-contact"
              style="background-image: url(<?= DIR_PUBLIC_IMAGES ?>contact-us-img.png)"
            >
              <div class="contact-us-now-holder">
                <img src="<?= DIR_PUBLIC_IMAGES ?>header-logo22.png" alt="" />
                <h2>Kontaktirajte Nas Sada</h2>
                <form method="post">
                  <input
                    type="text" name="name" value="<?= $name ?? '' ?>"
                    id="name"
                    placeholder="Unesite Vaše Ime"
                  />
                  <input
                    type="text" name="email" value="<?= $email ?? '' ?>"
                    id="mail"
                    placeholder="Unesite Vaš Mail"
                  />

                  <textarea
                    name="message" value="<?= $message ?? '' ?>"
                    id="contact-textarea"
                    cols="50"
                    rows="9"
                    placeholder="Dodatne Informacije"
                  ></textarea>
                  <button class="button">Pošalji</button>
                </form>
              </div>
            </div>
          </div>
          
        </div>
      </div>
      <div class="container">
        <div class="contact-us-p-divs">
          <div class="contact-us-p-div">
            <iconify-icon
              icon="mingcute:location-fill"
              width="30"
            ></iconify-icon>
            <p>Nikole Tesle 21, Bijeljina</p>
          </div>
          <div class="contact-us-p-div">
            <iconify-icon icon="ph:phone-fill" width="30"></iconify-icon>
            <p>+387 66 433 300</p>
          </div>
          <div class="contact-us-p-div">
            <iconify-icon icon="tabler:clock" width="30"></iconify-icon>
            <p>Pon - Sub 08:00 - 23:00</p>
          </div>
          <div class="contact-us-p-div">
            <iconify-icon icon="tabler:clock" width="30"></iconify-icon>
            <p>Nedjelja 09:00 - 23:00</p>
          </div>
        </div>
      </div>
    </section>


<?php endif; ?>