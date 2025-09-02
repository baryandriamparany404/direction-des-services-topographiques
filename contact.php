<?php
    include('header.php');
?>

<?php
    include('db.php');

    if($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $subject = $_POST['subject'];
        $message = $_POST['message'];

        $stmt = $pdo->prepare("INSERT INTO formulaires(name,email,subject,message)
        VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $subject, $message]);
    }
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - Direction des Services Topographiques</title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body>

  
    <section class="contact">
        <div class="container">
            <h1>Contactez-nous</h1>
            <p>Pour toute question ou demande d'information concernant nos services, veuillez remplir le formulaire ci-dessous. Notre équipe vous répondra dans les plus brefs délais.</p>
            <br>
            
            <form method="POST">
                <div class="form-group">
                    <label for="name">Nom :</label>
                    <input type="text" id="name" name="name" required>
                </div><br>

                <div class="form-group">
                    <label for="email">Email :</label>
                    <input type="email" id="email" name="email" required>
                </div><br>

                <div class="form-group">
                    <label for="subject">Sujet :</label>
                    <input type="text" id="subject" name="subject" required>
                </div><br>

                <div class="form-group">
                    <label for="message">Message :</label>
                    <textarea id="message" name="message" rows="5" required></textarea>
                </div><br>

                <input type="submit" value="Envoyer">
            </form><br>
            
          
            <h2>Nos coordonnées :</h2>
            <p><strong>Adresse :</strong> 123 Rue des Géomètres, 75000 Paris, France</p>
            <p><strong>Téléphone :</strong> +33 1 23 45 67 89</p>
            <p><strong>Email :</strong> contact@dst.fr</p>
        </div>
    </section>
</body>
</html>

<?php
    include('footer.php');
?>