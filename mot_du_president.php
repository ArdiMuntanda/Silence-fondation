
<?php session_start();
include("lien_db.php");
$req = $bdd-> query("SELECT * FROM apropos");
$text = $req-> fetch(); 

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mot du Président || Silence Fondation</title>
    <link rel="stylesheet" href="style.css">
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="manifest" href="/site.webmanifest">
    <link rel="mask-icon" href="/safari-pinned-tab.svg" color="#5bbad5">
    <meta name="msapplication-TileColor" content="#da532c">
    <meta name="theme-color" content="#ffffff">
</head>
<body>
    <style>
        .president_full_text  {
            width: 75%;
            text-align: justify;
        }
        .president_full_text h3 {
            color: #679ACB;
        }
    </style>
    <?php include("entete.php"); ?>
    <div class="contenu" align="center">
        <article class="president_full_text">
                <?=$text["president"]; ?>
        </article>
       

        <?php  include("call_to_action.php");  ?>
    </div>
    <?php include('pied.php'); ?>
</body>
</html>