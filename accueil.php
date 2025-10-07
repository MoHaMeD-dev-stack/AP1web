<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Small Business - Start Bootstrap Template</title>
    <!-- Favicon-->
    <link rel="stylesheet" href="./bootstrap.css">
    <link rel="stylesheet" href="./accueil.css">
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
    <!-- Core theme CSS (includes Bootstrap)-->
</head>

<body>
    <!-- Responsive navbar-->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container px-5">

            <a class="navbar-brand" href="#!">
                <?php

                require_once("_conf.php");
                include("_conf.php");

                if (isset($_POST['send_con'])) {
                    $login = $_POST['login'];
                    $motDePasse = $_POST['mot_de_passe'];

                    if ($connexion = mysqli_connect($serveur, $user, $pwd, $bdd)) {

                        $requete = "SELECT * FROM utilisateur WHERE login = '" . $login . "'";
                        $resultat = mysqli_query($connexion, $requete);
                        $donnees = mysqli_fetch_assoc($resultat);

                        if (!$donnees) {
                            echo 'Erreur : identifiants invalides.';
                            exit;
                        }

                        $motDePasseBDD = $donnees['motdepasse'];

                        $verification = password_verify($motDePasse, $motDePasseBDD);

                        if (!$verification) {
                            echo 'Identifiants invalides !';
                            exit;
                        }

                        session_start();

                        $_SESSION['num'] = $donnees['num'];
                        $_SESSION['nom'] = $donnees['nom'];
                        $_SESSION['prenom'] = $donnees['prenom'];
                        $_SESSION['tel'] = $donnees['tel'];
                        $_SESSION['login'] = $donnees['login'];
                        $_SESSION['motdepasse'] = $donnees['motdepasse'];
                        $_SESSION['type'] = $donnees['type'];
                        $_SESSION['email'] = $donnees['email'];
                        $_SESSION['dateNaissance'] = $donnees['dateNaissance'];
                        $_SESSION['class_id'] = $donnees['class_id'];


                        mysqli_close($connexion);
                    } else {
                        echo 'Erreur';
                        exit;
                    }
                } else {
                    echo 'Veuillez remplir tous les champs.';
                    exit;
                }

                ?>

                <body>

                    <a href="deconnexion.php" class="navbar-text text-white">Se déconnecter</a>
                    -
                    <?php if ($_SESSION['type'] == 0) : ?>
                        <span class="navbar-text text-white">Etudiant</span>


                    <?php endif ?>


                    <?php if ($_SESSION['type'] == 1) : ?>
                        <span class="navbar-text text-white">Professeur</span>
                    <?php endif ?>
                </body>
            </a>
            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent"
                aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="./accueil.php">Accueil</a>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="./compte_rendus.php">Compte Rendus</a></li>
                    <li class="nav-item"><a class="nav-link" href="./profil.php">Profil</a></li>

                </ul>
            </div>
        </div>
    </nav>
    <?php if ($_SESSION['type'] == 0) : ?>
        <main>
            <h1>Bienvenue</h1>
            <p>Ceci est la page d'accueil d'un étudiant.</p>
        </main>


    <?php endif ?>


    <?php if ($_SESSION['type'] == 1) : ?>
        <main>
            <h1>Bienvenue</h1>
            <p>Ceci est la page d'accueil d'un professeur.</p>

        </main>
    <?php endif ?>
</body>

</html>