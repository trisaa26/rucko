<?php
    print_r($_POST);
    print_r($_FILES);
    if ($_FILES) {
        $file_filename_local = $_FILES['file']['tmp_name'];
        $file_size = $_FILES['file']['size'];
        $file_error = $_FILES['file']['error'];
        $file_exists = file_exists($file_filename_local) ? 'Postoji' : 'Ne postoji';
        $error = [];

        switch ($file_error) {
            case UPLOAD_ERR_OK:
                break;
            case UPLOAD_ERR_FORM_SIZE:
            case UPLOAD_ERR_INT_SIZE:
                $error[] = 'Izabrani dokument je previse veliki';
                break;
            case UPLOAD_ERR_NO_FILE:
            case UPLOAD_ERR_NO_TMP_DIR:
            case UPLOAD_ERR_PARTIAL:
                $error[] = 'Doslo je do greske';
                break;
               
             }

        if ($error) {
            echo '<h2>Doslo je do greske</h2>';
            foreach($error AS $e)
                echo "{e}<br>";
        }
        
        
        print "Lokalno ime: {$file_filename_local} <br>
               Velicina (B): {$file_size} <br>
               Greska (B): {$file_error} <br>
               Fajl postoji u lokalu: {$file_exists}";

        move_uploaded_file($file_filename_local, './1.png');
    }
?>

<form method="post" enctype="multipart/form-data">
    <label>Ime i prezime</label>
    <input type="text" name="name">
    <label>Fajl</label>
    <input type="file" name="file">
    <button>Submit</button>

</form>