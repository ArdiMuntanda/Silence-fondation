<?php session_start(); 
include ("lien_db.php");
/* Traitement du formulaire de connexion */
if (isset($_POST["connexion_submit"])) {
    #traitement des données de connexion 
    if (!empty($_POST["email"]) AND !empty($_POST["mdp"])) {
        $email = htmlspecialchars($_POST["email"]);
        $mdp = sha1(htmlspecialchars($_POST["mdp"]));

        $req= $bdd-> prepare('SELECT * FROM membres WHERE email = ?');
        $req-> execute(array($email));
        $nbr= $req-> rowcount();
        $compte = $req->fetch(); 
        if ($nbr != 0) {
            if($compte["mdp"] != null) {

                if ($compte["mdp"] == $mdp) {
                    $_SESSION["silence_fondation"]["noms"]= $compte["noms"];
                    $_SESSION["silence_fondation"]["email"]= $email;
                    $_SESSION["silence_fondation"]["type_membre"] = $compte["type"];
                    $_SESSION["silence_fondation"]["id"] = $compte["id_membre"];

                    if ($compte["email"] == "silencefondation@gmail.com" && $compte["type"] == "Administrateur") {
                        $_SESSION["silence_fondation"]["type_membre"] = "Administrateur";
                        header("location: board_admin.php?id_membre=".$compte["id_membre"]."&option=membres");
                    } else {
                        header("location: board.php?id_membre=".$compte["id_membre"].'&option=info');
                    }
                } else {
                    $msg="Mot de passe incorrect !";
                }
            } else {
                if (sha1($compte["id_membre"]) == $mdp) {
                    $_SESSION["silence_fondation"]["id"]= $compte["id_membre"];
                    $_SESSION["silence_fondation"]["noms"]= $compte["noms"];
                    $_SESSION["silence_fondation"]["email"]= $email;
                    if ($compte["email"] == "silencefondation@gmail.com") {
                        $_SESSION["silence_fondation"]["type_membre"] = "Administrateur";
                        header("location: board_admin.php?id_membre=".$compte["id_membre"]."&option=membres");
                    } else {
                        $_SESSION["silence_fondation"]["type_membre"] = $compte["type"];
                        header("location: board.php?id_membre=".$compte["id_membre"].'&option=info');
                    }
                } else {
                    $msg="Mot de passe incorrect !";
                }
            }
        } else {
            $msg = "Ce compte n'existe pas !";
        }
        
    } else {
        $msg="Veuillez remplir tous les Champs !";
    }
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Silence foundation | s'identifier</title>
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
        <section class="connexion_cover"></section>
        <h2>Connexion</h2>
        <form action="" method="post">

            <section class="form_section" style="margin: 30px;">
                Si vous n'êtes pas encore membre, <a href="adherer.php" class="form_link blue">cliquez ici</a><br><br>
    
                <input type="text" class="text_input" name="email" placeholder="Votre adresse email" required><br><br>
                <input type="password" class="text_input" name="mdp" placeholder="Votre mot de passe" required><br><br>
                <a href="" class="form_link blue">Mot de passe oublié ?</a><br>
    
                <input type="submit" value="Se connecter" name="connexion_submit" class="submit_button1"><br><br>
                <span class="form_msg">
                    <?php  
                        if(isset($msg)) {
                            echo $msg;
                        }
                    ?>
                </span>
            </section>
        </form>
    </div>
    <?php include('pied.php'); ?>
</body>
</html>