<?php session_start(); 
include ("lien_db.php");
include ("fonctions.php");
$adhesion_form_state = false;
#Traitement du formulaire d'adhésion
if(isset($_POST["adhesion_submit"])) {
    $noms = htmlspecialchars($_POST["noms"]);
    $genre = htmlspecialchars($_POST["genre"]);
    $nationalite = htmlspecialchars($_POST["nationalite"]);
    $naissance = htmlspecialchars($_POST["naissance"]);
    $etat_civil = htmlspecialchars($_POST["etat_civil"]);
    $fonction = htmlspecialchars($_POST["fonction"]);
    $etude = htmlspecialchars($_POST["etude"]);

    $email = htmlspecialchars($_POST["email"]);
    $tel = htmlspecialchars($_POST["tel"]);
    $whatsapp = htmlspecialchars($_POST["whatsapp"]);
    $adresse = htmlspecialchars($_POST["adresse"]); 
    
    $source = htmlspecialchars($_POST["source"]);
    $motif = htmlspecialchars($_POST["motif"]);
    $member_type = htmlspecialchars($_POST["member_type"]);
    
    $contribution = htmlspecialchars($_POST["contribution"]);

    # check the unicness of the account email 
    $one = $bdd-> prepare("SELECT id FROM membres WHERE email ='$email' ");
    $one-> execute(); 
    $nbr_account = $one-> rowcount();

    if ($nbr_account == 0) {
        #save all the information
        $req= $bdd-> prepare("INSERT INTO membres (noms, genre, nationalite, naissance, etat_civil, fonction, etude, email, tel, whatsapp, adresse, source, motif, `type`, contribution, moment) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
        $req->execute(array(
            $noms,
            $genre,
            $nationalite,
            $naissance,
            $etat_civil,
            $fonction,
            $etude,
            $email,
            $tel,
            $whatsapp,
            $adresse,
            $source,
            $motif,
            $member_type,
            $contribution
    
        ));
        # membre id generator and update
        generateId($email);
        #notification à l'administrateur 
        $message = "<h3>".$noms." demande d'adhérer à Silence Fondation</h3>
        <p>Pour répondre à sa demande veuillez vous connecter sur le site web silencefondation.org ou cliquez sur le lien suivant: <br > 
            <a href='https://silencefondation.org/connexion.php'>https://silencefondation.org/connexion.php</a><br>
        </p>";
        
        oneMail("Nouvelle demande d'adhésion", $message, "silencefondation@gmail.com");
        oneMail("Nouvelle demande d'adhésion", $message, "ardimuntanda1@gmail.com");
        oneMail("Nouvelle demande d'adhésion", $message, "cyprushousehunters@gmail.com");

        
        $adhesion_form_state = true;
     } else { ?>
    <script>
        alert("Cette adresse email est déjà reliée à un autre compte !");
    </script>
<?php }

}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="manifest" href="/site.webmanifest">
    <link rel="mask-icon" href="/safari-pinned-tab.svg" color="#5bbad5">
    <meta name="msapplication-TileColor" content="#da532c">
    <meta name="theme-color" content="#ffffff">
    <style>
        .text_input {
            width: 80%;
        }
    </style>
</head>
<body>
    <?php if ($adhesion_form_state == true) { ?>
        <a href="adherer.php" style="text-decoration: none; color: black;">
            <div class="adhesion_end" >
                <style>
                        .adhesion_end {
                            position: absolute;
                            height: 100%;
                            width: 100%;
                            background-color: rgba(0, 0, 0, .7);
                            z-index: 10000;
                            display: grid; 
                            place-items: center;
                        }
                        .adhesion_end article {
                            width: 45%; 
                            background-color: white; 
                            margin: auto; 
                            display: grid; 
                            place-items: center;
                            padding: 25px;
                            border-radius: 5px;
                        }
                        .adhesion_end h3{
                            text-align: center; 
                        }
                </style>
                <article>
                    <h3>Votre demande d'adhésion Vient d'être envoyée !</h3>
                    <p>
                        Vous serrez contacté d'ici là par l'administration de la fondation via les coodonnées que vous vennez de fournir pour vous annoncer leur décision en ce qui concerne votre requêtte.
                    </p>
                    <a href="adherer.php" class="form_link blue">J'ai compris</a>
                </article>
            </div>
        </a>   
    <?php } ?>
    <?php include("entete.php"); ?>
    <div class="contenu" align="center">
        <h2>Formulaire d'adhésion</h2>

        <section class="form_section">
            <form action="" method="post" id="adhesion_form">
                <fieldset id="form_part1">
                    <h3>Votre identité</h3>
                    <div >

                        <label for="">Votre nom complet:</label><br>
                        <input type="text" class="text_input" name="noms"  placeholder="Votre nom complet"><br><br>
                    </div>
                    <div>
                        Genre: <br>
                        <input type="radio" class="radio_input" name="genre" id="male" value="M"><label for="male">M</label><br>
                        <input type="radio" class="radio_input" name="genre" value="F" id="female"><label for="female">F</label><br><br>
                    </div>
                    <div>

                        <label for="">Nationalité:</label><br>
                        <input type="text" name="nationalite" placeholder="Votre nationalité" class="text_input"><br><br>
                    </div>
                    <div>

                        <label for="">Votre date de naissance:</label><br>
                        <input type="date" name="naissance" class="text_input"><br><br>
                    </div>
                    <div>

                        <label for="">Etat civil: </label><br>
                        <input type="radio"  class="radio_input" name="etat_civil" value="Célibataire" id="celibataire"><label for="celibataire">Célibataire</label><br>
                        <input type="radio" class="radio_input" name="etat_civil" id="marie" value="Marié"><label for="marie">Marié</label><br><br>
                    </div>
                    <div>
                        <label for="adresse">Profession</label><br>
                        <input  type="text" name="fonction" id="fonction" class="text_input"><br><br>
                    </div>
                    <div>
                        <label for="etude">Etudes faites ou en cours</label><br>
                        <input  type="text" name="etude" id="etude" class="text_input"><br><br>
                    </div>
                    
                    <a class="button blue" href="#adhesion_form" id="to_part2" onclick="document.querySelector('#form_part1').style.display='none';document.querySelector('#form_part2').style.display='block'; ">Suivant</a><br><br>
                </fieldset>

                <fieldset id="form_part2" style="display: none;">
                    <h3>Vos Coordonnées</h3>
                    <div>
                        <label for="email">Votre adresse email</label><br>
                        <input type="email" name="email" id="email"  class="text_input"><br><br>
                    </div>
                    <div>
                        <label for="tel">Votre numéro de téléphone</label><br>
                        <input type="tel" name="tel" id="tel" class="text_input"><br><br>
                    </div>
                    <div>
                        <label for="whatsapp">Votre numéro whatsapp</label><br>
                        <input type="tel" name="whatsapp" id="whatsapp" class="text_input"><br><br>
                    </div>
                    <div>
                        <label for="adresse">Votre adresse de résidence actuelle</label><br>
                        <input type="text" name="adresse" id="adresse" class="text_input"><br><br>
                    </div>
                    <a class="button violet" id="back_part1" onclick="document.querySelector('#form_part2').style.display='none'; document.querySelector('#form_part1').style.display='block';" href="#adhesion_form">Précedent</a>
                    <a href="#adhesion_form" class="button blue" id="to_part3" onclick="document.querySelector('#form_part2').style.display='none'; document.querySelector('#form_part3').style.display='block';">Suivant</a><br><br>
                </fieldset>

                <fieldset id="form_part3" style="display: none">
                    <h3>Informations d'adhésion</h3>
                    <div>
                        <label for="source">Comment avez-vous entendu parlé de la fondation ?</label><br>
                        <input type="text" name="source" id="source" class="text_input" placeholder="Saisissez votre réponse"><br><br>
                    </div>
                    <div>
                        <label for="motif">Motif d'adhésion</label><br>
                        <textarea name="motif" id="motif" cols="45" rows="4" class="textarea"></textarea><br><br>
                    </div>
                    <input type="hidden"  name="member_type" value="adhérent" >
                    <div>
                        En tant que membre, Avec Combien voulez-vous contibuer mensuellement ? <br>
                        <input type="radio" name="contribution" value="5$" id="5" class="radio_input"><label for="5">5$</label><br>
                        <input type="radio" class="radio_input" name="contribution" value="10$" id="10"><label for="10">10$</label><br>
                        <input type="radio" class="radio_input" name="contribution" value="20$" id="20"><label for="20">20$</label><br>
                        <input type="radio" class="radio_input" name="contribution" value="50$" id="50"><label for="50">50$</label><br>
                        <input type="radio" class="radio_input" name="contribution" value="100$" id="100"><label for="100">100$</label><br>
                        <input type="radio" class="radio_input" name="contribution" value="200$" id="200"><label for="200">200$</label><br>
                        <input type="radio" class="radio_input" name="contribution" value="300$" id="300"><label for="300">300$</label><br>
                        <input type="radio" class="radio_input" name="contribution" value="400$" id="400"><label for="400">400$</label><br>
                        <input type="radio" class="radio_input" name="contribution" value="500$" id="500"><label for="500">500$</label><br><br>
                        
                        <input type="radio" class="radio_input" name="contribution" value="" id="autre_montant" onchange="
                        document.querySelector('#amount').focus();
                        ">
                        <label for="autre_montant">Autre </label>
                        <input type="text" class="text_input" style="width: 150px;" name="amount" id="amount" oninput="document.querySeelector('#autre_montant').value= this.value;"><br><br>
                       
                    </div>
                    <input type="checkbox" id="confirmation" class="radio_input" name="conf"><label for="confirmation">Je jure sur mon honneur que toutes les informations que j'ai fournies sont vraies</label><br><br>
                    <a href="#adhesion_form" class="button blue" id="back_part2" onclick="document.querySelector('#form_part3').style.display='none'; document.querySelector('#form_part2').style.display='block';">Précedent</a>    
                    <input type="submit" value="Enregistrer" name="adhesion_submit" class="submit_button2" style="width: auto;" ><br><br>
                </fieldset>
            
            </form>
        </section>
    </div>
    <?php include('pied.php'); ?>
</body>
</html>