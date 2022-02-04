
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
    <title>Qui sommes-nous || Silence Fondation</title>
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
    <?php include("entete.php"); ?>
    <div class="contenu" align="center">
        <section class="apropos_cover">

        </section>

        <section class="apropos_story" id="histoire">
            <h2>Notre histoire</h2>
            <article>
               <?=$text["histoire"]; ?> 
            </article>
        </section>

        <section class="apropos_vision" id="vision">
            <h2>Notre vision</h2>
            <article>
            <?=$text["vision"]; ?> 
            </article>
        </section>

        <section class="apropos_fonctionnement" id="fonctionnement">
            <h2>Notre fonctionnement</h2>
            <article>
            <?=$text["fonctionnement"]; ?>
            </article>
        </section>

        <section class="apropos_president" id="president">
            <article>
                <div class="president_img">
                </div>
                <div class="president_text">
                    <h2>Mot du président</h2>
                    <div>
                        <h2>La prise en charge des enfants des rues une priorité pour tous, serait-elle un moyen évident de diminuer le taux des meurtres ?</h2>
                        
                        <p><h3>Enfant de la rue</h3>
                            Cette appellation peut être exprimée par des mots ou termes différents, on peut comprendre l’expression enfant de la rue par ‘’ enfants sans abris ‘’ou ‘’ jeune sans abri ’’ ou encore ‘’ Enfant en rupture familiale’’. Ces différentes expressions sont aussi utilisées pour désigner ou représenter les enfants qui dépendent de la rue pour subvenir à leurs besoins primaires que ça soit pour vivre seul ou avec d’autres jeunes sans abri (sans domicile fixe) et qui ont un lien robuste avec les lieux publics (à titre illustratif les rues, les marches, les grandes artères ou encore la voie ferrée). Cette qualification plus large comprend les enfants qui travaillent dans la rue pour leur survie, et cela se ramène au concept anglais qu’on nomme le ‘’Streetisme’’ ...</p>
                    </div><br >
                    <a href="mot_du_president.php" class="form_link red">Lire la suite</a>
                </div>
                     
            </article>
        </section>

        <?php  include("call_to_action.php");  ?>
    </div>
    <?php include('pied.php'); ?>
</body>
</html>