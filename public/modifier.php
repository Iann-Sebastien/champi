<?php

if (isset($_POST['modifier'])) {
    // Traitement
    $id = $_POST['id'];
    $nom_latin = $_POST['nom_latin'];
    $nom_commun = $_POST['nom_commun'];
    $comestible = $_POST['comestible'];
    $saison = $_POST['saison'];
    $taille = $_POST['taille'];
    // $image_url = $_POST['image_url'];
    $description = $_POST['description'];
    // Valider
    // Traitement
    // Sauvegarde
    $pdo = new PDO("sqlite:../database/db.sqlite");
    $SQL = "UPDATE champignon SET";
    $SQL .= " nom_latin=:nom_latin,";
    $SQL .= " nom_commun=:nom_commun,";
    $SQL .= " comestible=:comestible,";
    $SQL .= " saison=:saison,";
    $SQL .= " taille=:taille,";
    $SQL .= " image_url=:image_url,";
    $SQL .= " description=:description";
    $SQL .= " WHERE id=:id";
    $stmt = $pdo->prepare($SQL);
    if (isset($_FILES['image_url'])) {
        $image_url = "img/".$_FILES['image_url']['name'];
        move_uploaded_file(
            $_FILES['image_url']['tmp_name'],
            __DIR__."/".$image_url
        );
    }
    $stmt->bindParam(":nom_latin", $nom_latin);
    $stmt->bindParam(":nom_commun", $nom_commun);
    $stmt->bindParam(":comestible", $comestible);
    $stmt->bindParam(":saison", $saison);
    $stmt->bindParam(":taille", $taille);
    $stmt->bindParam(":image_url", $image_url);
    $stmt->bindParam(":description", $description);
    $stmt->bindParam(":id", $id);
    $stmt->execute();
    // header("location:fiche.php?id=".$id);
    exit;
    }
    
if (!isset($_GET['id'])) {
    header("location:index.php");
    die;
}
$id = $_GET['id'];
$bd = "../database/db.sqlite";
$pdo = new PDO("sqlite:" . $bd);
$stmt = $pdo->prepare("SELECT * FROM champignon WHERE id=:id");
$stmt->execute([':id' => $id]);
$enr = $stmt->fetch();

function html_form($enr)
{
    $resultat = '';
    $resultat .= '<form action="" method="post" enctype="multipart/form-data">';
    $resultat .= html_form_nom_latin($enr['nom_latin']);
    $resultat .= html_form_nom_commun($enr['nom_commun']);
    $resultat .= html_form_comestible($enr['comestible']);
    $resultat .= html_form_saison($enr['saison']);
    $resultat .= html_form_taille($enr['taille']);
    $resultat .= html_form_image($enr['image_url']);
    $resultat .= html_form_description($enr['description']);

    $resultat .= '<input type="hidden" name="id" value="' . $enr['id'] . '">';
    $resultat .= '<input type="hidden" name="modifier">';
    $resultat .= '<input type="submit" value="Enregistrer">';
    $resultat .= '</form>';
    return $resultat;
}
function html_form_nom_latin($nom_latin)
{
    $resultat = '';
    $resultat .= '<label>Nom scientifique';
    $resultat .= '<input type="text" name="nom_latin" value="' . $nom_latin . '">';
    $resultat .= '</label>';
    return $resultat;
}
function html_form_nom_commun($nom_commun)
{
    $resultat = '';
    $resultat .= '<label>Nom commun';
    $resultat .= '<input type="text" name="nom_commun" value="Amanite tue-mouches">';
    $resultat .= '</label>';
    return $resultat;
}
function html_form_comestible($comestible)
{
    $resultat = '';
    $resultat .= '<fieldset>';
    $resultat .= '<legend>Comestible</legend>';
    $resultat .= '<label><input type="radio" name="comestible"> Oui</label>';
    $resultat .= '<label><input type="radio" name="comestible" checked> Non</label>';
    $resultat .= '</fieldset>';
    return $resultat;
}
function html_form_saison($saison)
{
    $resultat = '';
    $resultat .= '<label>Saison';
    $resultat .= '<select name="saison">';
    $resultat .= '<option>Printemps</option>';
    $resultat .= '<option>Été</option>';
    $resultat .= '<option selected>Automne</option>';
    $resultat .= '<option>Hiver</option>';
    $resultat .= '</select>';
    $resultat .= '</label>';
    return $resultat;
}
function html_form_taille($taille)
{
    $resultat = '';
    $resultat .= '<label>Taille moyenne (cm)';
    $resultat .= '<input type="number" name="taille" value="15">';
    $resultat .= '</label>';
    return $resultat;
}
function html_form_image($image_url)
{
    $resultat = '';
    $resultat .= '<label>Photo';
    $resultat .= '<input type="file" name="image_url" accept="image/*">';
    $resultat .= '</label>';
    return $resultat;
}
function html_form_description($description)
{
    $resultat = '';
    $resultat .= '<label>Description';
    $resultat .= '<textarea rows="4" name="description">Chapeau rouge vif avec verrues blanches caractéristiques.</textarea>';
    $resultat .= '</label>';
    return $resultat;
}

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
            </ul>
        </nav>
    </header>

    <main>

        <section class="formulaire">
            <h2>Modifier la fiche</h2>
            <?php echo html_form($enr); ?>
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