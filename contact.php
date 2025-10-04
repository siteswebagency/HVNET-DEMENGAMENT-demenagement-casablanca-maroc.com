<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Contactez la Société de Déménagement Casablanca pour un devis gratuit ou des informations sur nos services de déménagement professionnels">
    <meta name="keywords" content="contact déménageur Casablanca, devis déménagement, déménagement entreprise contact, déménagement professionnel Maroc">
    <title>Contact | Société de Déménagement Casablanca</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Contact Page Specific Styles */
        
        .contact-page-header {
            background-color: var(--primary-color);
            padding: 80px 0;
            text-align: center;
            color: var(--white);
        }
        
        .contact-page-header h1 {
            font-family: 'Montserrat', sans-serif;
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 15px;
        }
        
        .contact-page-header p {
            font-size: 18px;
            max-width: 700px;
            margin: 0 auto;
        }
        
        .contact-section {
            padding: 80px 0;
        }
        
        .contact-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
        }
        
        .contact-info-wrapper {
            background-color: var(--light-color);
            padding: 30px;
            border-radius: 8px;
        }
        
        .contact-info-wrapper h2 {
            font-family: 'Montserrat', sans-serif;
            font-size: 28px;
            margin-bottom: 20px;
            color: var(--primary-color);
        }
        
        .contact-info-item {
            display: flex;
            margin-bottom: 20px;
        }
        
        .contact-info-icon {
            width: 50px;
            height: 50px;
            min-width: 50px;
            background-color: var(--white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
        }
        
        .contact-info-icon i {
            font-size: 20px;
            color: var(--primary-color);
        }
        
        .contact-info-text h3 {
            font-family: 'Montserrat', sans-serif;
            font-size: 18px;
            margin-bottom: 5px;
            color: var(--primary-color);
        }
        
        .working-hours {
            margin-top: 30px;
        }
        
        .working-hours h3 {
            font-family: 'Montserrat', sans-serif;
            font-size: 20px;
            margin-bottom: 15px;
            color: var(--primary-color);
        }
        
        .working-hours p {
            margin-bottom: 5px;
        }
        
        .contact-form-wrapper {
            background-color: var(--white);
            border-radius: 8px;
            padding: 30px;
            box-shadow: var(--shadow);
        }
        
        .contact-form-wrapper h2 {
            font-family: 'Montserrat', sans-serif;
            font-size: 28px;
            margin-bottom: 20px;
            color: var(--primary-color);
            position: relative;
            padding-bottom: 10px;
        }
        
        .contact-form-wrapper h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 3px;
            background-color: var(--primary-color);
        }
        
        
        
        .map-section {
            padding: 0 0 80px;
        }
        
        .map-container {
            height: 450px;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: var(--shadow);
        }
        
        .map-container iframe {
            width: 100%;
            height: 100%;
            border: none;
        }
        
        @media (max-width: 992px) {
            .contact-container {
                grid-template-columns: 1fr;
            }
            .contact-form-wrapper {
                order: -1;
            }
        }
        
        @media (max-width: 768px) {
            .contact-page-header {
                padding: 60px 0;
            }
            .contact-page-header h1 {
                font-size: 32px;
            }
            .form-row {
                grid-template-columns: 1fr;
                gap: 10px;
            }
        }
    </style>
        <style>
                  /* Container du reCAPTCHA */
                  .g-recaptcha {
                width: 100%; /* Laisse le reCAPTCHA occuper toute la largeur disponible */
                max-width: 400px; /* Limite la largeur maximale du widget */
                margin: 0 auto; /* Centre le widget horizontalement */
            }

            /* Erreur reCAPTCHA */
            #recaptchaError {
                text-align: center; /* Centrer le texte d'erreur */
                font-size: 14px; /* Taille de police de l'erreur */
                margin-top: 10px; /* Espace entre le reCAPTCHA et le message d'erreur */
            }

            /* Responsive : petite taille d'écran (mobile) */
            @media (max-width: 480px) {
                .g-recaptcha {
                    transform: scale(0.85); /* Réduit la taille du reCAPTCHA pour les petits écrans */
                    transform-origin: 0 0; /* Centre l'échelle à partir du coin supérieur gauche */
                }
            }

            /* Responsive : tablettes (écrans moyens) */
            @media (max-width: 768px) {
                .g-recaptcha {
                    transform: scale(0.9); /* Réduit la taille du reCAPTCHA pour les tablettes */
                    transform-origin: 0 0;
                }
            }

            /* Responsive : écrans plus larges */
            @media (min-width: 1024px) {
                .g-recaptcha {
                    max-width: 500px; /* Si l'écran est large, on augmente la largeur maximale */
                }
            }

        </style>
