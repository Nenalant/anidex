<?php
require 'db.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    die("Vous devez être <a href='login.php'>connecté</a> pour ajouter une observation.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['photo'])) {
    $user_id = $_SESSION['user_id'];
    $nom = htmlspecialchars($_POST['nom']);
    $type = htmlspecialchars($_POST['type']);
    $taille = $_POST['taille'];
    $poids = $_POST['poids'];
    $lat = $_POST['latitude'];
    $lng = $_POST['longitude'];

    // Gestion de l'upload de l'image
    $uploadDir = 'uploads/';
    if (!is_dir($uploadDir)) mkdir($uploadDir); // Crée le dossier s'il n'existe pas
    
    $extension = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
    $fileName = uniqid('obs_') . '.' . $extension;
    $targetPath = $uploadDir . $fileName;

    if (move_uploaded_file($_FILES['photo']['tmp_name'], $targetPath)) {
        $stmt = $pdo->prepare("INSERT INTO observations (user_id, nom_animal, type_animal, photo_path, latitude, longitude, taille_cm, poids_g) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $nom, $type, $targetPath, $lat, $lng, $taille, $poids]);
        
        // On déblocque automatiquement sa propre carte
        $lastId = $pdo->lastInsertId();
        $pdo->prepare("INSERT INTO cartes_debloquees (user_id, observation_id) VALUES (?, ?)")->execute([$user_id, $lastId]);

        echo "Observation ajoutée ! <a href='index.php'>Retour au Pokédex</a>";
    } else {
        echo "Erreur lors de l'upload de la photo.";
    }
}
?>

<!-- Formulaire avec Géolocalisation -->
<form method="POST" enctype="multipart/form-data">
    <h3>Nouvelle Observation</h3>
    <input type="file" name="photo" accept="image/*" capture="environment" required><br>
    
    <input type="hidden" name="latitude" id="lat">
    <input type="hidden" name="longitude" id="lng">
    <p id="geo-status">Recherche de votre position...</p>

    <input type="text" name="nom" placeholder="Nom de l'animal" required><br>
    <select name="type">
        <option value="mammifere">Mammifère</option>
        <option value="oiseau">Oiseau</option>
        <option value="reptile">Reptile</option>
        <option value="insecte">Insecte</option>
    </select><br>
    <input type="number" name="taille" placeholder="Taille (cm)"><br>
    <input type="number" name="poids" placeholder="Poids (g)"><br>
    
    <button type="submit">Enregistrer</button>
</form>

<script>
if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(
        (pos) => {
            document.getElementById('lat').value = pos.coords.latitude;
            document.getElementById('lng').value = pos.coords.longitude;
            document.getElementById('geo-status').innerText = "Position capturée !";
        },
        () => {
            document.getElementById('geo-status').innerText = "Erreur: Activez la géolocalisation.";
        }
    );
}
</script>