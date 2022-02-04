<?php  session_start(); 
include ("lien_db.php");
if(isset($_POST["new_topic_submit"])) {
    if (!empty($_POST["topic"]) AND !empty($_POST["pseudo"])) {
        $pseudo = htmlspecialchars($_POST["pseudo"]);
        $topic = htmlspecialchars($_POST["topic"]);

        $req= $bdd-> prepare("INSERT INTO topics (topic, pseudo, moment) VALUES (?, ?, NOW())");
        $req-> execute(array(
            $topic,
            $pseudo
        ));

        $q = $bdd-> query("SELECT * FROM topics ORDER BY moment DESC LIMIT 1");
        $question = $q-> fetch();
        header("location: topic.php?q=".$question["id"]);
    }
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Silence fondation | le forum</title>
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
        <h1>Forum</h1>
        <section>
            <div align="left" class="new_topic_button">

                <button class="button violet" onclick="document.querySelector('.new_topic').style.display='block'; this.style.display='none'; ">Nouveau sujet</button>
            </div>
            <div class="new_topic" align="left">
                <h3>Nouveau Sujet</h3>
                <form action="" method="post">
                    <input type="text" name="pseudo" class="text_input" placeholder="Nom ou Pseudonyme"  required <?php if(isset($_SESSION['silence_fondation']['id'])) { ?> value="<?=$_SESSION['silence_fondation']['noms']; ?>" <?php } ?>><br><br>
                    <textarea class="textarea" name="topic"  cols="70" rows="3" required>Saisissez Votre question </textarea><br><br>
                    <input type="submit" value="Publier" name="new_topic_submit" class="submit_button1" style="margin-left: 0px;margin-top: 0px;">
                </form>
            </div>
            <div class="forum_blue_bg"></div>
            <article class="topics_list">
                <?php  
                $req_topics = $bdd-> query("SELECT * FROM topics ORDER BY moment DESC");
                while($topic = $req_topics-> fetch()) {  ?>
                    <div class="topic_items">
                    <h3>
                        <a href="topic.php?q=<?=$topic["id"]; ?>" ><?=$topic["topic"]; ?></a> <br>
                        <span><?=$topic["moment"];  ?></span> 
                    </h3>
                    <div>
                        <?php 
                        $req_nbr = $bdd-> prepare("SELECT id FROM forum_message WHERE id_topic = ? ");
                        $req_nbr-> execute(array($topic["id"]));
                        $nbr_msg = $req_nbr-> rowcount(); 
                        ?>
                        <figure style="margin: 0px 20px;"><img src="icônes/violet msg.png" alt="icône de message" height="50px" ></figure>
                        <span style="display: block;"><?=$nbr_msg; ?></span>
                    </div>
                </div>
                <?php }
                
                ?>

            </article>
        </section>

       <?php include("call_to_action.php") ?>
    </div>
    <?php include('pied.php'); ?>
</body>
</html>