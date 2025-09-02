<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Introduction à PHP: echo Time</title>
</head>
<body>
    <div class="flex">
        <div class="container">
         <?php
            // Exemples de variables en PHP
            //entier
            // $entier = 42;
            // echo "<p>L'entier est : " . $entier . "</p>";
            //FLoat
            // $nombre_decimal = 3.14;
            // echo "<p>Le nombre decimal est : " . $nombre_decimal . "</p>";
            //String
            // $texte = "Hello World ! ";
            // echo "<p>Le texte est : " . $texte . "</p>";
            //booleen
            // $booleen = true;
            // echo "<p>Le booleen est : " . $booleen . "</p>";
            //null
            // $null = null;
            // echo "<p>Le null est : " . $null . "</p>";

            //profil Stagiaire
            $prenom = "Guillaume";
            $nom = "Pecquet";
            $age = 37;
            $email = "guillaume.pecquet@gmail.com";
            $telephone = "06 06 06 06 06";
            $ville = "Paris";
            $formation = "Developpeur Web";
            $duree_stage = "18 mois";
            $competences = ["frontend", "backend", "SEO"];
            $est_disponible = true;
            if ($est_disponible) {
                $est_disponible = "Oui";
            } else {
                $est_disponible = "Non";
            }
            

            // Affichage de informations du stagiaire
            echo "<H1>Bienvenue " . $prenom . " " . $nom . "<br>je suis heureux de vous revoir</H1>";
            echo "<p>Vous avez " . $age . " ans</p>";
            echo "<h2>Votre email est : " . $email . "</h2>";
            echo "<p>Votre telephone est : " . $telephone . "</p>";
            echo "<ul>
                <li>Votre ville est : " . $ville . "</li>
                <li>Votre formation est : " . $formation . "</li>
                <li>Votre duree de stage est : " . $duree_stage . "</li>
            </ul>";
            echo "<p>Vos competences sont : " . implode(", ", $competences) . "</p>";
            echo "<p>Vous etes disponible : " . $est_disponible . "</p>";
             ?>
        </div>
        <div class="container">
         <?php
            $tableau_associatif = [
                'Nom' => $nom,
                'Prenom' => $prenom,
                'Age' => $age,
                'Email' => $email,
                'Telephone' => $telephone,
                'Ville' => $ville,
                'Formation' => $formation,
                'Duree_stage' => $duree_stage,
                'Competences' => implode(", ", $competences),
                'Est_disponible' => $est_disponible,
            ];

            
            
            // Afficher les informations
            echo "<h1>nom : {$tableau_associatif['Nom']}<br></h1>";
            echo "prenom : {$tableau_associatif['Prenom']}<br>";
            echo "age : {$tableau_associatif['Age']}<br>";
            echo "email : {$tableau_associatif['Email']}<br>";
            echo "telephone : {$tableau_associatif['Telephone']}<br>";
            echo "ville : {$tableau_associatif['Ville']}<br>";
            echo "formation : {$tableau_associatif['Formation']}<br>";
            echo "duree_stage : {$tableau_associatif['Duree_stage']}<br>";
            echo "competences : {$tableau_associatif['Competences']}<br>";
            echo "est_disponible : {$tableau_associatif['Est_disponible']}";
         ?>
        </div>
       <div class="container">
        <?php
        function afficherInformation() {
            global $tableau_associatif;
            echo "<h2>
            information sur le formateur
            </h2>";
            echo "<p>Salarié : " . implode(", ", $tableau_associatif) . "</p>";
          }
        afficherInformation();
         ?>
       </div>
    </div>
</body>
</html>