</head>

<body>
    <!-- Header Section -->
    <header class="header">
        <div class="container">
            <div class="logo">
                <a href="http://demenagement-casablanca-maroc.com">
                    <img src="images/logo.png" alt="Société de Déménagement Casablanca" class="logo-img">
                </a>
            </div>
            <div class="nav-toggle" id="navToggle">
                <span></span>
                <span></span>
                <span></span>
            </div>
            <nav class="navbar">
                <ul class="nav-menu">
                    <li class="nav-item"><a href="http://demenagement-casablanca-maroc.com" class="nav-link">Accueil</a></li>
                    <li class="nav-item dropdown">
                        <a href="#" class="nav-link">Services  <i class="fas fa-chevron-down"></i></a>
                        <ul class="dropdown-menu">
                            <li><a href="societe-demenagement-casablanca.html">Déménagement clé en main</a></li>
                            <li><a href="societe-amenagement-casablanca.html">Aménagement de maison</a></li>
                            <li><a href="societe-emballage-casablanca.html">Emballage et déballage</a></li>
                            <li><a href="societe-location-casablanca.html">Location de camions</a></li>
                            <li><a href="societe-montage-casablanca.html">Démontage et montage de meubles</a></li>
                            <li><a href="societe-garde-meubles-casablanca.html">Garde-meubles</a></li>
                            <li><a href="societe-monte-meubles-casablanca.html">Monte-meubles</a></li>
                            <li><a href="societe-entreposage-casablanca.html">Entreposage</a></li>
                        </ul>
                    </li>
                    <li class="nav-item"><a href="a-propos.html" class="nav-link">À propos</a></li>
                    <li class="nav-item active"><a href="contact.php" class="nav-link">Contact</a></li>
                </ul>
            </nav>
            <div class="contact-buttons">
                <a href="tel:+212522000000" class="btn-phone"><i class="fas fa-phone"></i></a>
                <a href="https://wa.me/212600000000" class="btn-whatsapp"><i class="fab fa-whatsapp"></i></a>
                <a href="contact.php" class="btn-contact"><i class="fas fa-envelope"></i></a>
            </div>
        </div>
    </header>

    <!-- Contact Page Header -->
    <section class="contact-page-header">
        <div class="container">
            <h1>Contactez-Nous</h1>
            <p>Notre équipe est à votre disposition pour répondre à toutes vos questions et vous accompagner dans votre projet de déménagement</p>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-section">
        <div class="container">
            <div class="contact-container">
                <div class="contact-info-wrapper">
                    <h2>Nos Coordonnées</h2>

                    <div class="contact-info-item">
                        <div class="contact-info-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="contact-info-text">
                            <h3>Adresse</h3>
                            <p>123 Boulevard Mohammed V, Casablanca, Maroc</p>
                        </div>
                    </div>

                    <div class="contact-info-item">
                        <div class="contact-info-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="contact-info-text">
                            <h3>Téléphone</h3>
                            <p><a href="tel:+212522000000">+212 522 00 00 00</a></p>
                            <p><a href="tel:+212600000000">+212 600 00 00 00</a></p>
                        </div>
                    </div>

                    <div class="contact-info-item">
                        <div class="contact-info-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="contact-info-text">
                            <h3>Email</h3>
                            <p><a href="mailto:contact@demenagement-casablanca.ma">contact@demenagement-casablanca.ma</a></p>
                        </div>
                    </div>

                    <div class="working-hours">
                        <h3>Horaires d'ouverture</h3>
                        <p><strong>Lundi - Vendredi:</strong> 8h00 - 18h00</p>
                        <p><strong>Samedi:</strong> 9h00 - 15h00</p>
                        <p><strong>Dimanche:</strong> Fermé</p>
                    </div>

                    <div class="social-media" style="margin-top: 30px;">
                        <h3>Suivez-nous</h3>
                        <div class="social-icons" style="margin-top: 15px;">
                            <a href="#" style="margin-right: 15px;"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" style="margin-right: 15px;"><i class="fab fa-instagram"></i></a>
                            <a href="#" style="margin-right: 15px;"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                </div>

                <div class="contact-form-wrapper">
                    <h2 id="devis">Demande de Devis</h2>
                               <?php
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $recaptchaResponse = $_POST['g-recaptcha-response'];
                $secretKey = '6LdfMt0rAAAAADxXV7EXS3gGVZMACMCoLnPn3pVn'; // Remplacez par votre clé secrète

                $url = 'https://www.google.com/recaptcha/api/siteverify';
                $data = [
                    'secret' => $secretKey,
                    'response' => $recaptchaResponse,
                    'remoteip' => $_SERVER['REMOTE_ADDR']
                ];

                $options = [
                    'http' => [
                        'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
                        'method'  => 'POST',
                        'content' => http_build_query($data),
                    ]
                ];
                $context  = stream_context_create($options);
              $response = file_get_contents($url, false, $context);
              $result = json_decode($response);

              if ($result->success) {
              } else {
                  echo "Erreur : reCAPTCHA non validé.";
              }
          }
      ?>
                    <form id="myForm" method="POST">
    <?php
    $servername = 'localhost';
    $username = 'nettoyagecasabla_winbest_surveillance';
    $password = 'azerty@123';
    $dbname = 'nettoyagecasabla_winbest_surveillance';


    $conn = mysqli_connect($servername, $username, $password, $dbname);
    if (!$conn) {
        die('Connection failed: ' . mysqli_connect_error());
    }
    $sqls = '';

    $Name = null;
    $Ville = null;
    $vlVille = null;
    $Tel = null;
    $Email = null;
    $typ = null;
    $vltyp = null;
    $Subject1 = null;
    $vlSubject1 = null;
    $Subject2 = null;
    $vlSubject2 = null;
    $Subject3 = null;
    $Message = null;
    $a = null;
    $eml = null;
    $cntsendmail = null;
    $motex = null;
    $arobax = null;

    if (isset($_POST['senderName'])) {
        $Name = $_POST['senderName'];
    }

    if (isset($_POST['senderVille'])) {
        $Ville = $_POST['senderVille'];
    }

    if (isset($_POST['senderTel'])) {
        $Tel = $_POST['senderTel'];
    }

    if (isset($_POST['senderEmail'])) {
        $Email = $_POST['senderEmail'];
    }

    if (isset($_POST['ProOrPar'])) {
        $typ = $_POST['ProOrPar'];
    }

    if (isset($_POST['messageSubject1'])) {
        $Subject1 = $_POST['messageSubject1'];
    }

    if (isset($_POST['messageSubject2'])) {
        $Subject2 = $_POST['messageSubject2'];
    }

    if (isset($_POST['messageSubject3'])) {
        $Subject3 = $_POST['messageSubject3'];
    }

    if (isset($_POST['senderMessage'])) {
        $Message = $_POST['senderMessage'];
    }
    ?>
            <div id="contactFormHolder">
                <div class="inputAndLabelCon">
                    <label for="">Nom/Prenom <span class="necessary">*</span></label><br>
                    <input type="text" name="senderName" placeholder="Nom" required="">
                </div>
                <div class="inputAndLabelCon">
                    <label for="">Ville <span class="necessary">*</span></label><br>
                    <select name="senderVille" id="vll" required="">
                        <option value='' disabled selected hidden>Choisi la Ville</option>
                        <?php
                        $query =
                            'SELECT distinct id,libVille from ville order by libVille asc';
                        $results = mysqli_query($conn, $query);
                        while ($rows = mysqli_fetch_assoc(@$results)) { ?>
                        <option value="<?php echo $rows[
                            'id'
                        ]; ?>"> <?php echo $rows['libVille']; ?> </option>
                        <?php }
                        ?>
                    </select>
                </div>
                <div class="inputAndLabelCon">
                    <label for="">Tél <span class="necessary">*</span></label><br>
                    <input type="tel" name="senderTel" placeholder="Tél" maxlength="10" onkeypress="return onlyNumberKey(event)" required="">
                </div>
                <div class="inputAndLabelCon">
                    <label for="">Email <span class="necessary">*</span></label><br>
                    <input type="text" name="senderEmail" placeholder="Email" required="">
                </div>

                <div class="inputAndLabelCon" id="rt">
                    <label>Type de local<span class="necessary">*</span></label><br>
                    <select name="ProOrPar" id="TypeLocal" required="">
                        <option value='' disabled selected hidden>Choisi le type de local</option>
                        <?php
                        $query =
                            'SELECT distinct id,LibtypeLocal FROM typelocal';
                        $results = mysqli_query($conn, $query);
                        while ($rows = mysqli_fetch_assoc(@$results)) { ?>
                        <option value="<?php echo $rows[
                            'id'
                        ]; ?>"> <?php echo $rows['LibtypeLocal']; ?> </option> 
                        <?php }
                        ?>
                    </select>
                </div>

                <div class="inputAndLabelCon" id="Part">
                    <label for="">Sujet <span class="necessary">*</span></label><br>
                    <select name="messageSubject1" id="pr">
                        <option value='' disabled selected hidden>Choisi le Sujet</option>
                        <?php
                        $query =
                            "SELECT distinct id,libelle FROM sujet where typ='Particulier'";
                        $results = mysqli_query($conn, $query);
                        while ($rows = mysqli_fetch_assoc(@$results)) { ?>
                        <option value="<?php echo $rows[
                            'id'
                        ]; ?>"> <?php echo $rows['libelle']; ?> </option>
                        <?php }
                        ?>
                    </select>
                </div>

                <div class="inputAndLabelCon" id="Prof">
                    <label for="">Sujet <span class="necessary">*</span></label><br>
                    <select name="messageSubject2" id="pf">
                        <option value='' disabled selected hidden>Choisi le Sujet</option>
                        <?php
                        $query =
                            "SELECT distinct id,libelle FROM sujet where typ='Professionnel'";
                        $results = mysqli_query($conn, $query);
                        while ($rows = mysqli_fetch_assoc(@$results)) { ?>
                        <option value="<?php echo $rows[
                            'id'
                        ]; ?>"> <?php echo $rows['libelle']; ?> </option>
                        <?php }
                        ?>
                    </select>
                </div>

                <div class="inputAndLabelCon" id="atre">
                    <label for="">Autre <span class="necessary">*</span></label><br>
                    <input type="text" name="messageSubject3" id="atr" placeholder="Autre">
                </div>


