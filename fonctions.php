<?php 
# Fonction pour generer les id des membres 
function generateId ($email) {
    $member_id = "S";
    $random = ""; 
    for ($i=0; $i < 3; $i++) { 
        $random = rand(0,9);
        $member_id .= $random; 
    }
    # extraire l'id de la base de donnée
    include ("lien_db.php");
    $req=$bdd-> prepare("SELECT id FROM membres WHERE email = ? ");
    $req-> execute(array($email));
    $nbr= $req-> rowcount();
    if ($nbr != 0) {
        $id = $req-> fetch();
        
        if ($id["id"] < 10) {
            $member_id .= '00'. $id["id"];
        } elseif ($id["id"] < 100) {
            $member_id .= '0'. $id["id"];
        } else {
            $member_id .= $id["id"];
        }
        
        $write = $bdd-> prepare("UPDATE membres SET id_membre = ? WHERE email = ?");
        $write -> execute(array($member_id, $email));
    } 
}

# Traitement d'une seule image
function oneImageCheck($input) {
    if(isset($_FILES[$input])) {
        if($_FILES[$input]["error"] == 0) {
            if($_FILES[$input]["size"] <= 7000000) {
                $extensions_valides = array("jpg", "jpeg", "gif", "png");
                    $infosfichier = pathinfo($_FILES[$input]["name"]);
                    $extension_upload = $infosfichier["extension"];
                    if (in_array($extension_upload, $extensions_valides)) {

                        $image = basename($_FILES[$input]["name"]);
                        return array("error"=>null, "image"=>$image); 


                    } else {
                        $error= "L'extension de votre fichier n'est pas valide";
                        return array("error"=>$error, "image"=>null);

                    }

            } else {
                $error= "La taille de votre image est trop grande.";
                return array("error"=>$error, "image"=>null);
            }
        } else {
            $error= "une erreur s'est produite lors de l'envoie du fichier.";
            return array("error"=>$error, "image"=>null);
        }

    }
}

# fonction de traitement d'images multiple
function check_extension($fichier) {
	$extensions_valides = array("jpg", "jpeg", "gif", "png", "JPG", "PNG", "JPEG","GIF");
	$infosfichier = pathinfo($fichier);
	$extension_upload = $infosfichier["extension"];
	if (in_array($extension_upload, $extensions_valides)) {
		return 1;
	} else {
		return 0;
	}
}
function checkPictures($input) {
    for ($i=0; $i < count($_FILES[$input]["name"]); $i++) { 
        if($_FILES[$input]["error"][$i] == 0) {
            if ($_FILES[$input]["size"][$i] <= 5000000) {
                
                if (check_extension($_FILES[$input]["name"][$i]) == 1) {
                    $photo = "photos/".basename($_FILES[$input]["name"][$i]);
                    move_uploaded_file($_FILES[$input]["tmp_name"][$i], $photo);
                }
                else {
                    $error= $_FILES[$input]["name"][$i] . ' n\'a pas une extension valide.';
                    return array("error"=>$error, "image"=>null);
                }
                
            }
            else {
                $error= $_FILES[$input]["name"][$i] .' n\'a pas la taille adéquate';
                return array("error"=>$error, "image"=>null);
            }

        }
        else {
            $error= 'une error s\'est produite lors de l\'envoie du  fichiers '. $_FILES[$input]["name"][$i];
            return array("error"=>$error, "image"=>null);
        }
    }
    $photo_array[]= "";
    for ($e=0; $e < count($_FILES[$input]["name"]); $e++) { 
        $photo_array[$e] = "photos/".basename($_FILES[$input]["name"][$e]);
    }

    $pictures = implode(",", $photo_array);
    return array("error"=>null, "image"=>$pictures);
    
}

# Fonction d'envoi de notification et message aux membres 
function sendMessage($destinataire, $message) {
    include("lien_db.php");

    $header="MIME-Version: 1.0\r\n";
    $header.='From:Silence Fondation<silencefondation@gmail.com>'."\n";
    $header.='Reply-to:Silence Fondation<silencefondation@gmail.com>'."\n";
    $header.="Content-Type:text/html; charset=iso-8859-1\n";
    $header.='Content-Transfer-Encoding: 8bit';

    $sujet="Message de silence fondation";
    
    if ($destinataire == 'tous') {
        $req = $bdd-> query("SELECT `type`, email FROM membres ");
    } else {
        $req = $bdd-> prepare("SELECT `type`, email FROM membres WHERE `type`= ? ");
        $req-> execute(array($destinataire));
    }
    $msg = '
    <html>
	<body style="background-color: white;padding: 0; margin: 0;">
        <header style="display: flex;align-items: center;" >
            <figure><a href="index.php"><img src="logos/silence logo.png" alt="" height="50px"></a>
            </figure>
            <figure style="margin-left: 15px">
                <a href="index.php"><img src="logos/silence word.png" alt="le logo de silence fondation" height="25px"></a>
            </figure>
        </header>
        <div style="min-height: 400px;width: 100%;" align="center" >
            
            <article style="width: 80%;">
                <h2 style="color: #679ACB;">'.$sujet.'</h2>
                '.$message.'
            </article>
            <footer style="width: 100%;margin: 0px; padding: 7px 15px;background-color: #679ACB;color: white; font-size: 18px; font-weight: bold;" >La charité prônée par l\'évangile de Jésus christ.</footer>
        </div>
    
	</body>
	</html>
	';
    while($membre = $req-> fetch()) {
        mail($membre['email'],$sujet, $msg, $header);
    }
    return true; 
    
}

function oneMail($sujet, $message, $destination) {
    $header="MIME-Version: 1.0\r\n";
    $header.='From:Silence Fondation<silencefondation@gmail.com>'."\n";
    $header.='Reply-to:Silence Fondation<silencefondation@gmail.com>'."\n";
    $header.="Content-Type:text/html; charset=iso-8859-1\n";
    $header.='Content-Transfer-Encoding: 8bit';
    
    $msg = '
    <html>
	<body style="background-color: white;padding: 0; margin: 0;">
        <header style="display: flex;align-items: center;" >
            <figure><a href="https://silencefondation.org/"><img src="https://silencefondation.org/logos/silence%20logo.png" alt="" height="50px"></a>
            </figure>
            <figure style="margin-left: 15px">
                <a href="https://silencefondation.org/"><img src="https://silencefondation.org/logos/silence%20word.png" alt="le logo de silence fondation" height="25px"></a>
            </figure>
        </header>
        <div style="min-height: 400px;width: 100%;" align="center" >
            
            <article style="width: 80%;">
                <h2 style="color: #679ACB;">'.$sujet.'</h2>
                '.$message.'
                <br><br>
            </article>
            <footer style="width: 100%;margin: 0px; padding: 7px 15px;background-color: #679ACB;color: white; font-size: 18px; font-weight: bold;" >La charité prônée par l\'évangile de Jésus christ.</footer>
        </div>
    
	</body>
	</html>
	';

    mail($destination,$sujet, $msg, $header);

    return true; 
}

?>