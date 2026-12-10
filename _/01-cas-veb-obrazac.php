     <?php

    //  Prijer podataka iz frontenda
        if ($_POST) {
            print_r($_POST);
        }
      ?>
     
        <style>
            nav a {
                text-decoration:none;
            }
        </style>

        <?php include 'header.php';?>


     <!-- Veb obrazac za unos licnih podataka -->
     <form method="post">
        <div>
            <label for="Name">Ime</label> <br>
            <input type="text" name="name"> <br>
        </div>
        <div>

            <label for="Surname">Prezime</label> <br>
            <input type="text" name="surname"><br>
        </div>
        <div>

            <label for="Pol">Pol</label><br>
            <input type="radio" name="sex" value="0" >
            <label for="">M</label>
            <input type="radio" name="sex" value="1">
            <label for="">Z</label> <br>
        </div>
        <div>

            <label for="Datum">Datum rodjenja</label> <br>
            <input type="date" name=birthday> <br>
        </div>
        <input type="submit" value="Posalji">

    </form>

    
