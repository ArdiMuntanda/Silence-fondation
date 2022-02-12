<?php session_start(); 
include("lien_db.php");
include("fonctions.php");
if (isset($_SESSION["silence_fondation"]['id']) && $_SESSION["silence_fondation"]["type_membre"] == "Administrateur" ) {
    if (isset($_GET["id_membre"])) {
        $id = htmlspecialchars($_GET["id_membre"]);
        $req_user = $bdd-> prepare("SELECT * FROM membres WHERE id_membre = ?");
        $req_user-> execute(array($id));
        $admin = $req_user-> fetch(); 
    } else {
        header('location: connexion.php');
    }
} else {
    header('location: connexion.php');
}
# traitement du formulaire de modification des textes de la page apropos
if (isset($_POST["apropos_submit"])) {
    $req_text = $bdd-> prepare("UPDATE apropos SET histoire = ?, vision=?, fonctionnement=?, president=? WHERE id=1 ");
    $req_text-> execute(array(
        $_POST['histoire'],
        $_POST['vision'],
        $_POST['fonctionnement'],
        $_POST['president']
    ));

    ?>
    <script>alert("Toutes les modifications ont été enregistrées ");</script>
<?php 
}

# traitement de l'ajout d'événement
if (isset($_POST["event_submit"])) {
    $event= htmlspecialchars($_POST["action"]);
    $description = htmlspecialchars($_POST["description"]);
    
    # traitement des photos 
    $check = checkPictures("picture");
    if ($check["error"] == null) {
        echo "okay3";
        $pictures= $check["image"];
        $save_event= $bdd-> prepare("INSERT INTO actions (`action`, `description`, photos, moment) VALUES ('$event', '$description', '$pictures', NOW())");
        $save_event-> execute(); 
        
    } else {
        $error = $check["error"];
    }
                                                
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
    
    <?php include('set_id.php');
    include("entete.php"); ?>
    <div class="contenu" align="center">
        <section class="board_box">
            <nav class="dashboard_menu">
                <header>
                    <figure style="margin: 10px 20px;"><img src="icônes/blue avatar.png" alt="Photo de profil du membre" height="100px"></figure>
                    <h3>
                        <?=$admin["noms"]; ?><br>
                        <span><?=$admin['type']; ?></span>
                    </h3>
                    
                </header>
                <ul class="primary_board_menu">
                    <li>
                        <a href="board_admin.php?id_membre=<?=$_GET['id_membre']; ?>&option=membres">
                            <img src="icônes/blue members 2.png" alt="icônes gestion des membres" height="50px"><br>
                            Gerer les membres
                        </a>
                    </li>
                    <li>
                        <a href="board_admin.php?id_membre=<?=$_GET['id_membre']; ?>&option=cms">
                            <img src="icônes/blue content.png" alt="icônes du gestionaire de contenu" height="50px"><br>
                            Gerer le contenu
                        </a>
                    </li>
                    <li>
                        <a href="board_admin.php?id_membre=<?=$_GET['id_membre']; ?>&option=messagerie">
                            <img src="icônes/blue msg.png" alt="icônes de messagerie" height="50px"><br >
                            Messagerie
                        </a>
                    </li>
                    <li>
                        <a href="deconnexion.php">
                            <img src="icônes/log out.png" alt="icônes déconnexion" height="50px"><br>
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
                        <a href="board_admin.php?id_membre=<?=$_GET['id_membre']; ?>&option=membres">
                            Gerer les membres
                        </a>
                    </li>
                    <li>
                        <a href="board_admin.php?id_membre=<?=$_GET['id_membre']; ?>&option=cms">
                            Gerer le contenu
                        </a>
                    </li>
                    <li>
                        <a href="board_admin.php?id_membre=<?=$_GET['id_membre']; ?>&option=messagerie">
                            Messagerie
                        </a>
                    </li>
                    <li>
                        <a href="deconnexion.php">
                            Déconnexion
                        </a>
                    </li>
                </ul>
            </nav>
            <article class="dashboard_container" style="position: relative;">
                <?php if (isset($_GET["option"])) {
                    $option = htmlspecialchars($_GET["option"]);
                    if ($option == "membres") { 
                        if (!isset($_GET["membre"])) { ?>
                            <div class="membres">
                                <h2>Gestionnaire des membres</h2>
                                <header style="width: 65%;">
                                    <form action="" method="post" style="display: flex;align-items:
                                    center;justify-content: space-around;" id="member_search">
                                        <div style="width: 85%;"><input type="text" class="text_input" name="key_word" id="key_word" placeholder="nom du membre" style="width: 60%;"></div>
                                    </form>
                                    
                                </header>
                                <span class="member_result_msg"></span>
                                <article class="member_result_block">
                                    <section id="all_members">
                                        <?php $request = $bdd-> query("SELECT * FROM membres ORDER BY `status`");
                                        while ($res = $request -> fetch()) { ?>
                                            <div class="single_member">
                                                <figure>
                                                    <img src="<?php if ($res['profil'] != null) { echo $res['profil']; } else { echo "icônes/violet avatar.png"; } ?>" height="50px">
                                                </figure>
                                                <h3>
                                                    <a href="board_admin.php?id_membre=<?=$id; ?>&option=membres&membre=<?=$res['id_membre']; ?>">
                                                        <?=$res["noms"]; ?><br>
                                                        <span><?=$res['code_membre']; ?></span>
                                                    </a>
                                                </h3>
                                                <?php if ($res["status"] == 0) { ?>
                                                <section style="background-color: red; color: white; padding: 5px 8px;font-weight: bold;border-radius: 5px; margin: 10px 30px;">New</section>
                                                <?php } ?>
                                            </div>
                                    <?php  }
                                        ?>
                                    </section>
                                </article>
                            </div>
                        <?php } else {
                            $selected = htmlspecialchars($_GET['membre']);
                        ?>
                            <section>
                                <?php $man = $bdd-> prepare('SELECT * FROM membres WHERE id_membre= ? ');
                                $man-> execute(array($selected)); 
                                $select = $man-> fetch(); 
                                ?>
                                <header style="display: flex; align-items: center; width: 80%;justify-content: space-between;">
                                    <a href="board_admin.php?id_membre=<?=$id; ?>&option=membres"  style="width: 50px; height: 50px; border-radius: 50%;background-color: #947695;color: white;text-decoration: none;display: grid;place-items: center;margin: 25px;font-weight: bold;">&#10094;</a>
                                    <div>
                                        <?php 
                                        if ($select["status"] == 0) { ?>
                                            <a href="board_admin.php?id_membre=<?= $_GET['id_membre']?>&option=membres&membre=<?= $_GET['membre'] ?>&set_id" class="button blue">Agréer</a>
                                        <?php }
                                        ?>
                                        <a href="board_admin.php?id_membre=<?=$id; ?>&option=membres&membre=<?=$_GET['membre']; ?>&delete" class="button red">Supprimer</a>

                                        <?php  
                                        # Confirmation du compte du membre selectionnné
                                        if (isset($_GET['agreer'])) {
                                            $agree= $bdd-> prepare("UPDATE membres SET `status`= 1 WHERE id_membre = ? ");
                                            $agree-> execute(array($_GET["membre"]));
                                            $message="<h2>Votre demande d'adhésion vient d'être agréée !</h2>
                                            <p>Veuillez vous rendre sur le site de silence fondation pour plus d'information ou cliquez sur le sur le lien suivant:<br>
                                                <a href='https://silencefondation.org/connexion.php'>https://silencefondation.org/connexion.php</a>
                                            </p>";
                                            
                                            oneMail("Silence Fondation: Réponse à votre demande d'adhésion", $message, $select["email"]); 
                                            
                                            $message2 ="<h2>La demande d'adhésion de ".$select['noms']." vient d'être acceptée ! </h2> 
                                            <p>Veuillez vous rendre sur le site de silence fondation pour plus d'information ou cliquez sur le sur le lien suivant:<br>
                                                <a href='https://silencefondation.org/connexion.php'>https://silencefondation.org/</a>
                                            </p>";
                                            oneMail("Demande d'adhésion acceptée", $message2, "silencefondation@gmail.com");
                                            ?>
                                            <script>window.location.replace("board_admin.php?id_membre=<?=$id; ?>&option=membres&membre=<?=$_GET['membre']; ?>");</script>
                                            <?php
                                        }
                                        #suppression du compte selectionné
                                        if (isset($_GET['delete'])) {
                                            $del= $bdd-> prepare("DELETE FROM membres WHERE id_membre = ? ");
                                            $del-> execute(array($_GET["membre"]));
                                            ?>
                                            <script>window.location.replace("board_admin.php?id_membre=<?=$id; ?>&option=membres");</script>
                                            <?php
                                        }
                                        ?>
                                    </div>
                                    
                                </header>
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
                                                                ?> <script>widow.location.reload();</script>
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
                                                            <script>window.location.replace("board_admin.php?id_membre=<?=$id; ?>&option=membres&membre=<?=$_GET['membre']; ?>");</script>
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
                                            
                                        </form>
                                        <br><span class="message">
                                            <?php 
                                                if (isset($_POST['coord_submit'])) {
                                                    $email = htmlspecialchars($_POST['email']);
                                                    $tel = htmlspecialchars($_POST['tel']);
                                                    $whatsapp = htmlspecialchars($_POST['whatsapp']);
                                                    $adresse = htmlspecialchars($_POST['adresse']);

                                                    $edit_coord = $bdd-> prepare("UPDATE membres SET email= ?, tel=?, whatsapp= ?, adresse=? WHERE id_membre= ?");
                                                    $edit_coord-> execute(array($email, $tel, $whatsapp, $adresse, $_GET['membre']));
                                                    ?>
                                                    <script>window.location.replace("board_admin.php?id_membre=<?=$id; ?>&option=membres&membre=<?=$_GET['membre']; ?>");</script>
                                                    <?php
                                                }
                                            ?>
                                        </span><br><br>
                                    </section>
                                    <section>
                                        <div id="adhesion_info">
                                            <h3>Informations d'adhésion</h3>
                                            <p>Id membre: <strong><?=$select['code_membre']; ?></strong></p>
                                            <p>
                                            <p>Type: <strong><?=$select['type']; ?></strong></p>
                                            <p>
                                                Source: <strong><?=$select['source']; ?></strong><br>
                                            </p>
                                            <p style="text-align: justify; ">
                                                <h4>Motif d'adhésion:</h4>
                                                <?=$select['motif']; ?>
                                            </p>
                                            <p>
                                                Contribution: <strong><?=$select['contribution']; ?></strong>
                                            </p>
                                            <p>
                                                <br><a  class="button blue" onclick="document.querySelector('#adhesion_info').style.display='none';document.querySelector('#adhesion_info_form').style.display= 'block';">Modifier</a><br>
                                            </p>
                                        </div>
                                        <form action="" method="post" id="adhesion_info_form" style="display: none;">
                                            <h3>Modifier les informations d'adhésion</h3>
                                            <input type="text" name="id_membre" value="<?=$select['code_membre']; ?>" class="text_input" placeholder='Id Membre' ><br><br>
                                            <select name="type" id="" class="text_input">
                                                <option value="Adhérent" <?php if($select['type'] == "Adhérent") { echo "selected"; } ?> >Adhérent</option>
                                                <option value="Fondateur" <?php if($select['type'] == "Fondateur") { echo "selected"; } ?> >Fondateur</option>
                                                <option value="Honneur" <?php if($select['type'] == "Honneur") { echo "selected"; } ?> >Honneur</option>
                                                <option value="Partenaire" <?php if($select['type'] == "Partenaire") { echo "selected"; } ?> >Partenaire</option>
                                            </select><br><br>
                                            <input type="text" name="source" id="" value="<?=$select['source']; ?>" class="text_input"><br><br>
                                            <textarea name="motif" class="textarea" id="" cols="30" rows="10">
                                                <?=$select['motif']; ?>
                                            </textarea><br><br>
                                            <input type="text" name="contribution" id="" value="<?=$select['contribution']; ?>" class="text_input"><br>
                                            <input type="submit" value="Enregistrer" name="adhesion_info_submit" class="submit_button1">
                                        </form>
                                        <span>
                                            <?php 
                                                if (isset($_POST['adhesion_info_submit'])) {
                                                    $code_membre = htmlspecialchars($_POST['id_membre']);
                                                    $type= htmlspecialchars($_POST['type']);
                                                    $source = htmlspecialchars($_POST["source"]);
                                                    $motif = htmlspecialchars($_POST['motif']);
                                                    $contribution = htmlspecialchars($_POST["contribution"]);

                                                    $edit_adhesion = $bdd-> prepare("UPDATE membres SET `type`= ?, source= ?, motif=?, contribution= ?, code_membre=? WHERE id_membre= ? ");
                                                    $edit_adhesion -> execute(array($type, $source, $motif, $contribution, $code_membre, $_GET["membre"]));

                                                    ?>
                                                    <script>window.location.replace("board_admin.php?id_membre=<?=$id; ?>&option=membres&membre=<?=$_GET['membre']; ?>");</script>
                                                    <?php
                                                }
                                            ?>
                                            </span>
                                    </section>
                                    <section id="password_change" style="width: 100%; margin: 20px 0px; border-top: 1px solid black;">
                                        <a class="form_link red" onclick="document.querySelector('#pw_change_form').style.display='block'; this.style.display='none';" style="display: block; margin: 15px; cursor: pointer;">Changer de mot de passe</a>
                                        <form action="" method="post" id="pw_change_form" style="display:none;">
                                            <h3>Veuillez créer un nouveau mot de passe</h3>
                                            <input type="password" name="mdp" placeholder="Nouveau mot de passe" class="text_input"> <br>
                                            <input type="submit" value="Enregistrer" name="change_pw" class="submit_button2">
                                        
                                            <?php 
                                            if (isset($_POST['change_pw'])) {
                                                $pw = sha1(htmlspecialchars($_POST['mdp']));
                                                $set = $bdd-> prepare("UPDATE membres SET mdp = ? WHERE id_membre = ? ");
                                                $set-> execute(array($pw, $_GET["membre"]));
                                            }
                                            ?>
                                        </form>
                                    </section>
                                </article>
                                
                            </section>
                        <?php }
                         } elseif ($option == "cms") { ?>
                        <div class="content">
                            
                            <?php if (!isset($_GET["action"])) { ?>
                                <h2>Gestionnaire de contenu</h2>
                                <ul class="content_menu">
                                    <li><a href="board_admin.php?id_membre=<?=$id; ?>&option=cms&action=apropos">Apropos</a></li>
                                    <li><a href="board_admin.php?id_membre=<?=$id; ?>&option=cms&action=events">Evenements</a></li>
                                    <li><a href="board_admin.php?id_membre=<?=$id; ?>&option=cms&action=partenaires">Partenaires</a></li>
                                    <li><a href="board_admin.php?id_membre=<?=$id; ?>&option=cms&action=recit">Reçu</a></li>
                                </ul>
                            <?php } else {   
                                $action = htmlspecialchars($_GET["action"]);
                                if ($action == "apropos") { 
                                    $req = $bdd-> query("SELECT * FROM apropos");
                                    $text = $req-> fetch(); 
                                    ?>
                                    <h2>Qui sommes-nous </h2>
                                    <form action="" method="post" class="apropos_form">
                                        <h3>Notre histoire</h3>
                                        <textarea name="histoire" id="" cols="30" rows="10"><?=$text["histoire"]; ?></textarea><br><br>

                                        <h3>Notre vision</h3>
                                        <textarea name="vision" id="" cols="30" rows="10"><?=$text["vision"]; ?></textarea><br><br>
                                        
                                        <h3>Notre Fonctionnement</h3>
                                        <textarea name="fonctionnement" id="" cols="30" rows="10"><?=$text["fonctionnement"]; ?></textarea><br><br>

                                        <h3>Un mot du présedent</h3>
                                        <textarea name="president" id="" cols="30" rows="10"><?=$text["president"]; ?></textarea><br><br>
                                        <input type="submit" value="Enregistrer" class="submit_button1" name="apropos_submit" style="margin-left: 0px;">
                                    </form>
                                    <?php } elseif ($action == "recit") { ?>
                                    <section class="recit_block">
                                        <h2>Reçus</h2>
                                        <div align="right" width="75%" onclick="
                                        
                                            document.querySelector('.new_recit_form').style.display = 'block';
                                            this.style.display= 'none'; 
                                             
                                        ">
                                            <a class="button blue" style="font-size: 14px;">Nouveau reçu</a><br><br>
                                        </div>
                                        <form action="" method="post" style="display: none; " class="new_recit_form">
                                            <h4>Nouveau reçu</h4>
                                            <input type="email" name="email" class="text_input" placeholder="email du contributeur"><br><br>
                                            <input type="text" name="montant" class="text_input" placeholder="montant"><br><br>
                                            <select name="monnaie"  id="" class="text_input">
                                                <option value="USD">Dollar</option>
                                                <option value="CDF">Franc Congolais</option>
                                            </select><br><br>
                                            <textarea class='textarea' name="motif" id="" cols="30" rows="10">Motif de Contribution</textarea><br><br>
                                            <input type="date" name="moment" placeholder="Date de reception" class="text_input"><br>
                                            <input type="submit" value="Enregistrer" name="recit_submit" class="submit_button1"><br>
                                            
                                        </form>
                                        <span>
                                                <?php 
                                                    if (isset($_POST["recit_submit"])) {
                                                        $email = htmlspecialchars($_POST["email"]);
                                                        $montant = intval($_POST["montant"]);
                                                        $monnaie = htmlspecialchars($_POST["monnaie"]);
                                                        $date = htmlspecialchars($_POST["moment"]);
                                                        $motif = htmlspecialchars($_POST['motif']);

                                                        $reference = "";
                                                        for ($i=0; $i < 5; $i++) { 
                                                            $reference .= rand(0, 9);
                                                        } 

                                                        $write = $bdd-> prepare("INSERT INTO factures (email, montant, monnaie, motif, moment, reference) VALUES (?, ?, ?, ?, ?, ?)");
                                                        $write-> execute([$email, $montant, $monnaie, $date, $reference]);

                                                        echo "La facture a été enregistrée !";
                                                    }
                                                ?>
                                            </span>
                                        <div>
                                            <article class="all_recit">
                                                <?php $req_recit = $bdd-> query("SELECT * FROM factures WHERE etat = 1 ORDER BY moment DESC");
                                                while ($recit= $req_recit-> fetch()) {?>
                                                    <div style="" class="one_recit">
                                                        <div>
                                                            <h4><?=$recit["email"]?></h4>
                                                            <span><?=$recit["moment"]?></span>
                                                        </div>
                                                        <p>
                                                            <?=$recit["motif"]; ?>
                                                        </p>
                                                        <h3>
                                                            <?=$recit["montant"].$recit["monnaie"]?>
                                                        </h3>
                                                    </div>
                                                <?php } ?>

                                            </article>
                                        </div>
                                    </section>
                                <?php } elseif ($action == "events") { ?>
                                    <h2>Gestionnaire des évenements</h2>
                                    <div align="left" style="width: 70%;margin: 30px;">
                                        
                                        <a  class="button violet" onclick="this.style.display='none'; document.querySelector('#admin_event_form').style.display='block';">nouvel évenement</a>

                                        <form action="" method="post" id="admin_event_form" style="display: none; " enctype="multipart/form-data">
                                            <h3>Ajouter un évenement</h3>
                                            <input type="text" class="text_input" name="action" placeholder="Titre de l'évenement" required><br><br>
                                            <textarea name="description" id="" cols="70" required rows="8" class="textarea" style="text-align: left; ">
                                                Décrivez le déroulement de votre évenement
                                            </textarea><br><br>
                                            <label for="">Chargez les photos de l'évenement</label><br><br>
                                            <input type="file" multiple name="picture[]" required ><br>
                                            <input type="submit" value="Enregistrer" name="event_submit" class="submit_button1" style="margin-left: 0px;">

                                            <h3>Tous les évenements</h3>
                                        </form>
                                        
                                        <?php  if(isset($error)) { ?>
                                            <br><br><span class="message">
                                                <?=$error; ?>
                                            </span>
                                        <?php } ?>
                                    </div>
                                    <section class="admin_event_block">
                                        <?php 
                                        $req_event= $bdd-> query("SELECT * FROM actions ORDER BY moment DESC");
                                        while ($event= $req_event-> fetch()) { ?>
                                            <div class="admin_one_event"  style="min-height: 15vh;border: 1px solid #947695;width: 70%;margin: 20px;border-radius: 5px;">
                                                <h3><?=$event["action"]; ?></h3>
                                                
                                                <article style="display: flex; align-items: center; justify-content: space-around;margin: 20px;background-color:rgba(103, 154, 203, 0.3);overflow-x: auto;">
                                                    <?php 
                                                    $min= explode(",", $event["photos"]);
                                                    for ($i=0; $i < count($min); $i++) { ?>
                                                        <div style="margin: 8px;">
                                                            <img src="<?=$min[$i]; ?>" height="60px">
                                                        </div>
                                                    <?php }
                                                    ?>
                                                </article>
                                                <footer style="margin: 15px;">
                        
                                                    <a href="board_admin.php?id_membre=<?=$id; ?>&option=cms&action=events&delete=<?=$event['id']; ?>" class="button red">Supprimer</a><br>
                                                </footer>
                                                <?php 
                                                    if (isset($_GET['delete'])) {
                                                       $del = intval(htmlspecialchars($_GET['delete']));
                                                       $remove = $bdd-> prepare('DELETE FROM actions WHERE id=? ');
                                                       $remove-> execute(array($del));
                                                       ?><script>
                                                           window.location.href= history.back(-1);
                                                       </script>
                                                    <?php
                                                    }
                                                ?>
                                            </div>
                                        <?php }
                                        ?>
                                    </section>
                                <?php } elseif ($action == "partenaires") { ?>
                                    <h2>Gerer les Partenaires</h2>
                                    <form action="" method="post" style="text-align: left;width: 65%;" enctype="multipart/form-data">
                                        <h3>Ajouter un Partenaire</h3>
                                        <?php 
                                            if (isset($_POST["partner_submit"])) {
                                                $partenaire = htmlspecialchars($_POST["partenaire"]);
                                                $check= oneImageCheck("logo");
                                                if ($check["error"] == null) {
                                                    $image = "logos/".$check['image'];

                                                    move_uploaded_file($_FILES["logo"]["tmp_name"],  $image);
                                                    
							                        $requete= $bdd-> prepare("INSERT INTO partenaires (partenaire, logo, moment) VALUES (?, ?, NOW())");
                                                    $requete-> execute(array($partenaire, $image));
                                                    
                                                } else {
                                                    $error = $check["error"];
                                                }

                                            }
                                        ?> 
                                        <input type="text" name="partenaire" class="text_input" placeholder="Nom du partenaire"><br><br>
                                        <label for="">Veuillez choisir le logo du partenaire:</label><br><br>
                                        <input type="file" name="logo" ><br>
                                        <input type="submit" value="Enregistrer" name="partner_submit" class="submit_button1" style="margin-left: 0px; "><br>
                                        <span class="message">
                                            <?php   
                                            if (isset($error)) {
                                                echo $error; 
                                            }
                                            ?>
                                        </span>
                                    </form>
                                    <section class="block_partenaire" >
                                        <h3 style="text-align: left;width: 65%;">Nos partenaires</h3>
                                    <?php 
                                    
                                    $req_part = $bdd-> query("SELECT * FROM partenaires ORDER BY moment DESC");
                                    while ($part = $req_part-> fetch()) { ?>
                                        <div class="one_partner">
                                            <figure><img src="<?=$part['logo']; ?>" height="60px"></figure>
                                            <h3><?=$part['partenaire']; ?></h3>
                                            <div>
                                                <a href="board_admin.php?id_membre=<?=$id; ?>&option=cms&action=partenaires&delete=<?=$part['id']; ?>" class="button red">Suprimer</a>
                                            </div>
                                        </div>
                                    <?php }
                                    #suppression d'un partenaire 
                                    if (isset($_GET["delete"])) {
                                        echo "okay"; 
                                        $delete = intval(htmlspecialchars($_GET["delete"]));
                                        $del = $bdd-> prepare("DELETE FROM partenaires WHERE id = '$delete' ");
                                        $del-> execute();
                                        ?><script>window.location.href= history.back(-1);</script>
                                        <?php
                                    }
                                    ?>
                                    </section>
                                <?php }
                             } ?>
                        </div>
                
                <?php } elseif ($option == "messagerie") { ?>
                        <div class="admin_messagerie_block">
                            <h2>Messagerie</h2>
                            <form action="" method="post" id="admin_msg_form">
                                
                                <fieldset class="destinataires">
                                    <p>
                                        <h3>Choisissez les destinataires</h3>
                                        <input type="radio" name="destinataires" id="tous" class="radio_input" value="tous" checked><label for="tous" >Tous les membres</label><br><br>

                                        <input type="radio" name="destinataires" id="fondateurs" class="radio_input" value="Fondateur"><label for="fondateurs">Les membres fondateurs</label><br><br>

                                        <input type="radio" name="destinataires" id="honneur" class="radio_input" value="Honneur"><label for="honneur">Les membres d'honneur</label><br><br>

                                        <input type="radio" name="destinataires" id="partenaires" class="radio_input" value="Partenaire"><label for="partenaires">Les membres partenaires</label><br><br>

                                        <input type="radio" name="destinataires" id="adherent" class="radio_input" value="Adhérent"><label for="adherent">Les membres Adhérents</label><br><br>
                                    </p>
                                </fieldset>
                                <fieldset class="entered_message">
                                    <h3>Votre Message</h3>
                                    <textarea name="message" required  id="" cols="70" rows="8"></textarea><br>
                                    <input type="submit" value="Envoyer" class="submit_button2" name="message_send">

                                    <?php  
                                        if (isset($_POST["message_send"])) {
                                            $destinataires = htmlspecialchars($_POST['destinataires']);
                                            $message = $_POST['message'];
                                            $write = $bdd-> prepare("INSERT INTO admin_msg (destinataires, `message`, moment) VALUES (?, ?, NOW())");
                                            $write-> execute(array($destinataires, $message));

                                            sendMessage($destinataires, $message);
                                            ?>
                                            <script>
                                                console.log("ardi");
                                                document.querySelector("#admin_msg_form").style.display = "none";
                                                console.log("ardi");
                                                var msg = document.createElement("h3");
                                                msg.textContent = "Votre message a bien été envoyé !";
                                                msg.id = "msg_result";
                                                msg.style.color="#679ACB";
                                                msg.style.fontWeight = "bold";
                                                msg.style.width = "60%";
                                                msg.style.marginTop = "20%";
                                                document.querySelector(".admin_messagerie_block").appendChild(msg);
                                                console.log('hey');
                                                setTimeout(() => {
                                                    console.log("bonjour");
                                                    document.getElementById("msg_result").style.display= "none";
                                                    document.querySelector("#admin_msg_form").style.display = "block";
                                                    
                                                    
                                                }, 5000);

                                            </script>
                                            <?php

                                        }
                                    ?>
                                </fieldset>
                            </form>
                        </div>
                <?php }
                }
                ?>
                
                
                
            </article>
        </section>
    </div>
    <?php include('pied.php'); ?>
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
    <script type="text/javascript" src="ckeditor/ckeditor.js"></script>
	<script> 
		CKEDITOR.replace("histoire");
        CKEDITOR.replace("vision");
        CKEDITOR.replace("fonctionnement");
        CKEDITOR.replace("president");
        CKEDITOR.replace("message");

    </script>
    <script type="text/javascript" src="js/member_search.js"></script>

</body>
</html>