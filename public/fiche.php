<?php
session_save_path("./session");
session_start();
$estLogue = isset($_SESSION["estLogue"]) && $_SESSION["estLogue"] == true;
if($estLogue == false)
{
    header('location:login.php');
    die;

}

if (!isset($_GET['id'])) {
    header("location:index.php");
    die;
}
$id = $_GET['id'];
$bd = "../database/db.sqlite";
$pdo = new PDO("sqlite:".$bd);
$stmt = $pdo->prepare("SELECT * FROM champignon WHERE id=:id");
$stmt->execute([':id' => $id]);
$bolet = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>MycoBase – Amanita muscaria</title>
    <link rel="stylesheet" href="styles.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

<header>
    <div class="logo">🍄 MycoBase</div>
    <nav>
        <ul>
            <li><a href="index.html">Accueil</a></li>
            <li><a href="#">Espèces</a></li>
            <li><a href="#">Galerie</a></li>
            <li><a href="#">Contact</a></li>
            <li><a href="login.php?logout">Quitter</a></li>
        </ul>
    </nav>
</header>

<main>

<section class="fiche">
    <h1><?php echo $bolet['nom_latin']; ?></h1>
    <div class="grid">
        <div>
            <img src="amanita.jpg" alt="Amanita muscaria">
        </div>
        <div>
            <h2>Fiche signalétique</h2>
            <ul>
                <li><strong>Nom commun :</strong> Amanite tue-mouches</li>
                <li><strong>Famille :</strong> Amanitaceae</li>
                <li><strong>Comestible :</strong> Non</li>
                <li><strong>Habitat :</strong> Forêts boréales</li>
                <li><strong>Saison :</strong> Automne</li>
                <li><strong>Taille moyenne :</strong> 15 cm</li>
                <li><strong>Toxicité :</strong> Élevée</li>
                <li><strong>Description :</strong> Chapeau rouge vif avec verrues blanches caractéristiques.</li>
            </ul>
        </div>
    </div>
</section>

<section class="formulaire">
    <h2>Modifier la fiche</h2>
    <form>
        <label>Nom scientifique
            <input type="text" value="Amanita muscaria">
        </label>

        <label>Nom commun
            <input type="text" value="Amanite tue-mouches">
        </label>

        <fieldset>
            <legend>Comestible</legend>
            <label><input type="radio" name="comestible"> Oui</label>
            <label><input type="radio" name="comestible" checked> Non</label>
        </fieldset>

        <label>Saison
            <select>
                <option>Printemps</option>
                <option>Été</option>
                <option selected>Automne</option>
                <option>Hiver</option>
            </select>
        </label>

        <label>Taille moyenne (cm)
            <input type="number" value="15">
        </label>

        <label>Photo
            <input type="file" accept="image/*">
        </label>

        <label>Description
            <textarea rows="4">Chapeau rouge vif avec verrues blanches caractéristiques.</textarea>
        </label>

        <input type="submit" value="Enregistrer">
    </form>
</section>

<aside class="liste">
    <h2>Autres champignons</h2>
    <ul>
        <li><a href="#">Boletus edulis</a></li>
        <li><a href="#">Cantharellus cibarius</a></li>
        <li><a href="#">Morchella esculenta</a></li>
    </ul>
</aside>

</main>

<footer>
    <p>© 2026 MycoBase – Projet pédagogique</p>
</footer>

</body>
</html>
