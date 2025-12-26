<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Modification de livre</title>
</head>
<body>
        <header class="alignement">
        <h1>📚 Bibliothèque IME</h1>
        <nav  class="alignement">
            <li><a href="index.php" target="_self">Retourner à l'accueil</a></li>
            <li id="apropos" style="display: none;">A propos</li>
        </nav>
    </header>
    <main>
        <section class="section-formulaire">
            <?php
                $conn = mysqli_connect("localhost", "root", "", "gestion_des_livres");
                $id = $_GET['id'];
                $row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM livres WHERE id=$id"));
            ?>
            <form action="" method="POST" class="formulaire-ajout">
                <li>Modification de livre</li>
                <p>Veuillez remplir les champs suivants, pour modifier ce livre : </p>
                <input type="hidden" name="id" value='<?= $row["id"] ?>'>
                <div class="groupe-formulaire">
                    <label for="nom">Nom du livre</label>
                    <input type="text" id="nom" name="nom"  value='<?=  $row["nom_livre"] ?>'>
                </div>
                <div class="groupe-formulaire">
                    <label for="auteur">Auteur</label>
                    <input type="text" id="auteur" name="auteur" value='<?=  $row["auteur"] ?>' required>
                </div>
                <div class="groupe-formulaire">
                    <label for="categorie">Catégorie</label>
                    <select name="categorie" id="categorie" value='<?=  $row["categorie"] ?>' required>
                        <option value="Nostalgie">Nostalgie</option>
                        <option value="Comédie">Comédie</option>
                        <option value="Roman">Roman</option>
                        <option value="Poésie">Poésie</option>
                        <option value="Tragique">Tragique</option>
                    </select>
                </div>
                <div class="groupe-formulaire">
                    <label for="image">Image</label>
                    <input type="file" id="image" name="image" required>
                </div>
                <div class="groupe-formulaire">
                    <label for="description">Description</label>
                    <textarea id="description" name="description"   required><?=  $row["description"] ?></textarea>
                </div>
                <div class="groupe-formulaire">
                    <label for="date">Date de publication</label>
                    <input type="date" id="date" name="date"  value='<?=  $row["date_publication"] ?>' required>
                </div>
                <button type="submit" class="bouton-ajout" name="modifier">Modifier ce livre</button>
            </form>
            <?php
            if (isset($_POST["modifier"])) {
                
                $id = $_POST['id'];
                $nom = $_POST['nom'];
                $auteur = $_POST['auteur'];
                $categorie= $_POST['categorie'];
                $image= $_POST['image'];
                $description= $_POST['description'];
                $date= $_POST['date'];
                
                $sql = "UPDATE livres SET nom_livre='$nom', auteur='$auteur', categorie='$categorie', img='$image', description=\"$description\", date_publication=\"$date\" WHERE id=$id";
                $data = mysqli_query($conn, $sql);
                if ($data) {  
                    header("Location:index.php");
                    exit;
                } 
            }
            ?>
        </section>
    </main>
    </body>
 <footer class="pied-de-page" style="margin-top: 0;">
        <div class="contenu-footer">
            <div class="section-footer logo-footer">
                <h3>📚 Bibliothèque IME</h3>
                <p>Votre porte d'entrée vers un monde de connaissances et d'imagination. Découvrez, apprenez et évadez-vous avec notre collection.</p>
            </div>
            
            <div class="section-footer liens-rapides">
                <h4>Liens Rapides</h4>
                <ul>
                    <li><a href="index.php">Accueil</a></li>
                    <li><a href="create.php">Ajouter un livre</a></li>
                    <li><a href="#">À propos</a></li>
                </ul>
            </div>
            
            <div class="section-footer reseaux-sociaux">
                <h4>Suivez-nous</h4>
                <div class="icones-sociaux">
                    <a href="#" class="social-icon"><img src="./img/64px/269-info.png" alt="Facebook" title="Facebook"></a>
                    <a href="#" class="social-icon"><img src="./img/64px/269-info.png" alt="Twitter"></a>
                    <a href="#" class="social-icon"><img src="./img/64px/269-info.png" alt="Instagram"></a>
                </div>
            </div>
            
            <div class="section-footer newsletter">
                <h4>Newsletter</h4>
                <form action="#" class="form-newsletter">
                    <input type="email" placeholder="Votre email...">
                    <button type="submit">S'abonner</button>
                </form>
            </div>
        </div>
        
        <div class="bas-footer">
            <p>&copy; 2025 📚 Bibliothèque IME. Tous droits réservés.</p>
        </div>
    </footer>
</html>