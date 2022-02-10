<?php  session_start(); 
 include ("lien_db.php"); 
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faire un don</title>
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
        <?php
            if (isset($_GET["status"], $_GET["success"], $_GET["reference"]) && $_GET["status"] == "success" && $_GET["reference"] == $_GET["success"]) {
                $reference = htmlspecialchars($_GET["success"]);
                $update = $bdd-> prepare("UPDATE factures SET etat = 1 WHERE reference = '$reference' "); 
                $update -> execute(); 
                # notification to silence fondation 
                include_once("fonctions.php");
                $success_msg = "<p> veuillez consulter les factures en vous connectant sur silencefondation.org pour avoir plus d'information.Cliquez sur le lien suivant: </p>
                <a href='https://silencefondation.org/connexion.php'>Https://silencefondation.org/connexion.php</a><br><br>
                ";
                oneMail("Vous venez de recevoir une donation", $success_msg, "ardimuntanda1@gmail.com");
        ?>
            <div class="succes_msg_container" align="center">
                <section class="donation_success_msg">
                    <h2 >Votre contribution a bien été reçu !</h2>
                    <p>Silence Fondation vous dit un grand merci de la part de tous ceux que cet argent aidera. <br> <h3>Que Dieu vous bénisse. </h3 ></p>
                </section>
            </div>

            <?php } else {
        ?>
            <h2>Faire une don</h2>
            <form  method="post" class="formulaire_don" id="formulaire_don">
                <fieldset class="payer_info">
                    <section class="donation_info" >
                        <h3>Vos informations</h3>
                        
                            <input type="text" class="text_input" name="noms" placeholder="Votre nom complet" ><br><br>
                            <input type="tel" class="text_input" name="tel" placeholder="Votre numéro de téléphone" ><br><br>
                            <input type="email" class="text_input" placeholder="Votre adresse mail" name="email" ><br><br><br>
                            <input type="text" class="text_input" name="montant" placeholder="Combien en dollar US donnez-vous ?" ><br><br>
                            <textarea name="motif" class="textarea"  cols="30" rows="10">Quel est le motif de votre contribution ?</textarea><br><br>                   
                    </section>
                    <section>

                        <div class="payement_method">
                            <h3>Methode de payement</h3>
                            <article>
                                <label  for="mobile" class="mobile" >Mobile Money</label>
                                <label for="banc" class="banc">Carte bancaire</label>
                                <label  for="paypal" class="paypal">Paypal</label>
                            </article>
                            <div class="pay_method_radio" style="visibility: hidden;">
                                <input type="radio" name="payement_method" id="mobile" Value="mobile" onchange="
                                document.querySelector('.mobile').style.border = '2px solid #679ACB';
                                document.querySelector('.paypal').style.border = '1px solid black';
                                document.querySelector('.banc').style.border = '1px solid black';
                                " >
                                <input type="radio" name="payement_method" id="paypal" value="paypal" onchange="
                                document.querySelector('.paypal').style.border = '2px solid #679ACB';
                                document.querySelector('.mobile').style.border = '1px solid black';
                                document.querySelector('.banc').style.border = '1px solid black';
                                ">
                                <input type="radio" name="payement_method" id="banc" value="banc" onchange="
                                document.querySelector('.banc').style.border = '2px solid #679ACB';
                                document.querySelector('.mobile').style.border = '1px solid black';
                                document.querySelector('.paypal').style.border = '1px solid black';
                                ">
                            </div>
                        </div>
                        <div class="payement_info">
                        
                            <input type="submit" value="Donner" class="submit_button2" name="don_submit" id="don_submit" ><br>
                            <span class="form_msg"><?php if(isset($msg)) { echo $msg; } ?></span>

                        </div>    
                    </section>
                </fieldset>
            </form>
            <form action="https://api-testbed.maxicashapp.com/PayEntryPost" method="POST" id="maxicash_form" >
                <input type="hidden" name="PayType" value="MaxiCash">
                <input type="hidden" name="Amount" id="amount" >
                <input type="hidden" name="Currency" value="MaxiDollar">
                <input type="hidden" name="Telephone" id="phone" >
                <input type="hidden" name="Email" id="mail">
            
                <input type="hidden" name="MerchantID" value="5cbebc271f2543be8181d7d28a0b30c5">
                <input type="hidden" name="MerchantPassword" value="c48eaa57e3694dfe8c0074587d4299ee">
                <input type="hidden" name="Language" value="Fr">
                <input type="hidden" name="Reference" id="reference">
                <input type="hidden" name="accepturl" value="" id="accepturl" >
                <input type="hidden" name="cancelurl" value="https://www.silencefondation.org/donner.php?fail">
                <input type="hidden" name="declineurl" value="https://www.silencefondation.org/donner.php?declined">
                <input type="hidden" name="notifyurl" value="https://www.silencefondation.org/donner.php?notify">
            </form>
        <?php } ?>
    </div>
    <?php include('pied.php'); ?>
    <script src="js/pay.js"></script>
</body>
</html>