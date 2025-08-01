<?php 
$cd_string_json = file_get_contents("dischi.json");
$cd_list = json_decode($cd_string_json);

$new_cd = [
    "titolo" => $_POST["titolo"],
    "artista" => $_POST["artista"],
    "cover" => $_POST["cover"],
    "pubblicazione" => $_POST["pubblicazione"],
    "genere" => $_POST["genere"]
];

$cd_list[] = $new_cd;


$new_cd_string = json_encode($cd_list);
file_put_contents('dischi.json', $new_cd_string);

header("Location: index.php");


?>