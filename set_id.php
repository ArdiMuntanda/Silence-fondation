<?php 
    if (isset($_GET['set_id'],$_GET['membre'])) { ?>
        <div class="id_definition">
            <style>
                .id_definition {
                    position: absolute;
                    height: 100%;
                    width: 100%;
                    background-color: rgba(0, 0, 0, .7);
                    z-index: 10000;
                    display: grid; 
                    place-items: center;
                }
                .id_definition form {
                    width: 45%; 
                    background-color: white; 
                    margin: auto; 
                    display: grid; 
                    place-items: center;
                    padding: 25px;
                    border-radius: 5px;
                }
                .id_definition h3{
                    text-align: center; 
                }
            </style>
            <form action='board_admin.php?id_membre=<?= $_GET['id_membre']?>&option=membres&membre=<?= $_GET['membre'] ?>' method="post">
                <h3>Veuillez définir l'Id de ce membre</h3>
                <input type="text" name="membre_code" placeholder="Id membre" class="text_input">
                <input type="submit" value="Enregistrer" name="set_member_code" class="submit_button1">
            </form>
        </div>      
<?php } 
if (isset($_POST['set_member_code'])) {
    $set = $bdd-> prepare('UPDATE membres SET code_membre=? WHERE id_membre = ?');
    $set-> execute([htmlspecialchars($_POST['membre_code']), htmlspecialchars($_GET['id_membre'])]);
    header('location: board_admin.php?id_membre='.$_GET['id_membre'].'&option=membres&membre='.$_GET['membre'].'&agreer');
}
?>