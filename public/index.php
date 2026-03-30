<?php
$pdo = new PDO("sqlite:../database/db.sqlite");
$stmt = $pdo->prepare("SELECT * FROM champignon");
$stmt->execute();
$collection = '';
$collection .= '<section class="collection">';
while (($enr = $stmt->fetch()) !== false) {
    $collection .= '<article class="carte">';
    $collection .= '<h3><a href="fiche.php?id='.$enr['id'].'">'.$enr['nom_latin'].'</a></h3>';
    $collection .= '<p>Toxique – Automne</p>';
    $collection .= '<img src="'.$enr['image_url'].'">';

    $collection .= '<a href="fiche.html">Voir la fiche</a>';
    $collection .= '</article>';
}
$collection .= '</section>';

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>MycoBase – Collection</title>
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
        </ul>
    </nav>
</header>

<main>

<section class="hero">
    <h1>Collection de champignons</h1>
    <p>Explorez notre base de données mycologique.</p>
</section>

<?php echo $collection; ?>
<!-- <section class="collection">
    <article class="carte">
        <h3>Amanita muscaria</h3>
        <p>Toxique – Automne</p>
        <a href="fiche.html">Voir la fiche</a>
    </article>

    <article class="carte">
        <h3>Boletus edulis</h3>
        <p>Comestible – Été</p>
        <a href="#">Voir la fiche</a>
    </article>

    <article class="carte">
        <h3>Morchella esculenta</h3>
        <p>Comestible – Printemps</p>
        <a href="#">Voir la fiche</a>
    </article>
</section> -->

</main>

<footer>
    <p>© 2026 MycoBase – Collection mycologique</p>
</footer>

</body>
</html>
