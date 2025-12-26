<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des livres</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="alignement">
        <h1>📚 Bibliothèque IME</h1>
        <nav  class="alignement">
            <li><a href="create.php" target="_blank">Ajouter un livre</a></li>
            <li id="apropos">A propos</li>
        </nav>
    </header>
        <main>
            <section id="caroussel_images">
                <p class="titre_de_la_section_caroussel_images">Livres les plus lus</p>
                <p class="description_de_la_section_caroussel_images">Dans cette section, vous retrouverez les livres les plus lus dans notre Bibliothèque</p>
                            
                <?php
                $conn = mysqli_connect("localhost", "root", "", "gestion_des_livres");
                 $result = mysqli_query($conn, "SELECT * FROM livres LIMIT 3");
                ?>
                <div class="caroussel-container">
                    <div class="caroussel">
                          <?php while($row = mysqli_fetch_assoc($result)) : ?>
                        <div class="cart">
                            <img src="./img/<?= $row['img'] ?>" alt="Livre">
                            <div class="detail">
                                <p class="titre_du_livre"><?=  $row["nom_livre"] ?></p>
                                <p class="description_du_livre"><?=  $row["description"] ?></p>
                                <div class="detail_du_livre">
                                    <div><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#fffffa" ><path d="M480-480q-66 0-113-47t-47-113q0-66 47-113t113-47q66 0 113 47t47 113q0 66-47 113t-113 47ZM160-160v-112q0-34 17.5-62.5T224-378q62-31 126-46.5T480-440q66 0 130 15.5T736-378q29 15 46.5 43.5T800-272v112H160Zm80-80h480v-32q0-11-5.5-20T700-306q-54-27-109-40.5T480-360q-56 0-111 13.5T260-306q-9 5-14.5 14t-5.5 20v32Zm240-320q33 0 56.5-23.5T560-640q0-33-23.5-56.5T480-720q-33 0-56.5 23.5T400-640q0 33 23.5 56.5T480-560Zm0-80Zm0 400Z"/></svg><span> <?=  $row["auteur"] ?></span></div>
                                    <p><img src="./img/64px/calendar_today.svg" alt="" loading="lazy"><?=  $row["date_publication"] ?></p>
                                </div>
                                <button class="voir_plus_livre"><img src="./img/info_24dp_000000_FILL0_wght400_GRAD0_opsz24.svg" alt=""><a href="#zone_des_livres">Voir plus de livres</a></button>
                            </div>
                        </div>

                        <?php endwhile; ?>
                    </div>
                </div>

                <!-- Pour le caroussel -->
                <div class="progress-bar-container">
                    <div class="progress-bar"></div>
                    <div class="controls-container">
                        <button class="prev-btn">&#10094;</button>
                        <div class="progress-text">1 / 3</div>
                        <button class="next-btn">&#10095;</button>
                    </div>
                </div>

                <div class="fleche_flottante">
                    <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M7 13l5 5 5-5M7 6l5 5 5-5"/>
                    </svg>
                </div>
            </section>

            <section id="zone_des_livres">
                <p class="titre_de_la_section_caroussel_images">Tous nos livres</p>
                <p class="description_de_la_section_caroussel_images">Découvrez l'ensemble de notre collection de livres disponibles.</p>
                
                <div class="conteneur_livres">
                    <!-- Livre 1 -->
                     <?php $result = mysqli_query($conn, "SELECT * FROM livres");
                                 while($row = mysqli_fetch_assoc($result)) : ?>
                    <div class="carte_livre">
                        <input type="hidden" value="<?=  $row["id"] ?>">
                        <div class="menu-contextuel-container">
                            <div class="trois-points">
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>
                            <div class="menu-options">
                                <a href="update.php?id=<?=  $row["id"] ?>" class="option-modifier" target="_blank">Modifier</a>
                                <a href="delete.php?id=<?=  $row["id"] ?>" class="option-supprimer" target="_blank">Supprimer</a>
                            </div>
                        </div>
                        <img src="./img/<?= $row['img'] ?>" alt="Livre" loading="lazy">
                        <div class="detail">
                            <p class="titre_du_livre"><?=  $row["nom_livre"] ?></p>
                            <div class="detail_du_livre">
                                <div><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#fffffa" ><path d="M480-480q-66 0-113-47t-47-113q0-66 47-113t113-47q66 0 113 47t47 113q0 66-47 113t-113 47ZM160-160v-112q0-34 17.5-62.5T224-378q62-31 126-46.5T480-440q66 0 130 15.5T736-378q29 15 46.5 43.5T800-272v112H160Zm80-80h480v-32q0-11-5.5-20T700-306q-54-27-109-40.5T480-360q-56 0-111 13.5T260-306q-9 5-14.5 14t-5.5 20v32Zm240-320q33 0 56.5-23.5T560-640q0-33-23.5-56.5T480-720q-33 0-56.5 23.5T400-640q0 33 23.5 56.5T480-560Zm0-80Zm0 400Z"/></svg><span> <?=  $row["auteur"] ?></span></div>
                                <p><img src="./img/64px/calendar_today.svg" alt=""><?=  $row["date_publication"] ?></p>
                            </div>
                            <p>Catégorie : <span class="categorie"><?=  $row["categorie"] ?></span></p>
                            <button class="description_du_livre"><img src="./img/info_24dp_000000_FILL0_wght400_GRAD0_opsz24.svg" alt=""><span>En savoir plus</span></button>
                        </div>
                    </div>
                    <?php endwhile; ?> 
                </div>
                
            </section>
        </main>
    
        <?php
            require_once 'footer.php';
        ?>

    <!-- Modal A Propos -->
    <div id="overlay-apropos" class="overlay">
        <div class="modal-content">
            <span class="close-btn">&times;</span>
            <div class="modal-header">
                <h2>Notre Équipe</h2>
                <h3>Gestion des livres</h3>
                <p class="description-projet">Une application de gestion de bibliothèque intuitive et performante, conçue pour faciliter l'accès à la culture.</p>
            </div>
            
            <div class="team-container">
                <div class="team-member">
                    <div class="member-photo">
                        <img src="./img/person.svg" alt="photo">
                    </div>
                    <h4>Abdou</h4>
                    <p class="role">Développeur Fullstack</p>
                </div>
                <div class="team-member">
                    <div class="member-photo">
                        <img src="./img/person.svg" alt="photo">
                    </div>
                    <h4>Tchinda</h4>
                    <p class="role">Développeur Backend</p>
                </div>
                <div class="team-member">
                    <div class="member-photo">
                        <img src="./img/person.svg" alt="photo">
                    </div>
                    <h4>Badji</h4>
                    <p class="role">Designer UI/UX</p>
                </div>
                <div class="team-member">
                    <div class="member-photo">
                        <img src="./img/person.svg" alt="photo">
                    </div>
                    <h4>Angelle</h4>
                    <p class="role">Chef de Projet</p>
                </div>
            </div>
        </div>
    </div>

    <script src="script.js" defer></script>
</body>
</html>
