<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire d'inscription</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 500px;
            margin: 50px auto;
            padding: 20px;
            background-color: #667eea;
        }
        .container {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #333;
        }
        label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
        }
        input, select {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button {
            width: 100%;
            padding: 10px;
            margin-top: 20px;
            background-color: #667eea;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #939cf1;
        }
        .message {
            padding: 10px;
            margin-top: 20px;
            border-radius: 4px;
            text-align: center;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Formulaire d'inscription</h2>
        
        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            // Récupérer les données du formulaire
            $id = $_POST["id"];
            $nom = $_POST["nom"];
            $prenom = $_POST["prenom"];
            $email = $_POST["email"];
            $adresse = $_POST["adresse"];
            $sexe = $_POST["sexe"];
            
            // Vérifier que les champs ne sont pas vides
            if (empty($nom) || empty($prenom) || empty($email) || empty($adresse) || empty($sexe)) {
                echo "<div class='message error'>❌ Erreur : Les champs nom, prénom, email. adresse et sexe sont obligatoires.</div>";
                exit;
            }
            
            // Connexion avec la base de données XAMPP
            $login = "root";
            $pass = "";
            
            try {
                $conn = new PDO("mysql:host=localhost;dbname=utilisateur_db", $login, $pass);
                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                
                // Vérifier si l'ID existe déjà
                if (!empty($id)) {
                    $check_sql = "SELECT COUNT(*) FROM utilisateur WHERE id = :id";
                    $check_stmt = $conn->prepare($check_sql);
                    $check_stmt->bindParam(':id', $id);
                    $check_stmt->execute();
                    $count = $check_stmt->fetchColumn();
                    
                    if ($count > 0) {
                        echo "<div class='message error'>❌ Erreur : Un utilisateur avec cet ID existe déjà.</div>";
                        exit;
                    }
                }
                
                // Requête pour insérer l'utilisateur
                $sql = "INSERT INTO utilisateur (id, nom, prenom, email, adresse, sexe) 
                        VALUES (:id, :nom, :prenom, :email, :adresse, :sexe)";
                
                $stmt = $conn->prepare($sql);
                
                // Lier les valeurs aux paramètres
                $stmt->bindParam(':id', $id);
                $stmt->bindParam(':nom', $nom);
                $stmt->bindParam(':prenom', $prenom);
                $stmt->bindParam(':email', $email);
                $stmt->bindParam(':adresse', $adresse);
                $stmt->bindParam(':sexe', $sexe);
                
                // Exécuter la requête
                if ($stmt->execute()) {
                    echo "<div class='message success'>✅ Inscription réussie ! </div>";
                } else {
                    echo "<div class='message error'>❌ Erreur lors de l'inscription.</div>";
                }
                
            } catch (PDOException $e) {
                echo "<div class='message error'>❌ Erreur d'enregistrement : " . $e->getMessage() . "</div>";
            }
            
            // Fermer la connexion
            $conn = null;
        }
        ?>
        
        <form method="POST" action="">
            <label>ID :</label>
            <input type="number" name="id" placeholder="Laissez vide si auto-incrémenté">
            
            <label>Nom : </label>
            <input type="text" name="nom" required>
            
            <label>Prénom : </label>
            <input type="text" name="prenom" required>
            
            <label>Email : </label>
            <input type="email" name="email" required>
            
            <label>Adresse :</label>
            <input type="text" name="adresse">
            
            <label>Sexe :</label>
            <select name="sexe">
                <option value="M">Masculin</option>
                <option value="F">Féminin</option>
                <option value="Autre">Autre</option>
            </select>
            
            <button type="submit">S'inscrire</button>
        </form>
    </div>
</body>
</html>