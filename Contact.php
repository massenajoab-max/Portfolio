<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contactez-nous</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 0px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }

        .contact-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px;
            text-align: center;
        }

        .contact-header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }

        .contact-header p {
            font-size: 1.1em;
            opacity: 0.9;
        }

        .contact-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            padding: 50px;
        }

        /* Formulaire */
        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e1e5eb;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s ease;
            font-family: inherit;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        textarea {
            resize: vertical;
            min-height: 120px;
        }

        .btn-submit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 14px 30px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            width: 100%;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        /* Informations de contact */
        .contact-info {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 15px;
        }

        .info-item {
            display: flex;
            align-items: center;
            margin-bottom: 30px;
            padding: 15px;
            background: white;
            border-radius: 10px;
            transition: transform 0.3s ease;
        }

        .info-item:hover {
            transform: translateX(5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .info-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            color: white;
            font-size: 20px;
        }

        .info-details h3 {
            font-size: 18px;
            margin-bottom: 5px;
            color: #333;
        }

        .info-details p {
            color: #666;
            line-height: 1.5;
        }

        .social-links {
            margin-top: 30px;
            text-align: center;
        }

        .social-links h3 {
            margin-bottom: 20px;
            color: #333;
        }

        /* Footer */
        footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 20px;
            margin-right: -20px;
            margin-left: -20px;
        }

        .social-icons {
            display: flex;
            justify-content: center;
            gap: 15px;
        }

        .social-icon {
            width: 40px;
            height: 40px;
            background: #e1e5eb;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            color: #667eea;
            font-weight: bold;
        }

        .social-icon:hover {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            transform: translateY(-3px);
        }

        /* Map */
        .map-container {
            grid-column: 1 / -1;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .map-container iframe {
            width: 100%;
            height: 300px;
            border: 0;
        }

        /* Messages */
        .alert {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: none;
        }

        .alert.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            display: block;
        }

        .alert.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            display: block;
        }

        
    
        /* Responsive */
        @media (max-width: 768px) {
            .contact-content {
                grid-template-columns: 1fr;
                padding: 30px;
                gap: 30px;
            }

            .contact-header h1 {
                font-size: 2em;
            }
           
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="contact-header">
            <h1>Contactez-nous</h1>
            <p>Nous sommes à votre disposition pour répondre à vos questions</p>
        </div>

        <div class="contact-content">
            <!-- Formulaire -->
            <div class="contact-form">
                <div id="form-message" class="alert"></div>

                <?php
                // Activer l'affichage des erreurs pour le débogage (à désactiver en production)
                ini_set('display_errors', 1);
                ini_set('display_startup_errors', 1);
                error_reporting(E_ALL);

                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    // Nettoyer et récupérer les données du formulaire
                    $nom_complet = isset($_POST["nom_complet"]) ? trim($_POST["nom_complet"]) : '';
                    $email = isset($_POST["email"]) ? trim($_POST["email"]) : '';
                    $sujet = isset($_POST["sujet"]) ? trim($_POST["sujet"]) : '';
                    $message = isset($_POST["message"]) ? trim($_POST["message"]) : '';

                    // Vérifier que les champs obligatoires ne sont pas vides
                    if (empty($nom_complet) || empty($email) || empty($sujet) || empty($message)) {
                        echo "<div class='alert error'>❌ Erreur : Tous les champs (Nom complet, Email, Sujet, Message) sont obligatoires.</div>";
                    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        echo "<div class='alert error'>❌ Erreur : L'adresse email n'est pas valide.</div>";
                    } else {
                        // Connexion à la base de données avec XAMPP
                        $login = "root";
                        $pass = "";
                        $dbname = "utilisateur_db"; // Nom de la base de données

                        try {
                            $conn = new PDO("mysql:host=localhost;dbname=$dbname;charset=utf8", $login, $pass);
                            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                            // Préparer la requête d'insertion (l'id est AUTO_INCREMENT, donc on ne le fournit pas)
                            $sql = "INSERT INTO messages (nom_complet, email, sujet, message, date_creation) 
                                    VALUES (:nom_complet, :email, :sujet, :message, NOW())";

                            $stmt = $conn->prepare($sql);
                            $stmt->bindParam(':nom_complet', $nom_complet);
                            $stmt->bindParam(':email', $email);
                            $stmt->bindParam(':sujet', $sujet);
                            $stmt->bindParam(':message', $message);

                            if ($stmt->execute()) {
                                echo "<div class='alert success'>✅ Message envoyé avec succès ! Nous vous répondrons dans les plus brefs délais.</div>";
                            } else {
                                echo "<div class='alert error'>❌ Erreur lors de l'envoi du message.</div>";
                            }

                        } catch (PDOException $e) {
                            // Afficher une erreur plus claire si la table ou la base n'existe pas
                            if ($e->getCode() == '42S02') { // Table inexistante
                                echo "<div class='alert error'>❌ La table 'messages' n'existe pas dans la base '$dbname'.<br>
                                      Veuillez exécuter la requête SQL suivante dans phpMyAdmin :<br>
                                      <small>CREATE TABLE messages (
                                          id INT AUTO_INCREMENT PRIMARY KEY,
                                          nom_complet VARCHAR(100) NOT NULL,
                                          email VARCHAR(100) NOT NULL,
                                          sujet VARCHAR(100) NOT NULL,
                                          message TEXT NOT NULL,
                                          date_creation DATETIME NOT NULL
                                      );</small></div>";
                            } elseif ($e->getCode() == '1049') { // Base inexistante
                                echo "<div class='alert error'>❌ La base de données '$dbname' n'existe pas. Veuillez la créer dans phpMyAdmin.</div>";
                            } else {
                                echo "<div class='alert error'>❌ Erreur technique : " . $e->getMessage() . "</div>";
                            }
                        }

                        // Fermer la connexion
                        $conn = null;
                    }
                }
                ?>

                <form id="contactForm" method="POST" action="">
                    <div class="form-group">
                        <label for="nom_complet">Nom complet *</label>
                        <input type="text" id="nom_complet" name="nom_complet" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" required>
                    </div>

                    <div class="form-group">
                        <label for="sujet">Sujet *</label>
                        <select id="sujet" name="sujet" required>
                            <option value="">Sélectionnez un sujet</option>
                            <option value="question">Question générale</option>
                            <option value="support">Support technique</option>
                            <option value="commercial">Demande commerciale</option>
                            <option value="autre">Autre</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="message">Message *</label>
                        <textarea id="message" name="message" required></textarea>
                    </div>

                    <button type="submit" class="btn-submit">Envoyer le message</button>
                </form>
            </div>

            <!-- Informations -->
            <div class="contact-info">
                <div class="info-item">
                    <div class="info-icon">📍</div>
                    <div class="info-details">
                        <h3>Adresse</h3>
                        <p>Route de Frère, Impasse Constant #54<br>Pétion-Ville, Haiti</p>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon">📞</div>
                    <div class="info-details">
                        <h3>Téléphone</h3>
                        <p>+509 4267-1856 / 4035-7296 / 3164-7798<br>Lun-Ven: 8h-20h</p>
                        <a href="https://wa.me/50942671856">WhatSapp</a>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon">✉️</div>
                    <div class="info-details">
                        <h3>Email</h3>
                        <p>massenajoab@gmail.com</p>
                         <a href="mailto:massenajoab@gmail.com">Email</a>
                    </div>
                </div>

                <div class="social-links">
                    <h3>Suivez-nous</h3>
                    <div class="social-icons">
                        <a href="https://facebook.com/joel.massenat" class="social-icon">FB</a>
                        <a href="https://www.youtube.com/@joabmassena2740" class="social-icon">YT</a>
                        <a href="https://www.instagram.com/joab_mb" class="social-icon">IG</a>
                    </div>
                </div>
            </div>

            <!-- Carte (positionnée sur Pétion-Ville, Haiti) -->
            <div class="map-container">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15191.498653111158!2d-72.29595465!3d18.51316725!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8eb9c3e1c6b1e4a1%3A0x8b5c7e2d9f3e6a4b!2sP%C3%A9tion-Ville%2C%20Haiti!5e0!3m2!1sfr!2sfr!4v1699632765432!5m2!1sfr!2sfr" 
                    allowfullscreen="" 
                    loading="lazy">
                </iframe>
            </div>
        </div>
    </div>

    <script>
        // Gestionnaire d'envoi du formulaire avec validation JavaScript
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            // Récupération des données
            const nomComplet = document.getElementById('nom_complet').value.trim();
            const email = document.getElementById('email').value.trim();
            const sujet = document.getElementById('sujet').value;
            const message = document.getElementById('message').value.trim();
            const messageDiv = document.getElementById('form-message');
            
            // Validation simple avant envoi
            if (!nomComplet || !email || !sujet || !message) {
                e.preventDefault(); // Empêcher l'envoi
                messageDiv.className = 'alert error';
                messageDiv.innerHTML = 'Veuillez remplir tous les champs obligatoires.';
                return;
            }
            
            if (!email.includes('@') || !email.includes('.')) {
                e.preventDefault();
                messageDiv.className = 'alert error';
                messageDiv.innerHTML = 'Veuillez entrer une adresse email valide.';
                return;
            }
            
            // Si la validation JS passe, le formulaire sera envoyé normalement au serveur PHP
            // (on ne fait pas e.preventDefault() ici pour laisser PHP gérer l'insertion)
            // Mais on va masquer les anciens messages pour plus de propreté
            const existingAlerts = document.querySelectorAll('.alert.success, .alert.error');
            existingAlerts.forEach(alert => {
                if (alert.id !== 'form-message') {
                    alert.style.display = 'none';
                }
            });
        });
        
        // Validation en temps réel (feedback visuel)
        const inputs = document.querySelectorAll('#contactForm input, #contactForm select, #contactForm textarea');
        inputs.forEach(input => {
            input.addEventListener('focus', () => {
                input.style.borderColor = '#667eea';
            });
            
            input.addEventListener('blur', () => {
                if (!input.value && input.required) {
                    input.style.borderColor = '#dc3545';
                } else {
                    input.style.borderColor = '#e1e5eb';
                }
            });
        });
        
        // Masquer automatiquement les messages après 5 secondes (uniquement les messages non liés au formulaire frais)
        setTimeout(() => {
            const messages = document.querySelectorAll('.alert');
            messages.forEach(msg => {
                if (msg.id !== 'form-message' || msg.innerHTML !== '') {
                    setTimeout(() => {
                        msg.style.display = 'none';
                    }, 5000);
                }
            });
        }, 100);
    </script>

    <footer>
        <p>&copy; JOAB-PORTFOLIO.</p>
    </footer>
</body>
</html>