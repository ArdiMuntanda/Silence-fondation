<?php session_start(); 
include("lien_db.php");
include('fonctions.php');   
if (isset($_SESSION["silence_fondation"])) {
    if (isset($_GET["id_membre"])) {
        $id_membre = htmlspecialchars($_GET["id_membre"]);
        if ($id_membre != $_SESSION["silence_fondation"]["id"]) {
            header("location: connexion.php");
        } else {
            if ($_SESSION["silence_fondation"]["type_membre"] == "Administrateur") {
                header('location: board_admin.php?id_membre='. $_SESSION['silence_fondation']['id'].'&option=membres');
            }
            $req_user = $bdd-> prepare("SELECT * FROM membres WHERE id_membre = ? ");
            $req_user-> execute(array($_SESSION["silence_fondation"]["id"]));
            $user = $req_user-> fetch(); 
            $id= $user["id_membre"];
        }
    } else {
        header("location: connexion.php");
    }
}   else {
    header("location: connexion.php");
}
?>
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Tableau de bord</title>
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
                    <nav class="dashboard_menu">
                        <header>
                            <?php if ($user['profil'] == null) { ?>
                                <figure><img src="icônes/blue avatar.png" alt="Photo de profil du membre" height="100px"></figure>
                            <?php } else { ?>
                                <div style=" background: url(<?=$user['profil']; ?>) center no-repeat;" class="board_profile_img"></div>
                            <?php } ?>
                            
                            <h3>
                                <?=$user["noms"]; ?> <br>
                                <span><?=$user['type']; ?></span>
                            </h3>
                            
                        </header>
                        <ul class="primary_board_menu">
                            <li>
                                <a href="board.php?id_membre=<?=$id; ?>&option=info">
                                    <img src="icônes/blue info.png" alt="icônes informations" height="50px"><br>
                                    Mes informations
                                </a>
                            </li>
                            <li>
                                <a href="board.php?id_membre=<?=$id; ?>&option=notifications">
                                    <img src="icônes/blue notification.png" alt="icônes Notifications" height="50px"><br>
                                    Notifications
                                </a>
                            </li>
                            <li>
                                <a href="board.php?id_membre=<?=$id; ?>&option=bills">
                                    <img src="icônes/blue factures.png" alt="icônes factures" height="50px"><br>
                                    Mes factures
                                </a>
                            </li>
                            <li>
                                <a href="deconnexion.php">
                                    <img src="icônes/log out.png" alt="icônes déconnexion" height="50px"> <br>
                                    Déconnexion
                                </a>
                            </li>
                        </ul>
                        <div class="secondary_menu_button" style="display: none;">
                            <div id="bubbles">
                                <div></div>
                                <div></div>
                                <div></div>
                            </div>
                        </div>
                        
                        <ul class="secondary_menu close_menu" style="display: none;">
                            <li>
                                <a href="board.php?id_membre=<?=$id; ?>&option=info">
                                    Mes informations
                                </a>
                            </li>
                            <li>
                                <a href="board.php?id_membre=<?=$id; ?>&option=notifications">
                                    Notifications
                                </a>
                            </li>
                            <li>
                                <a href="board.php?id_membre=<?=$id; ?>&option=bills">
                                    Mes factures
                                </a>
                            </li>
                            <li>
                                <a href="deconnexion.php">
                                    Déconnexion
                                </a>
                            </li>
                        </ul>
                    </nav>
                    
                    
                    <article class="dashboard_container">
                        <?php 
                            if (isset($_GET['option'])) {
                                if ($_GET["option"] == "info") { ?>
                                    <section class="info">
                                        <h2>Mes informations</h2>
                                        <div>
                                            <?php $man = $bdd-> prepare('SELECT * FROM membres WHERE id_membre= ? ');
                                            $man-> execute(array($id)); 
                                            $select = $man-> fetch(); 
                                            ?>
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
                                                        
                                                        <p>

                                                            <a class="button red" id="change_avatar_btn" style="" onclick="this.style.display='none'; document.querySelector('#change_avatar').style.display = 'block';">Changer</a>
                                                            <form action="" id="change_avatar" method="post"  enctype="multipart/form-data" style="display: none;">
                                                                <h3>Choisissez votre nouveau profil</h3>
                                                                <input type="file" name="avatar" ><br><br>
                                                                <input type="submit" value="Changer" name="avatar_submit" class="submit_button2"><br>
                                                                <span class="message">
                                                                <?php 
                                                                    if (isset($_POST['avatar_submit'])) {

                                                                        $profil = oneImageCheck("avatar");
                                                                        if ($profil["error"] == null) {
                                                                            $avatar = "photos/".$profil["image"];
                                                                            move_uploaded_file($_FILES["avatar"]["tmp_name"], $avatar);
                                                                            $profil_req = $bdd-> prepare("UPDATE membres SET profil = ? WHERE id_membre = ?");
                                                                            $profil_req-> execute(array($avatar, $_GET["membre"]));
                                                                            ?> <script>widow.location.replace("board.php?id_membre=<?=$id; ?>&option=info");</script>
                                                                        <?php } else {
                                                                            echo $profil["error"];
                                                                            ?> <script>document.querySelector('#change_avatar_btn').style.display='none'; document.querySelector('#change_avatar').style.display = 'block';</script>
                                                                        <?php
                                                                        }
                                                                        
                                                                    }
                                                                ?>
                                                                </span>
                                                            </form>
                                                        </p>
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
                                                                <li>Fonction: <strong><?=$select['fonction']; ?></strong></li>
                                                            </ul>
                                                        </div>
                                                        <div id="identity_info_change" style="display: none;" align="center">
                                                            <h3>Modifier les informations des membres</h3>
                                                            <form action="" style="display: flex;justify-content: space-around;" method="post">
                                                                <div>
                                                                    <input type="text" name="noms" value="<?=$select['noms']; ?>" class="text_input"><br><br>
                                                                    <input type="text" name="nationalite" value="<?=$select['nationalite']; ?>" class="text_input"><br><br>
                                                                    <input type="date" name="naissance" value="<?=$select['naissance']; ?>"  class="text_input"><br><br>
                                                                    <select name="genre" class="text_input">
                                                                        <option value="M" <?php if ($select['genre'] == "M") { ?>
                                                                            selected
                                                                        <?php } ?> >M</option>
                                                                        <option value="F" <?php if ($select['genre'] == "F") { ?>
                                                                            selected
                                                                        <?php } ?>>F</option>
                                                                    </select><br><br>
                                                                </div>
                                                                <div>
                                                                    <select name="etat_civil" class="text_input">
                                                                        <option value="Célibataire" <?php if ($select['genre'] == "Célibataire") { ?>
                                                                            selected
                                                                        <?php } ?>>Célibataire</option>
                                                                        <option value="Marié" <?php if ($select['genre'] == "Marié") { ?>
                                                                            selected
                                                                        <?php } ?> >Marié</option>
                                                                        
                                                                    </select><br><br>
                                                                    <input type="text" value="<?=$select['fonction']; ?>" class="text_input" placeholder="Votre fonction"  name="fonction" ><br><br>
                                                                    <input type="text" value="<?=$select['etude']; ?>" class="text_input" placeholder="Les études faites" name="etude"><br>
                                                                    <input type="submit" value="Enregistrer" class="submit_button1" name="identity_change">
                                                                </div>
                                                            </form>
                                                        </div>
                                                        <p>
                                                            <a  class="button blue" onclick="document.querySelector('#identity_info').style.display='none';document.querySelector('#identity_info_change').style.display='block';this.style.display='none'; ">Modifier</a>
                                                            
                                                        </p>
                                                        <span>
                                                                <?php
                                                                    if (isset($_POST['identity_change'])) {
                                                                        $noms= htmlspecialchars($_POST['noms']);
                                                                        $nationalite= htmlspecialchars($_POST['nationalite']);
                                                                        $naissance= htmlspecialchars($_POST['naissance']);
                                                                        $genre= htmlspecialchars($_POST['genre']);
                                                                        $etat_civil= htmlspecialchars($_POST['etat_civil']);
                                                                        $fonction= htmlspecialchars($_POST['fonction']);
                                                                        $etude= htmlspecialchars($_POST['etude']);

                                                                        $edit = $bdd-> prepare('UPDATE membres SET noms=?, nationalite=?, naissance=?, genre=?, etat_civil=?, fonction= ?, etude=? WHERE id_membre = ?');
                                                                        $edit-> execute(array(
                                                                            $noms,
                                                                            $nationalite,
                                                                            $naissance,
                                                                            $genre,
                                                                            $etat_civil,
                                                                            $fonction,
                                                                            $etude,
                                                                            $_GET["membre"]
                                                                        ));
                                                                        ?>
                                                                        <script>window.location.replace("board.php?id_membre=<?=$id; ?>&option=info");</script>
                                                                        <?php

                                                                    }
                                                                ?>
                                                        </span><br>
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
                                                        <p>
                                                            <br><a  class="button blue" onclick="document.querySelector('#coordonnees_membre1').style.display='none';document.querySelector('#coord_form').style.display='block';">Modifier</a><br>
                                                        </p>
                                                    </div>
                                                    <form action="" method="post" id="coord_form" style="display: none;">
                                                        <h3>Modifier les coordonnées</h3>
                                                        <input type="text" name="email" id="" value="<?=$select['email']; ?>" class="text_input"><br><br>
                                                        <input type="text" name="tel" id="" value="<?=$select['tel']; ?>" class="text_input"><br><br>
                                                        <input type="text" name="whatsapp" id="" value="<?=$select['whatsapp']; ?>" class="text_input"><br><br>
                                                        <input type="text" name="adresse" id="" value="<?=$select['adresse']; ?>" class="text_input"><br>
                                                        <input type="submit" value="Enregistrer" name="coord_submit" class="submit_button1">
                                                        
                                                    </form><br>
                                                    <span class="message">
                                                        <?php 
                                                            if (isset($_POST['coord_submit'])) {
                                                                $email = htmlspecialchars($_POST['email']);
                                                                $tel = htmlspecialchars($_POST['tel']);
                                                                $whatsapp = htmlspecialchars($_POST['whatsapp']);
                                                                $adresse = htmlspecialchars($_POST['adresse']);

                                                                $edit_coord = $bdd-> prepare("UPDATE membres SET email= ?, tel=?, whatsapp= ?, adresse=? WHERE id_membre= ?");
                                                                $edit_coord-> execute(array($email, $tel, $whatsapp, $adresse, $_GET['membre']));
                                                                ?>
                                                                <script>window.location.replace("board.php?id_membre=<?=$id; ?>&option=info");</script>
                                                                <?php
                                                            }
                                                        ?>
                                                    </span><br><br>
                                                </section>
                                                <section id="password_change">
                                                    <a class="form_link red" onclick="document.querySelector('#pw_change_form').style.display='block'; this.style.display='none';" style="display: block; margin: 15px; cursor: pointer;">Changer de mot de passe</a>
                                                    <form action="" method="post" id="pw_change_form" style="display:none;">
                                                        <h3>Veuillez créer un nouveau mot de passe</h3>
                                                        <input type="password" name="mdp" placeholder="Nouveau mot de passe" class="text_input"> <br>
                                                        <input type="submit" value="Enregistrer" name="change_pw" class="submit_button2">
                                                    
                                                        <?php 
                                                        if (isset($_POST['change_pw'])) {
                                                            $pw = sha1(htmlspecialchars($_POST['mdp']));
                                                            $set = $bdd-> prepare("UPDATE membres SET mdp = ? WHERE id_membre = ? ");
                                                            $set-> execute(array($pw, $_GET["id_membre"]));
                                                        }
                                                        ?>
                                                    </form>
                                                </section>
                                                
                                            </article>
                                
                                        </div>
                                    </section>
                                <?php } elseif ($_GET["option"] == "notifications") { ?>
                                    <section class="notifications">
                                        <h2>Notifications</h2>
                                        <article >
                                            <?php
                                            $req_bell = $bdd-> prepare("SELECT * FROM admin_msg WHERE destinataires= 'tous' OR destinataires= ? ORDER BY moment DESC");
                                            $req_bell-> execute([$user["type"]]);
                                            while ($bell = $req_bell-> fetch()) { ?>
                                                <div class="notification_box">
                                                    <h6>From Silence foundation</h6>
                                                    <?=$bell["message"]?>
                                                    <span><?=$bell["moment"]?></span>
                                                </div>
                                            <?php }
                                            ?>
                                        </article>
                                    </section>
                                <?php } elseif ($_GET["option"] == "bills") { ?>
                                    <section class="factures">
                                        <h2>Mes reçus</h2>
                                        <table class="bill_table">
                                            <tr>
                                                <th>Date</th>
                                                <th>Montant</th>
                                            </tr>

                                        <?php 
                                            $solde_usd = 0; 
                                            $solde_cdf = 0;
                                            $bill_req = $bdd-> prepare("SELECT * FROM factures WHERE email= ? HAVING etat = 1 ORDER BY moment DESC");
                                            $bill_req-> execute([$user['email']]);
                                            while ($bill = $bill_req-> fetch()) { 
                                                if ($bill["monnaie"] == "USD") {
                                                    $solde_usd += $bill["montant"];
                                                } elseif ($bill["monnaie"] == "CDF") {
                                                    $solde_cdf += $bill["montant"];
                                                }
                                                ?>
                                                <tr>
                                                    <td><?=$bill["moment"] ?></td>
                                                    <td><?=$bill["montant"].$bill["monnaie"] ?></td>
                                                </tr>
                                            <?php }
                                        ?>
                                            
                                        </table>
                                        <div style="display: flex; align-items: center;justify-content: space-around;">
                                            <h3>Total des contributions:</h3>
                                            <div><?=$solde_usd?>$</div>
                                            <div><?=$solde_cdf?>Fc</div>
                                        </div>
                                    </section>
                                <?php }
                            }
                        ?>
                    </article>
                </section>
            </div>
<script>
    const menu2 = document.querySelector(".secondary_menu");
    document.querySelector(".secondary_menu_button").addEventListener("click", function () {
        if (menu2.classList.contains("open_menu")) {
            menu2.classList.remove("open_menu");
            menu2.classList.add("close_menu");

            document.querySelectorAll("#bubbles div").forEach(element => {
                element.style.backgroundColor = "#947695";
            });
        } else {
            menu2.classList.remove("close_menu");
            menu2.classList.add("open_menu");

            document.querySelectorAll("#bubbles div").forEach(element => {
                element.style.backgroundColor = "#FB6362";
            });
        }
    });
</script>
            <?php include('pied.php'); ?>
        </body>
        </html>
