<?php  session_start();
include ("lien_db.php");
$topic = htmlspecialchars($_GET["q"]);
$req_topic = $bdd-> prepare("SElECT * FROM topics WHERE id = ?");
$req_topic-> execute(array($topic));
$sujet = $req_topic-> fetch(); 

# Traitement de l'envoi des messages
if (isset($_POST['msg_submit'])) {
    if(!empty($_POST['pseudo']) AND !empty($_POST['message'])) {
        $pseudo = htmlspecialchars($_POST["pseudo"]);
        $message = htmlspecialchars($_POST["message"]);

        $req_send = $bdd-> prepare("INSERT INTO forum_message (pseudo, `message`, id_topic, moment) VALUES (?, ?, ?, NOW())");
        $req_send-> execute(array($pseudo, $message, $topic));

        $q= $bdd-> query("SELECT id FROM forum_message ORDER BY id DESC LIMIT 1");
        $id_msg = $q-> fetch(); 

        include_once("fonctions.php");
        $success_msg = "<p> Vous venez de recevoir un nouveau message dans le Forum de Silence Fondation, sous le sujet <strong>".$sujet."</strong>. Pour répondre, Cliquez sur le lien suivant: </p>
        <a href='https://silencefondation.org/topic.php?q=".$topic."#".$id_msg['id']."'>Https://silencefondation.org/connexion.php</a>
        ";
        oneMail("Nouveau message dans le forum", $success_msg, "Rdcongo@silencefondation.org");

        header('location: topic.php?q='.$topic .'#'.$id_msg["id"]);
    } 
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?=$sujet["topic"]; ?></title>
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
        <h2>
        <?=$sujet["topic"]; ?> <br>
            <span style="font-weight: normal; font-size: 18px;"><?=$sujet["moment"]; ?></span>
        </h2>
        <section class="topics_message_block">
            <?php 
            $req_msg = $bdd-> prepare("SELECT * FROM forum_message WHERE id_topic = ? ORDER BY moment");
            $req_msg-> execute(array($sujet["id"]));

            while($msg= $req_msg-> fetch()) {
            ?>
                <article id="<?=$msg['id']; ?>">
                    <header>
                        <figure><img src="icônes/violet avatar.png" alt="icône avatar" height="60px"></figure>
                        <h3><?=$msg["pseudo"] ?></h3>
                    </header>
                    <p>
                        <?=$msg["message"]; ?> 
                    </p>
                    <footer><?=$msg["moment"]; ?></footer>
                </article>
            <?php } ?>
            
        </section>

        <form class="topic_message" method="post" >
            <h3>Nouveau Message</h3>
            <div align="left" style="width: 60%;margin: 15px;">

                <input type="text" name="pseudo" class="text_input" id="p" placeholder="Votre nom ou pseudonyme" required><br><br>
                <textarea name="message" class="textarea" id="" cols="60" rows="4" required>Saisissez votre message</textarea>
            </div>
            <input type="submit" value="Publier" class="submit_button2" name="msg_submit">
        </form>
    </div>
    <?php include('pied.php'); ?>
</body>
</html>