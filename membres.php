<?php include('lien_db.php');
if (isset($_GET['email']) && !empty($_GET['email'])) {
    $email = htmlspecialchars($_GET['email']);
    $man = $bdd-> prepare('SELECT * FROM membres WHERE email= ? ');
    $man-> execute(array($email)); 
    $select = $man-> fetch(); 
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?=$select['noms'] ?></title>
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
        <section class="board_box">
                <article class="dashboard_container" style="position: relative;">
                    <article>
                        <style>
                        #identite_membre li, #coordonnees_membre li {
                            list-style-type: none; 
                            margin: 10px 7px;
                        }
                        </style>
                        <section id="identite_membre" style="display: flex; align-items: flex-start; border-bottom: 1px solid #947695;">

                            <figure style="text-align: center; width: 20%;">
                                <?php 
                                if($select['profil'] != null) { ?>
                                        <div style="height: 200px; width: 200px;background: url(<?=$select['profil'];  ;?>) center no-repeat;background-size: cover;margin-bottom: 30px;"></div>
                                    <?php } else { ?>
                                        <img src="icônes/blue avatar.png" height="95px">
                                    <?php } ?>
                            </figure>
                            <div style="width: 80%;">
                                <h2>
                                    <?=$select['noms']; ?><br>
                                    <span style="font-weight: normal;"><?=$select['code_membre']; ?></span>
                                </h2>
                                <div style="display: flex; align-items: center; justify-content: space-around; width: 100%;" align="left" id="identity_info">
                                    <ul>
                                        <li>Nationalité: <strong><?=$select['nationalite']; ?></strong></li>
                                        <li>Date de naissance: <strong><?=$select['naissance']; ?></strong></li>
                                        <li>Genre: <strong><?=$select['genre']; ?></strong></li>
                                    </ul>
                                    <ul>
                                        <li>Etat civil: <strong><?=$select['etat_civil']; ?></strong></li>
                                        <li>Etudes faites: <strong><?=$select['etude']; ?></strong></li>
                                        <li>Profession: <strong><?=$select['fonction']; ?></strong></li>
                                        <li>Membre <strong><?=$select['type'] ?> </strong> </li>
                                    </ul>
                                </div>
                            </div>
                        </section>
                        <section id="coordonnees_membre" style="border-bottom: 1px solid #947695;">
                            <div id="coordonnees_membre1">
                                <h3>Coordonnées du membre</h3>
                                <ul style="width: 60%; text-align: justify; ">
                                    <li>Email: <strong><?=$select['email']; ?></strong></li>
                                    <li>Numéro de téléphone: <strong><?=$select['tel']; ?></strong></li>
                                    <li>Numéro whatsapp: <strong><?=$select['whatsapp']; ?></strong></li>
                                    <li>Adresse de résidence: <strong><?=$select['adresse']; ?></strong></li>
                                </ul>
                            </div>
                        </section>
                        <section>
                            <div id="adhesion_info">
                                <h3>Informations d'adhésion</h3>
                                <p>
                                    Membre depuis: <strong><?=$select['moment']; ?></strong><br>
                                </p>
                                <p style="text-align: justify; ">
                                    <h4>Motif d'adhésion:</h4>
                                    <?=$select['motif']; ?>
                                </p><br>
                                <p>
                                    <a href="connexion.php" class="button red">Se connecter</a>
                                </p>
        
                            </div>
                        </section>
                        
                    </article>
                </article>
        </section>

    </div>
    <?php include('pied.php'); ?>
</body>
</html>