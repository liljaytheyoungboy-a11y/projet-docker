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
    $email = trim($_POST['email'] ?? '');
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';

    if ($email === '') {
        $errors[] = 'L\'email est requis.';
    }
    if ($mot_de_passe === '') {
        $errors[] = 'Le mot de passe est requis.';
    }

    if (empty($errors)) {
        $stmt = $mysqli->prepare('SELECT nom, mot_de_passe FROM utilisateurs WHERE email = ?');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->bind_result($nom_db, $hashed_password);

        if ($stmt->fetch()) {
            if (password_verify($mot_de_passe, $hashed_password)) {
                $message = 'Connexion réussie. Bienvenue ' . htmlspecialchars($nom_db) . '!';
            } else {
                $errors[] = 'Mot de passe incorrect.';
            }
        } else {
            $errors[] = 'Adresse email introuvable.';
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
    <title>Connexion</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h1>Connexion</h1>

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
            <label>Email</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>

            <label>Mot de passe</label>
            <input type="password" name="mot_de_passe" required>

            <button type="submit">Se connecter</button>
        </form>

        <p class="helper">Pas encore inscrit ? <a href="index.php">S'inscrire</a></p>
    </div>
</body>
</html>
