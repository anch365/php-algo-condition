<?php 
// EXERCICE 1
$age = 12;

// EXERCICE 2
$isEasy = true;

// EXERCICE 3
$agee = 12;
$gender = "homme";

// EXERCICE 4
$magnitude = 1;

// EXERCICE 5
// Traduire le code donné avec des if et des else.

$genre = 'Femme';

// EXERCICE 6 
$old = 23;

// EXERCICE 7 & 8
$isOk = true;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Algo Partie 2</title>
</head>
<body>
    <h2>Exercice 1</h2>
    <p>
   <?php 
   if ($age >= 18) {?>
    <p> <?=  "Vous êtes majeur"?> </p> 
   <?php } else {?>
    <p> <?= "Vous êtes mineur"?></p>
   <?php } ?>
   
   </p>

   <h2>Exercice 2</h2>
    <?php if ($isEasy) { ?>
       <p> <?=  "C'est facile !!" ?></p>
    <?php } else { ?>
        <p> <?=  "C'est difficile !!!" ?></p>
    <?php } ?>


    <h2>Exercice 3</h2>
    <?php if ($gender) { ?>
      <p> <?= "Vous êtes un $gender et " ?></p>
    <?php } if ($agee >= 18) { ?>
       <p> <?=  "vous êtes majeur" ?></p>
    <?php } else { ?>
        <p> <?= "vous êtes mineur" ?></p>
    <?php } ?>
    

    <h2>Exercice 4</h2>

    <?php 
    switch ($magnitude) {
        case '1':?>
            <p><?= "Micro-séisme impossible à ressentir." ?></p>
         <?php break;
        case '2': ?>
            <p><?= "Micro-séisme impossible à ressentir mais enregistrable par les sismomètres." ?></p>
         <?php break;
        case '3':?>
            <p><?= "Ne cause pas de dégats mais commence à pouvoir être légèrement ressenti." ?></p>
         <?php break;
        case '4':?>
            <p><?= "Séisme capable de faire bouger des objets mais ne causant généralement pas de dégats." ?></p>
         <?php break;
        case '5':?> 
            <p><?= "Séisme capable d'engendrer des dégats importants sur de vieux bâtiments ou bien des bâtiments présentants des défauts de construction. Peu de dégats sur des bâtiments modernes." ?></p>
         <?php break;
        case '6':?> 
            <p><?= "Fort séisme capable d'engendrer des destructions majeures sur une large distance (180 km) autour de l'épicentre." ?></p>
         <?php break;
        case '7':?>
            <p><?= "Séisme capable de destructions majeures à modérées sur une très large zone en fonction de la distance." ?></p>
         <?php break;
        case '8':?>
            <p><?= "Séisme capable de destructions majeures sur une très large zone de plusieurs centaines de kilomètres." ?></p>
         <?php break;
        case '9':?>
            <p><?= "Séisme capable de tout détruire sur une très vaste zone." ?></p>
          <?php break;
        
        default:?>
            <p><?= "Invalide! Choisis un nombre entre 1 à 9" ?></p>
           <?php break;?>
    <?php } ?>

    <h2>Exercice 5</h2>

    <?php 
    if ($genre != "Homme" ) {?>
        <p><?= 'C\'est une développeuse !!!' ?></p>
    <?php  } else {?>
        <p><?= 'C\'est un développeur !!!' ?></p>
    <?php }?>

    <h2>Exercice 6</h2>
    <?php 
    if ($old >= 18) {?>
       <p><?= 'Tu es majeur' ?></p>
    <?php } else {?>
      <p><?= 'Tu n\'es pas majeur' ?></p>
    <?php }?>

    <h2>Exercice 7</h2>
    <?php 
    if ($isOk == false) {?>
        <p><?= 'C\'est pas bon !!!' ?></p>
    <?php } else { ?>
       <p><?= 'C\'est OK !!' ?></p>
    <?php } ?>

    <h2>Exercice 8</h2>
    <?php 
    if ($isOk) {?>
        <p><?= 'C\'est Ok !!' ?></p>
    <?php } else { ?>
        <p><?= 'C\'est pas bon !!!' ?></p>
    <?php } ?>
    
    
   
</body>
</html>