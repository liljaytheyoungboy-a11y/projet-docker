<?php
$host = 'db';
$user = 'root';
$password = 'Koulikou15!!';
$database = 'formulaire';

$mysqli = new mysqli($host, $user, $password, $database);

if ($mysqli->connect_error) {
    die('Erreur de connexion : ' . $mysqli->connect_error);
}

$message = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';
    $mot_de_passe_confirm = $_POST['mot_de_passe_confirm'] ?? '';

    if ($nom === '') {
        $errors[] = 'Le nom est requis.';
    }
    if ($email === '') {
        $errors[] = 'L\'email est requis.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'L\'email n\'est pas valide.';
    }
    if ($mot_de_passe === '') {
        $errors[] = 'Le mot de passe est requis.';
    } elseif (strlen($mot_de_passe) < 6) {
        $errors[] = 'Le mot de passe doit contenir au moins 6 caractères.';
    }
    if ($mot_de_passe !== $mot_de_passe_confirm) {
        $errors[] = 'Les mots de passe ne correspondent pas.';
    }

    if (empty($errors)) {
        $stmt = $mysqli->prepare('SELECT id FROM utilisateurs WHERE email = ?');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $errors[] = 'Cette adresse email est déjà utilisée.';
        } else {
            $hashed_password = password_hash($mot_de_passe, PASSWORD_DEFAULT);
            $insert = $mysqli->prepare('INSERT INTO utilisateurs (nom, email, mot_de_passe) VALUES (?, ?, ?)');
            $insert->bind_param('sss', $nom, $email, $hashed_password);
            if ($insert->execute()) {
                $message = 'Inscription réussie. Vos données ont été enregistrées dans MySQL.';
                $nom = $email = '';
            } else {
                $errors[] = 'Impossible d\'enregistrer l\'utilisateur, réessayez plus tard.';
            }
            $insert->close();
        }

        $stmt->close();
    }
}

$mysqli->close();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h1>Inscription</h1>

        <?php if (!empty($message)): ?>
            <div class="message success"><?php echo $message; ?></div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="message error">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" action="">
            <label>Nom</label>
            <input type="text" name="nom" value="<?php echo htmlspecialchars($nom ?? ''); ?>" required>

            <label>Email</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($email ?? ''); ?>" required>

            <label>Mot de passe</label>
            <input type="password" name="mot_de_passe" required>

            <label>Confirmer le mot de passe</label>
            <input type="password" name="mot_de_passe_confirm" required>

            <button type="submit">S'inscrire</button>
        </form>

        <p class="helper">Déjà inscrit ? <a href="login.php">Se connecter</a></p>
    </div>
</body>
</html>
