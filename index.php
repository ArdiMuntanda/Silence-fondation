<?php session_start();   
include("lien_db.php");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Silence Fondation</title>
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
        <section class="cover_block">
            <div class="cover_overlay"></div>
            <div class="cover_text">
                <p>
                    <h1>Silence Fondation Value statement</h1>
                Supporting statement for the value written.La fondation repose sur les principees de la charité prônée par l'évangile de Jésus christ.Supporting statement for the value written.La fondation repose sur les principees de la charité prônée par l'évangile de Jésus christ. 
                </p>
            </div>
        </section>

        <!-- <section class="action_block">
            <h2>Nos actions Humanitaires</h2>
            <ul>
                <li>
                    <img src="icônes/icône1.png" alt="icône action 1" height="60px">
                    <h3>Action 1</h3>
                    <p>La fondation repose sur les principees de la charité prônée par l'évangile de Jésus christ. </p>
                </li>
                <li>
                    <img src="icônes/icône1.png" alt="icône action 1" height="60px">
                    <h3>Action 1</h3>
                    <p>La fondation repose sur les principees de la charité prônée par l'évangile de Jésus christ. </p>
                </li>
                <li>
                    <img src="icônes/icône1.png" alt="icône action 1" height="60px">
                    <h3>Action 1</h3>
                    <p>La fondation repose sur les principees de la charité prônée par l'évangile de Jésus christ. </p>
                </li>
                <li>
                    <img src="icônes/icône1.png" alt="icône action 1" height="60px">
                    <h3>Action 1</h3>
                    <p>La fondation repose sur les principees de la charité prônée par l'évangile de Jésus christ. </p>
                </li>
            </ul>
        </section> -->

        <section class="story_block">
            <div class="story_block_img">
                
                <div class="story_squares">
                    <div class="story_violet_block"></div>
                    <div class="story_blue_block"></div>
                    <div class="story_real_img"></div>
                </div>
            </div>
            <div class="story_block_text">
                <h2>Notre histoire</h2>
                <p>
                    <?php 
                        $req= $bdd-> query('SELECT * FROM apropos WHERE id= 1');
                        $data = $req-> fetch();
                        echo $data['histoire'];
                    ?>
                </p>
                <div style="margin-bottom: 55px;">
                    <a href="apropos.php#histoire" class="button red">Lire plus</a><br><br>
                </div>
            </div>
        </section>

        <section class="home_action_block">
            <h2>Nos Dernières actions</h2>
            <div class="event_bg_block">
            </div>
            <article class="home_action_container">
                <?php   
                $req= $bdd-> query("SELECT * FROM actions ORDER BY moment DESC LIMIT 2");
                while($action= $req-> fetch()) { 
                    $photo = explode(",", $action["photos"]);
                ?>
                <div class="home_action">
                    <header class="home_action_header">
                        <div><img src="logos/silence logo.png" alt="Logo de silence fondation" height="60px"></div>
                        <div>
                            <h3><?=$action["action"]; ?></h3>
                            <span><?=$action["moment"]; ?></span>
                        </div>
                    </header>
                    
                    <div class="home_action_cover" >
                        <img src="<?=$photo[0]; ?>" width="100%">
                    </div>
                    <article><?=$action["description"]; ?> </article>
                    <footer><a href="actions.php?#event_<?=$action['id']; ?>" class="form_link red">En savoir plus</a></footer>
                </div>

            <?php } ?>
                
            </article>
            <article class="home_small_action_container" style="display: none;">
                <?php   
                    $req= $bdd-> query("SELECT * FROM actions ORDER BY moment DESC LIMIT 1");
                    while($action= $req-> fetch()) { 
                        $photo = explode(",", $action["photos"]);
                    ?>
                <div class="home_action">
                    <header class="home_action_header">
                        <div><img src="logos/silence logo.png" alt="Logo de silence fondation" height="60px"></div>
                        <div>
                            <h3><?=$action["action"]; ?></h3>
                            <span><?=$action["moment"]; ?></span>
                        </div>
                    </header>
                    
                    <div class="home_action_cover" >
                        <img src="<?=$photo[0]; ?>" width="100%">
                    </div>
                    <article><?=$action["description"]; ?> </article>
                    <footer><a href="actions.php?#event_<?=$action['id']; ?>" class="form_link red">En savoir plus</a></footer>
                </div>

                <?php } ?>
            </article>
        </section>

        <section class="partner_block">
            <h2>Nos partenaires</h2>
            <div class="partner_block_div">
                <?php  $req_part = $bdd-> query("SELECT * FROM partenaires");
                while ($part = $req_part-> fetch()) { ?>
                    <div><img src="<?=$part["logo"]; ?>" alt="<?=$part['partenaire']; ?>" height="90px;"></div>
                <?php }
                ?>
            </div>
        </section>

        <?php include("call_to_action.php"); ?>

    </div>
    <?php include('pied.php'); ?>
</body>
</html>