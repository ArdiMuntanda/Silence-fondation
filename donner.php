<?php  session_start(); 
# include ("lien_db.php); 
if (isset($_POST["don_submit"])) {
    # code...
}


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
        <h2>Faire une don</h2>
        <form action="https://api-testbed.maxicashapp.com/donationentry" method="post" class="formulaire_don" id="formulaire_don">
            <fieldset class="payer_info">
                <section>
                    <h3>Vos informations</h3>
                    
                        <input type="text" class="text_input" name="noms" placeholder="Votre nom complet" required><br><br>
                        <input type="tel" class="text_input" name="tel" placeholder="Votre numéro de téléphone" required><br><br>
                        <input type="email" class="text_input" placeholder="Votre adresse mail" name="email" ><br><br><br>
                        <input type="text" class="text_input" name="montant" placeholder="Combien donnez-vous ?" required><br><br>
                        <textarea name="motif"  cols="30" rows="10">Quel est le motif de votre contribution ?</textarea><br><br>                   
                </section>
                <section class="payement_method">
                    <h3>Methode de payement</h3>
                    <article>
                        <label  for="airtel">Airtel Money</label>
                        <label  for="mpesa">Mpesa</label>
                        <label  for="orange">Orange Money</label>
                        <label  for="paypal">Paypal</label>
                        <label for="banc">Transaction bancaire</label>
                    </article>
                    <div class="pay_method_radio" style="visibility: hidden;">
                        <input type="radio" name="payement_method" id="airtel" Value="Airtel">
                        <input type="radio" name="payement_method" id="mpesa" Value="Mpesa">
                        <input type="radio" name="payement_method" id="orange" value="Orange">
                        <input type="radio" name="payement_method" id="paypal" value="paypal">
                        <input type="radio" name="payement_method" id="banc" value="banc">
                    </div>
                </section>
            </fieldset>
            <fieldset class="payement_info">
                
                <input type="submit" value="Donner" class="submit_button2" name="don_submit" id="don_submit" ><br>

                <a  href='https://api-testbed.maxicashapp.com/donationentry?data={MerchantID:"5cbebc271f2543be8181d7d28a0b30c5",Language:"fr"}' target="_blank">

                    <img src="https://api-testbed.maxicashapp.com/images/donatewith_maxicash.png" style="width: 200px;">
                </a>
                <!-- <script>
                    let form = document.querySelector("#formulaire_don");
                    form.addEventListener("submit", function (e) {
                        e.preventDefault(); 
                        let req = new XMLHttpRequest(); 
                        let data = new FormData(); 
                        data.append("MerchantID", "5cbebc271f2543be8181d7d28a0b30c5");
                        data.append("Language", "fr");
                        req.open("POST", "https://api-testbed.maxicashapp.com/donationentry");
                        req.addEventListener("load", function () {
                            if (req.status >= 200 && req.status < 400) {
                                // Appelle la fonction callback en lui passant la réponse de la requête
                                console.log(req.responseText);
                            } else {
                                console.error(req.status + " " + req.statusText + " " + url);
                            }
                        });
                        req.addEventListener("error", function () {
                            console.error("Erreur réseau avec l'URL " + url);
                        });
                        req.send(data);

                    });
                </script> -->

                <span class="form_msg"><?php if(isset($msg)) { echo $msg; } ?></span>

            </fieldset>
        </form>
        <form action="https://api-testbed.maxicashapp.com/PayEntryPost" method="POST">
            <input type="hidden" name="PayType" value="MaxiCash">
            <input type="hidden" name="Amount" value="500">
            <input type="hidden" name="Currency" value="MaxiDollar">
            <input type="hidden" name="Telephone" value="+905391099210">
            <input type="hidden" name="Email" value="silencefondation@gmail.com">
        
            <input type="hidden" name="MerchantID" value="5cbebc271f2543be8181d7d28a0b30c5">
            <input type="hidden" name="MerchantPassword" value="c48eaa57e3694dfe8c0074587d4299ee">
            <input type="hidden" name="Language" value="En">
            <input type="hidden" name="Reference" value="1">
            <input type="hidden" name="accepturl" value="google.com">
            <input type="hidden" name="cancelurl" value="google.com">
            <input type="hidden" name="declineurl" value="google.com">
            <input type="hidden" name="notifyurl" value="google.com">
            <input type="submit" value="submit">
        </form>

    </div>
    <?php include('pied.php'); ?>
</body>
</html>