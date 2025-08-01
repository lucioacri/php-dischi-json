<?php 
$cd_string = file_get_contents("dischi.json");

$cd_list = json_decode($cd_string, true);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
  </head>
    <title>Document</title>
</head>
<body>
    <h1>Lista dischi</h1>
    <div class="container">
        <div class="row g-3">

                <?php
                    foreach($cd_list as $cd) {
                        echo '<div class="col-4">';
                        echo '<div class="card">';
                        echo '<ul>';
                            foreach($cd as $cd_element) {
                                echo "<li>$cd_element</li>";
                            }
                        echo '</ul>';
                        echo '</div>';
                        echo '</div>';
                    }
                ?>

        </div>
        <h2>Aggiungi un CD</h2>
        <form action="./server.php" method="POST">
        <div class="row g-3">
            <div class="col-4">
                <input type="text" name="titolo" placeholder="titolo">
            </div>
            <div class="col-4">
               <input type="text" name="artista" placeholder="artista">
            </div>
            <div class="col-4">
                <input type="text" name="cover" placeholder="cover">
            </div>
            <div class="col-4">

                <input type="text" name="pubblicazione" placeholder="pubblicazione">
            </div>
            <div class="col-4">

                <input type="text" name="genere" placeholder="genere">
            </div>
        </div>




            <button class="btn btn-primary" type="submit">Aggiungi</button>
        </form>
    </div>








<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>
</html>