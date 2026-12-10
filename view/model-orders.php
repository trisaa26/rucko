<articles>
  
<?php foreach($orders_index AS $ni): ?>

    <article class="order-card" data-id="<?= $ni['orders_id'] ?>">
        <div class="buttons-holder">
                <?php if (core_auth_user_level(USER_LEVEL_ADMIN)): ?>
                    <?php if (core_auth_user_level(USER_LEVEL_ADMIN)): ?>
                        <div class="toggle-holder">
                        <label class="switch">
                            <input 
                             type="checkbox" 
                            class="order-toggle"
                             data-id="<?= $ni['orders_id'] ?>"
                            >
                            <span class="slider"></span>
                        </label>
                        </div>
                        <?php endif; ?>
            <?php endif; ?>
      </div>
    
            
            <div class="porudzbina-div">
              <div class="porudzbina-holder">

                <?php if (core_auth_user_level(USER_LEVEL_ADMIN)): ?>
                <admin>
                
                </admin>
                <?php endif; ?>
                <h2>Porudžbina #<?= $ni['orders_id'] ?></h2>

                <?php 
                    $stavke = json_decode($ni['orders_order'], true);
                    if (is_array($stavke)) {
                        echo "<ul>";
                        foreach ($stavke as $stavka) {
                            echo "<li>{$stavka['hrana']} – {$stavka['kolicina']}</li>";
                        }
                        echo "</ul>";
                    } else {
                        echo "<p><i>Greška pri parsiranju porudžbine</i></p>";
                    }
                ?>
            </div>

    <div class="adresa-holder">
      <short>Adresa: <?= $ni['orders_address'] ?></short><br>
      <pub-date><?= $ni['orders_date_time'] ?></pub-date>
      <short><?= $ni['orders_total'] ?> KM</short>
    </div>
    
            </div>
        </article>
        <?php endforeach; ?>
        
        
    </articles>
    

    <style>
      
    </style>


<!-- <script> -->
    

<!-- </script> -->
