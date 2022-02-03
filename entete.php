ardi
<header class="entete">
    <section class="header_top">
        <ul class="header_coordinate">
            <li>DR Congo, lubumbashi 7110501, Quartier/ Salama, Avenue/Wenge,  No 11</li>
            <li>+243990000320</li>
        </ul>
        <ul class="header_sm_logos">
            <li><a href="https://www.instagram.com/silence_fondation/"><img src="icônes/white insta.png" alt="logo Instagram" height="30px"></a></li>
            <li><a href="https://www.facebook.com/silence.fondation" ><img src="icônes/white fb.png" alt="logo Facebook" height="30px"></a></li>
            <li><img src="icônes/white twitter.png" alt="logo twitter" height="30px"></li>
            <li><img src="icônes/white whatsap.png" alt="logo whatsap" height="30px"></li>
        </ul>
    </section>
    <section class="header_bottom">
        <div class="header_logo">
            <figure class="brand_icon"><a href="index.php"><img src="logos/silence logo.png" alt="" height="60px"></a>
            </figure>
            <figure style="margin-left: 15px" class="word_mark">
                <a href="index.php"><img src="logos/silence word.png" alt="le logo de silence fondation" height="35px"></a>
            </figure>
        </div>
        <ul class="header_menu">
            <li><a href="apropos.php">Qui sommes-nous?</a></li>
            <li><a href="actions.php">Nos actions</a></li>
            <li><a href="forum.php">Des questions</a></li>
            <?php if (isset($_SESSION["silence_fondation"])) { 
                if ($_SESSION["silence_fondation"]["type_membre"] == "Administrateur") { ?>
                    <li><a href="board_admin.php?id_membre=<?=$_SESSION['silence_fondation']['id'] ?>&option=membres">Mon Compte</a></li>
                <?php } else { ?>
                    <li><a href="board.php?id_membre=<?=$_SESSION['silence_fondation']['id'] ?>&option=info">Mon Compte</a></li>
                <?php }
                ?>
            
            <?php } else { ?>
                <div class="down_options">
                    <a  class="dropdown_button">Agir</a>
                    <div class="dropdown" align="center">
                        <a href="adherer.php">Adhérer</a>
                        <a href="connexion.php">Se connecter</a>
                    </div>
                </div>
            <?php } ?>
            <a href="donner.php" class="button violet">Donner</a>
        </ul>
        <div class="header_hamburger" style="display: none;">
            <div class="hamburger_element"></div>
            <div class="hamburger_element"></div>
            <div class="hamburger_element"></div>
        </div>
    </section>
    
</header>
<ul id="phone_menu" class="close_menu">
    <li><a href="apropos.php">Qui sommes-nous?</a></li>
    <li><a href="actions.php">Nos actions</a></li>
    <li><a href="forum.php">Des questions</a></li>
    <?php if (isset($_SESSION["silence_fondation"])) { 
        if ($_SESSION["silence_fondation"]["type_membre"] == "Administrateur") { ?>
            <li><a href="board_admin.php?id_membre=<?=$_SESSION['silence_fondation']['id'] ?>&option=membres">Mon Compte</a></li>
        <?php } else { ?>
            <li><a href="board.php?id_membre=<?=$_SESSION['silence_fondation']['id'] ?>&option=info">Mon Compte</a></li>
        <?php }
        ?>
    
    <?php } else { ?>
        <li><a href="adherer.php">Adhérer</a></li>
        <li><a href="donner.php">Donner</a></li>
    <?php } ?>
    
    <li><a href="connexion.php">Se connecter</a></li>
</ul>
<script>
    const menu = document.querySelector("#phone_menu");
    document.querySelector(".header_hamburger").addEventListener("click", function () {
        if (menu.classList.contains("open_menu")) {
            menu.classList.remove("open_menu");
            menu.classList.add("close_menu");

            document.querySelectorAll(".hamburger_element").forEach(element => {
                element.style.backgroundColor = "#947695";
            });
        } else {
            menu.classList.remove("close_menu");
            menu.classList.add("open_menu");

            document.querySelectorAll(".hamburger_element").forEach(element => {
                element.style.backgroundColor = "#FB6362";
            });
        }
    });
</script>
