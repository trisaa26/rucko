<?php

 if ($_POST) {
   $name = $_POST['name'];
   $email = $_POST['email'];
   $message = $_POST['message'];

   if($name == '')
        $_output['errors'][] = 'Unesite ime';
    if($email == '')
      $_output['errors'][] = 'Unesite email adresu';
    if($message == '')
      $_output['errors'][] = 'Unesite poruku';
   
      if(empty($_output['errors'])) {
         if (mail(
              //Kome saljem?
              'admin@mojsajt.com',
              //Tema email poruke
              'Poruka sa veb sajta',
              //Telo email poruke
              "Poslao/la: {$name} <($email)>\n
              Poruka:\n
              {$message}"
          ))
          $_output['messages'][] = 'Vasa poruka je poslata.';
      }
      else {
          $_output['errors'][] = 'Doslo je do greske';
      }

 }
    $_output['page_title'] = 'Kontakt stranica';
    $_output['html_module'] = 'contact';
    $_output['view_filename'] = 'model-contact.php';
    $_output['breadcrumbs'] = [];
 
?>