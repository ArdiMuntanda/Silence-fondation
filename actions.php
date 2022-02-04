<?php session_start(); 
include("lien_db.php");  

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
</head>
<body>
    <?php include("entete.php"); ?>
    <div class="contenu" align="center">
        <h2>Nos Actions</h2>
        <section class="action_section">
            <?php  
                $n = 0;
                $req_event = $bdd-> query("SELECT * FROM actions ORDER BY moment DESC");
                while($event = $req_event-> fetch()) {
                $nbr = $req_event-> rowcount(); 
                $photo = explode(",", $event["photos"]);
                $id_array[$n] = $event["id"];
                $n++;
            ?>
            <div class="one_action_block" id="event_<?=$event["id"]; ?>">
                <header>
                    <h3><?=$event["action"]; ?></h3>
                    <div><?=$event["moment"]; ?></div>
                </header>
                <section class="one_action_images">
                    
                    <!-- images to be display -->
                    <?php 
                    for ($i=0; $i < count($photo); $i++) { ?>
                        <div class="one_action_image fade" >
                        <img src="<?=$photo[$i]; ?>" width="100%">
                        </div>
                    <?php }
                    ?>
                    
                    
                    <!-- Next and previous buttons -->
                    <a class="prev" onclick="plusSlides(-1,<?=$event['id']; ?>)">&#10094;</a>
                    <a class="next" onclick="plusSlides(1,<?=$event['id']; ?>)">&#10095;</a>
                </section><br>
                
                <article>
                    <?php echo $event["description"]; ?>
                </article>
        
            </div>
            <?php } 
                $ids= implode(",", $id_array);
            ?>
            
        </section>

        <?php include("call_to_action.php"); ?> 

    </div>
    <?php include('pied.php'); ?>
    <script>
        var slideIndex = 1;
        var id_array = [<?=$ids; ?>];
        for (let index = 0; index < id_array.length; index++) {
            showSlides(slideIndex, id_array[index]);
        }
        

        // Next/previous controls
        function plusSlides(n, id_event) {
        showSlides(slideIndex += n, id_event);
        }

        function showSlides(n, id_event) {
        var i;
        var slides = document.querySelector('#event_'+ id_event).getElementsByClassName("one_action_image");

        if (n > slides.length) {slideIndex = 1}
        if (n < 1) {slideIndex = slides.length}
        for (i = 0; i < slides.length; i++) {
            slides[i].style.display = "none";
        }

        slides[slideIndex-1].style.display = "block";
        
        }
    </script>
</body>
</html>