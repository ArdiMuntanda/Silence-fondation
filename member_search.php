<?php  session_start(); 
    include("lien_db.php");
    $membres= array();
    $msg = ""; 
    if ($_POST['key'] != "") {
        $regex = '%'.strtolower($_POST['key']).'%';
        $req_member = $bdd-> prepare("SELECT * FROM membres WHERE LOWER(noms) LIKE '$regex' ORDER BY moment DESC");
        $req_member -> execute();
    } else {
        $req_member = $bdd-> query("SELECT * FROM membres  ORDER BY moment DESC");
    }
    
    $nbr = $req_member-> rowcount(); 
    if ($nbr == 0) {
        
        $msg = "Aucun résultat pour \"". $_POST["key"]."\"";
    } else {
        $i= 0;
        while ($result = $req_member-> fetch()) {
            if ($result['profil'] != null) {
                $membres[$i] = array("avatar"=>$result["profil"], "noms"=> $result["noms"], "id_membre"=>$result["id_membre"]);
            } else {
                $membres[$i] = array("avatar"=>"icônes/violet avatar.png", "noms"=> $result["noms"], "id_membre"=>$result["id_membre"]);
            }
            
        }
        $msg=null;
    }
    $admin = $_SESSION["silence_fondation"]['id'];
    $answer= ["membres"=> $membres , "msg"=>$msg, "id_admin"=>$admin];
    echo json_encode($answer);

?>