<script>
$(document).ready(function(){ $("#Part").hide();$("#Prof").hide();$("#atre").hide();});
</script>

<script>
    let sltplc = document.querySelector('#TypeLocal');
    sltplc.addEventListener('change',function(){

        if (this.value =='2'){
            $("#Prof").show();
            $("#atre").hide();
            $('#atr').val('');
            $("#Part").hide();
            $("#pr")[0].selectedIndex = 0;

            let slpf = document.querySelector("#pf");
            slpf.addEventListener('change',function(){
            if (this.value ==10){
                $("#atre").show();
            }
            else {
                $("#atre").hide();
                $('#atr').val('');
            }
            });
        }
        else 
            if (this.value =='1'){
                $("#Part").show();
                $("#atre").hide();
                $('#atr').val('');
                $("#Prof").hide();
                $("#pf")[0].selectedIndex = 0;

                let slpr = document.querySelector("#pr");
                slpr.addEventListener('change',function(){
                if (this.value ==5){
                    $("#atre").show();
                }
                else {
                    $("#atre").hide();
                    $('#atr').val('');
                    }
                });
            }
    });
</script>

                <div class="inputAndLabelCon" id="messageTxt">
                    <label for="">Message <span class="necessary">*</span></label><br>
                    <textarea type="text" name="senderMessage" placeholder="Message" required=""></textarea><br><br>

