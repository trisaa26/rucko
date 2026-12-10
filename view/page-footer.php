<?php
$cityId = 3204186; // Bijeljina
$apiKey = "d73be42d9945588235391ace966061e7";

// Konekcija na bazu
$mysqli = $_db;

// Proveri poslednji unos iz baze
$result = $mysqli->query("SELECT * FROM ras_weather WHERE ras_city_id = $cityId ORDER BY ras_last_update DESC LIMIT 1");
$row = $result->fetch_assoc();

$needUpdate = true;
if ($row) {
    $lastUpdate = strtotime($row['ras_last_update']);
    if (time() - $lastUpdate < 3600) { // manja od 1 sat
        $needUpdate = false;
        $temperature = $row['ras_temperature'];
        $temp_max = $row['temp_max'];
        $temp_min = $row['temp_min'];
        $weatherDesc = $row['ras_weather_desc'];
        $humidity = $row['ras_humidity'];
        $windSpeed = $row['ras_wind_speed'];
        $icon = $row['icon'];
    }
}

if ($needUpdate) {
    $url = "https://api.openweathermap.org/data/2.5/weather?id=$cityId&units=metric&mode=xml&APPID=$apiKey";
    $response = file_get_contents($url);
    $xml = simplexml_load_string($response);

    if ($xml && isset($xml->temperature)) {
        $temperature = (float)$xml->temperature['value'];
        $temp_max = (float)$xml->temperature['max'];
        $temp_min = (float)$xml->temperature['min'];
        $weatherDesc = (string)$xml->weather['value'];
        $humidity = (int)$xml->humidity['value'];
        $windSpeed = (float)$xml->wind->speed['value'];
        $icon = (string)$xml->weather['icon'];

        $stmt = $mysqli->prepare("INSERT INTO ras_weather 
            (ras_city_id, ras_temperature, temp_max, temp_min, ras_weather_desc, ras_humidity, ras_wind_speed, icon, ras_last_update)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
            ON DUPLICATE KEY UPDATE 
                ras_temperature=VALUES(ras_temperature),
                temp_max=VALUES(temp_max),
                temp_min=VALUES(temp_min),
                ras_weather_desc=VALUES(ras_weather_desc),
                ras_humidity=VALUES(ras_humidity),
                ras_wind_speed=VALUES(ras_wind_speed),
                icon=VALUES(icon),
                ras_last_update=NOW()");
        
        $stmt->bind_param("idddsids", $cityId, $temperature, $temp_max, $temp_min, $weatherDesc, $humidity, $windSpeed, $icon);
        $stmt->execute();
        $stmt->close();
    } else {
        $weatherDesc = "Greška pri dohvatu XML podataka";
    }
}

$currentTime = time();
?>



<footer>
      <section class="footer">
        <!-- <div
          class="bg"
          style="background-image: url(assets/img/gallery-background-img.png)"
        > -->
        <div class="container">
          <div class="row">
            <div class="col-xl-4 col-lg-4">
              <img src="<?= DIR_PUBLIC_IMAGES ?>header-logo22.png" alt="Logo" class="img-fluid"/>
              <p>
                Naš restoran je simfonija ukusa, nudeći izuzetnu lepezu ukusnih
                jela koja će sigurno oduševiti vaše nepce. Bez obzira da li
                tražite romantičnu večeru, porodičnu proslavu ili opuštenu
                večeru, naš topao i privlačan ambijent pruža savršeno okruženje
                za svaku priliku.
              </p>
              <ul>
                <li>
                  <a href="https://www.facebook.com/cevabdzinica.vucko/">
                    <img src="<?= DIR_PUBLIC_IMAGES ?>footer-facebook-img.png" alt="" />
                  </a>
                </li>
                <li>
                  <a href="#">
                    <img src="<?= DIR_PUBLIC_IMAGES ?>footer-twitter-img.png" alt="" />
                  </a>
                </li>
                <li>
                  <a href="#">
                    <img src="<?= DIR_PUBLIC_IMAGES ?>footer-linkedin-img.png" alt="" />
                  </a>
                </li>
                <li>
                  <a
                    href="https://www.instagram.com/gradska_cevabdzinica_vucko84/"
                  >
                    <img src="<?= DIR_PUBLIC_IMAGES ?>footer-instagram-img.png" alt="" />
                  </a>
                </li>
              </ul>
            </div>
            <div class="col-lg-3">
              <h3>Kontakt</h3>
              <div class="footer-divs-holder">
                <div class="footer-kontakt-div">
                  <iconify-icon
                    icon="mingcute:location-line"
                    style="color: #424242"
                    width="35"
                  ></iconify-icon>
                  <p>Nikole Tesle 21, Bijeljina</p>
                </div>
                <div class="footer-kontakt-div">
                  <iconify-icon
                    icon="ph:phone-bold"
                    style="color: #424242"
                    width="35"
                  ></iconify-icon>
                  <p>+387 66 433 300</p>
                </div>
                <div class="footer-kontakt-div">
                  <iconify-icon
                    icon="material-symbols:mail-outline"
                    style="color: #424242"
                    width="35"
                  ></iconify-icon>
                  <p>info@rucko.com</p>
                </div>
              </div>
            </div>
            <div class="col-lg-3">
              <h3>Naši Linkovi</h3>
              <ul>
                <li>
                  <a href="<?= FILE_INDEX ?>">Početna</a>
                </li>
                <li>
                  <a href="<?= FILE_INDEX ?>?page=orders">Narudzbine</a>
                </li>
                <li>
                  <a href="<?= FILE_INDEX ?>?page=contact">Kontaktirajte Nas</a>
                </li>
                <li>
                  <a href="<?= FILE_INDEX ?>?page=gallery">Galerija</a>
                </li>
                
                
                <!-- <li>
                  <a href="#contact-us"></a>
                </li> -->
              </ul>
            </div>
            <div class="col-lg-2">
                <div class="report-container">
                    <h3>Bijeljina Vrijeme</h3>
                    <div class="time">
                        <div><?php echo date("l g:i a", $currentTime); ?></div>
                        <div><?php echo date("jS F, Y",$currentTime); ?></div>
                        <div><?php echo ucwords($weatherDesc); ?></div>
                    </div>
                    <div class="weather-forecast">
                        <img src="https://openweathermap.org/img/w/<?php echo $icon; ?>.png" class="weather-icon" /> 
                        <?php echo $temp_max; ?>°C
                        <span class="min-temperature"><?php echo $temp_min; ?>°C</span>
                    </div>
                    <div class="time">
                        <div>Vlažnost vazduha: <?php echo $humidity; ?> %</div>
                        <div>Vjetar: <?php echo $windSpeed; ?> km/h</div>
                    </div>
                </div>
            </div>
          </div>
          <div class="footer-border"></div>
          <p class="copyright">Stefan Trišić 210133 Sinergija</p>
          <!-- </div> -->
        </div>
      </section>
    </footer>

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
      crossorigin="anonymous"
    ></script>

    <script src="<?= DIR_PUBLIC_JS ?>script.js"></script>

    </body>

</html>