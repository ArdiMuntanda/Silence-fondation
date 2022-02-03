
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