</div>

<div>
                      <div class="g-recaptcha" data-sitekey="6LdfMt0rAAAAADL41btZuri1ICOpElQvQeOw4dmR" required=""></div>
                      <div id="recaptchaError" style="color: red; display: none;">Veuillez cocher le reCAPTCHA pour continuer.</div>
              </div>

<button id="sendMessageBtn"type="submit"  name="sendEmailSubBtn">ENVOYER</button>

<?php
if (isset($_POST['sendEmailSubBtn'])) {
    $eml = test_input($_POST['senderEmail']);
    $motex = 'http';
    $arobax = '@';
    if ($Subject1 != '' && $Subject1 != '5') {
        $query = "SELECT libelle FROM sujet where id='$Subject1'";
        $results = mysqli_query($conn, $query);
        while ($rows = mysqli_fetch_assoc(@$results)) {
            $vlSubject1 = $rows['libelle'];
        }
        $a = $vlSubject1;
    } elseif ($Subject1 == '5') {
        $a = $Subject3;
    }

    if ($Subject2 != '' && $Subject2 != '10') {
        $query = "SELECT libelle FROM sujet where id='$Subject2'";
        $results = mysqli_query($conn, $query);
        while ($rows = mysqli_fetch_assoc(@$results)) {
            $vlSubject2 = $rows['libelle'];
        }
        $a = $vlSubject2;
    } elseif ($Subject2 == '10') {
        $a = $Subject3;
    }

    if (
        !empty($_POST['senderName']) &&
        !empty($_POST['senderVille']) &&
        !empty($_POST['senderTel']) &&
        !empty($_POST['senderEmail']) &&
        !empty($_POST['ProOrPar']) &&
        !empty($_POST['senderMessage']) &&
        $a != '' &&
        filter_var($eml, FILTER_VALIDATE_EMAIL) &&
        preg_match('/^[0-9]{10}/', $Tel) &&
        strpos($Message, $motex) === false &&
        strpos($Message, $arobax) === false
    ) {
        $sqls = "INSERT INTO contact(nomprenom,ville,Tel,email,typlocal,sujet,messag) VALUES ('$Name','$Ville','$Tel','$Email','$typ','$a','$Message')";
        if (mysqli_query($conn, $sqls)) {
            $query = "SELECT libVille from ville where id='$Ville'";
            $results = mysqli_query($conn, $query);
            while ($rows = mysqli_fetch_assoc(@$results)) {
                $vlVille = $rows['libVille'];
            }
            $query = "SELECT LibtypeLocal FROM typelocal where id='$typ'";
            $results = mysqli_query($conn, $query);
            while ($rows = mysqli_fetch_assoc(@$results)) {
                $vltyp = $rows['LibtypeLocal'];
            }
            /***************send email**********************/
            $to = 'admin@nettoyage-casablanca-maroc.com';
            $subject = 'DEMANDE DE CONTACT WINBEST SURVEILLANCE';
            $headers = 'From: WINBEST Surveillance';
            $cntsendmail = "
                                    Name          : $Name
                                    Ville         : $vlVille
                                    Tel           : $Tel
                                    Email         : $Email
                                    type de local : $vltyp
                                    Sujet         : $a
                                    Message       : $Message
                                ";
            mail($to, $subject, $cntsendmail, $headers);
            /***************send email*********************/
            echo '<script>swal("Message envoyé avec succès!", "votre message a été bien envoyer, notre service concerné prendra en contact selon votre disponibilité!", "success");</script>';
        } else {
            echo '<script>swal("Message envoyé échoue!", "Votre message non envoyer, veillez remplir tout les champs!", "error");</script>';
        }
        mysqli_close($conn);
    } else {
        echo '<script>swal("Message envoyé échoue!", "Votre message non envoyerveillez remplir tout les champs!", "error");</script>';
    }
}
function test_input($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
?>

<br/>
<br/>
</div>
</form>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="map-section">
        <div class="container">
            <div class="map-container">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d106376.72691552428!2d-7.6494927340970865!3d33.57240323277823!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xda7cd4778aa113b%3A0xb06c1d84f310fd3!2sCasablanca!5e0!3m2!1sen!2sma!4v1626889830152!5m2!1sen!2sma"
                    allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-logo">
                    <a href="http://demenagement-casablanca-maroc.com">
                        <img src="images/logo-footer.png" alt="Société de Déménagement Casablanca" class="footer-img-logo">
                    </a>
                    <p>Votre partenaire de confiance pour un déménagement réussi</p>
                </div>
                <div class="footer-links">
                    <h3>Liens Rapides</h3>
                    <ul>
                        <li><a href="http://demenagement-casablanca-maroc.com">Accueil</a></li>
                        <li><a href="societe-demenagement-casablanca.html">Services</a></li>
                        <li><a href="a-propos.html">À propos</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-services">
                    <h3>Nos Services</h3>
                    <ul>
                        <li><a href="societe-demenagement-casablanca.html">Déménagement clé en main</a></li>
                        <li><a href="societe-emballage-casablanca.html">Emballage et déballage</a></li>
                        <li><a href="societe-montage-casablanca.html">Montage de meubles</a></li>
                        <li><a href="societe-garde-meubles-casablanca.html">Garde-meubles</a></li>
                        <li><a href="societe-monte-meubles-casablanca.html">Monte-meubles</a></li>
                        <li><a href="societe-location-casablanca.html">Location de camions</a></li>
                        <li><a href="societe-amenagement-casablanca.html">Aménagement de maison</a></li>
                        <li><a href="societe-entreposage-casablanca.html">Entreposage</a></li>
                    </ul>
                </div>
                <div class="footer-social">
                    <h3>Suivez-nous</h3>
                    <div class="social-icons">
                        <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 Société de Déménagement Casablanca. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <script src="js/script.js"></script>
    <script>
        // Contact form validation and dynamic fields
        document.addEventListener('DOMContentLoaded', function() {
            const contactForm = document.querySelector('.contact-form');
            const serviceSelect = document.getElementById('service');
            const dynamicFields = document.getElementById('dynamic-fields');

            // Function to generate fields based on selected service
            function generateDynamicFields(service) {
                let fieldsHTML = '';

                // Common fields for most services
                const commonDateField = `
                    <div class="form-group">
                        <label for="service_date">Date souhaitée</label>
                        <input type="date" id="service_date" name="service_date">
                    </div>
                `;

                // Service-specific fields
                switch (service) {
                    case 'demenagement':
                        fieldsHTML = `
                            <div class="form-group">
                                <label for="move_date">Date prévue du déménagement</label>
                                <input type="date" id="move_date" name="move_date">
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="from_address">Adresse de départ</label>
                                    <input type="text" id="from_address" name="from_address">
                                </div>
                                <div class="form-group">
                                    <label for="to_address">Adresse d'arrivée</label>
                                    <input type="text" id="to_address" name="to_address">
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="property_type">Type de logement</label>
                                    <select id="property_type" name="property_type">
                                        <option value="">Sélectionnez</option>
                                        <option value="appartement">Appartement</option>
                                        <option value="maison">Maison</option>
                                        <option value="bureau">Bureau</option>
                                        <option value="commerce">Commerce</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="rooms">Nombre de pièces</label>
                                    <input type="number" id="rooms" name="rooms" min="1" max="20">
                                </div>
                            </div>
                        `;
                        break;

                    case 'amenagement':
                        fieldsHTML = `
                            ${commonDateField}
                            <div class="form-group">
                                <label for="property_address">Adresse du logement</label>
                                <input type="text" id="property_address" name="property_address">
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="property_type">Type de logement</label>
                                    <select id="property_type" name="property_type">
                                        <option value="">Sélectionnez</option>
                                        <option value="appartement">Appartement</option>
                                        <option value="maison">Maison</option>
                                        <option value="bureau">Bureau</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="property_area">Surface (m²)</label>
                                    <input type="number" id="property_area" name="property_area">
                                </div>
                            </div>
                        `;
                        break;

                    case 'emballage':
                        fieldsHTML = `
                            ${commonDateField}
                            <div class="form-group">
                                <label for="service_address">Adresse du service</label>
                                <input type="text" id="service_address" name="service_address">
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="volume_estimate">Volume estimé (m³)</label>
                                    <input type="number" id="volume_estimate" name="volume_estimate">
                                </div>
                                <div class="form-group">
                                    <label for="service_type">Type de service</label>
                                    <select id="service_type" name="service_type">
                                        <option value="">Sélectionnez</option>
                                        <option value="emballage">Emballage uniquement</option>
                                        <option value="deballage">Déballage uniquement</option>
                                        <option value="both">Emballage et déballage</option>
                                    </select>
                                </div>
                            </div>
                        `;
                        break;

                    case 'location':
                        fieldsHTML = `
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="rental_start">Date de début</label>
                                    <input type="date" id="rental_start" name="rental_start">
                                </div>
                                <div class="form-group">
                                    <label for="rental_end">Date de fin</label>
                                    <input type="date" id="rental_end" name="rental_end">
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="vehicle_type">Type de véhicule</label>
                                    <select id="vehicle_type" name="vehicle_type">
                                        <option value="">Sélectionnez</option>
                                        <option value="petit">Petit camion (3-5m³)</option>
                                        <option value="moyen">Camion moyen (8-12m³)</option>
                                        <option value="grand">Grand camion (20-30m³)</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="with_driver">Avec chauffeur</label>
                                    <select id="with_driver" name="with_driver">
                                        <option value="non">Non</option>
                                        <option value="oui">Oui</option>
                                    </select>
                                </div>
                            </div>
                        `;
                        break;

                    case 'montage':
                        fieldsHTML = `
                            ${commonDateField}
                            <div class="form-group">
                                <label for="service_address">Adresse du service</label>
                                <input type="text" id="service_address" name="service_address">
                            </div>
                            <div class="form-group">
                                <label for="furniture_list">Liste des meubles à monter/démonter</label>
                                <textarea id="furniture_list" name="furniture_list" rows="3" placeholder="Ex: 1 lit, 2 armoires, 1 table à manger..."></textarea>
                            </div>
                        `;
                        break;

                    case 'garde':
                        fieldsHTML = `
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="storage_start">Date de début</label>
                                    <input type="date" id="storage_start" name="storage_start">
                                </div>
                                <div class="form-group">
                                    <label for="storage_duration">Durée estimée</label>
                                    <select id="storage_duration" name="storage_duration">
                                        <option value="">Sélectionnez</option>
                                        <option value="1mois">1 mois</option>
                                        <option value="3mois">3 mois</option>
                                        <option value="6mois">6 mois</option>
                                        <option value="1an">1 an ou plus</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="storage_volume">Volume estimé (m³)</label>
                                <input type="number" id="storage_volume" name="storage_volume">
                            </div>
                        `;
                        break;

                    case 'entreposage':
                        fieldsHTML = `
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="entreposage_start">Date de début</label>
                                    <input type="date" id="entreposage_start" name="entreposage_start">
                                </div>
                                <div class="form-group">
                                    <label for="entreposage_duration">Durée du contrat</label>
                                    <select id="entreposage_duration" name="entreposage_duration">
                                        <option value="">Sélectionnez</option>
                                        <option value="3mois">3 mois</option>
                                        <option value="6mois">6 mois</option>
                                        <option value="1an">1 an</option>
                                        <option value="long">Long terme (plus d'un an)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="entreposage_space">Surface estimée (m²)</label>
                                    <input type="number" id="entreposage_space" name="entreposage_space">
                                </div>
                                <div class="form-group">
                                    <label for="entreposage_type">Type de marchandise</label>
                                    <select id="entreposage_type" name="entreposage_type">
                                        <option value="">Sélectionnez</option>
                                        <option value="retail">Produits de détail</option>
                                        <option value="equipment">Équipements professionnels</option>
                                        <option value="archive">Archives et documents</option>
                                        <option value="furniture">Mobilier commercial</option>
                                        <option value="seasonal">Stocks saisonniers</option>
                                        <option value="other">Autre</option>
                                    </select>
                                </div>
                            </div>
                        `;
                        break;
                    case 'monte':
                        fieldsHTML = `
                            ${commonDateField}
                            <div class="form-group">
                                <label for="service_address">Adresse du service</label>
                                <input type="text" id="service_address" name="service_address">
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="floor">Étage</label>
                                    <input type="number" id="floor" name="floor" min="1">
                                </div>
                                <div class="form-group">
                                    <label for="has_elevator">Présence d'ascenseur</label>
                                    <select id="has_elevator" name="has_elevator">
                                        <option value="non">Non</option>
                                        <option value="oui">Oui</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="items_list">Objets à monter</label>
                                <textarea id="items_list" name="items_list" rows="3" placeholder="Ex: réfrigérateur, canapé, armoire..."></textarea>
                            </div>
                        `;
                        break;

                    default:
                        // Aucun service sélectionné ou autre cas
                        fieldsHTML = `
                            <div class="form-group">
                                <label for="preferred_date">Date préférée</label>
                                <input type="date" id="preferred_date" name="preferred_date">
                            </div>
                            <div class="form-group">
                                <label for="service_address">Adresse</label>
                                <input type="text" id="service_address" name="service_address">
                            </div>
                        `;
                }

                dynamicFields.innerHTML = fieldsHTML;
            }

            // Initialize with empty fields
            generateDynamicFields('');

            // Update fields when service changes
            serviceSelect.addEventListener('change', function() {
                generateDynamicFields(this.value);
            });

            // Form validation
            contactForm.addEventListener('submit', function(e) {
                e.preventDefault();

                // Basic validation
                const name = document.getElementById('name').value;
                const email = document.getElementById('email').value;
                const phone = document.getElementById('phone').value;
                const message = document.getElementById('message').value;

                if (name && email && phone && message) {
                    // Here would go the actual form submission code
                    // For now, we'll just show an alert
                    alert('Merci pour votre demande ! Nous vous contacterons dans les plus brefs délais.');
                    contactForm.reset();
                    generateDynamicFields(''); // Reset dynamic fields
                } else {
                    alert('Veuillez remplir tous les champs obligatoires.');
                }
            });
        });
    </script>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>


<script>
document.getElementById('myForm').addEventListener('submit', function (event) {
    const recaptchaResponse = grecaptcha.getResponse();
    const errorDiv = document.getElementById('recaptchaError');

    if (!recaptchaResponse) {
        event.preventDefault();
        errorDiv.style.display = 'block'; // Affiche le message d'erreur
    } else {
        errorDiv.style.display = 'none'; // Cache le message d'erreur si tout est OK
    }
});
</script>
</body>

</html>