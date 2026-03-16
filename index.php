<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arnold Mutombo | Expert IA</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Orbitron:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <canvas id="particleCanvas"></canvas>

    <div id="landing-page">
        <div class="glass-card">
            <div class="cyber-logo">ARM</div>
            <h1>CONNECTION</h1>
            <p style="color: var(--text-dim); margin-bottom: 2rem;">Accès au terminal de données</p>
            <input type="text" id="visitor-name" placeholder="Votre nom complet" autocomplete="off">
            <button class="cyber-btn" onclick="initialiserSession()">INITIALISER</button>
        </div>
    </div>

    <div id="portfolio-content" class="hidden">
        <header class="navbar">
            <div class="logo">portfolio<span> IR ARNOLD MTB </span></div>
            <nav>
                <button class="nav-btn active" onclick="switchTab('profil', this)">Profil</button>
                <button class="nav-btn" onclick="switchTab('projets', this)">Projets</button>
                <button class="nav-btn" onclick="switchTab('contact', this)">Contact</button>
            </nav>
        </header>

        <div class="wrapper">
            <div class="welcome-zone">
                <h1 id="dynamic-welcome"></h1>
            </div>

            <section id="profil" class="tab-content active">
                <div class="profile-container">
                    <div class="profile-frame">
                        <img src="ma-photo.jpg" alt="Agent Photo" class="my-photo">
                    </div>
                    <div class="details-panel">
                        <div class="info-row"><span>Identité</span><p>Arnold Mutombo</p></div>
                        <div class="info-row"><span>Spécialisation</span><p>Développeur Intelligence Artificielle</p></div>
                       <div class="info-row"><span>faculté de : </span><p>Sciences informatiques </p></div>
                        <div class="info-row"><span>promotion </span><p>Bac+2 Intelligence Artificielle</p></div>
                        <div class="info-row"><span>Matricule</span><p>2024023005</p></div>
                        <div class="info-row"><span>adresse email</span><p>arnoldmtb04@gmail.com</p></div>
                        <div class="info-row"><span>Téléphone</span><p>0832198687</p></div>
                        <div class="info-row"><span>Statut système</span><p class="status-online">● Opérationnel</p></div>
                    </div>
                </div>
            </section>

            <section id="projets" class="tab-content">
                <div class="grid">
                    <div class="card-project">
                        <div class="img-wrapper"><img src="projet1.jpg" alt="AI Project"></div>
                        <div class="info">
                            <h3>Vision par Ordinateur</h3>
                            <p>Système de détection en temps réel via YOLO.</p>
                            <p>on travail sur  projet de entreprise</p>
                            <p>on cree des applications web pour tous les societer </p>
                            <p>on travail sur  projet de entreprise</p>
                            
                            <span class="tech-tag">Python</span>
                        </div>
                    </div>
                    <div class="card-project">
                        <div class="img-wrapper"><img src="projet2.jpg" alt="NLP Project"></div>
                        <div class="info">
                            <h3>creation d'un site web</h3>
                            <p>Traitement du langage naturel sur flux sociaux.</p>
                            <p>on cree des applications web pour tous les socierter </p>
                            <p>nous somme dans l'industrie de l'information</p>
                            <span class="tech-tag">TensorFlow</span>
                        </div>
                    </div>
                </div>
            </section>

            <section id="contact" class="tab-content">
                <div class="contact-grid">
                    <div class="contact-info">
                        <h2 class="title-modern">Entrer en contact</h2>
                        <p>Pour toute collaboration ou demande d'information système, veuillez utiliser le formulaire adjacent.</p>
                        <div class="contact-methods">
                            <div class="method-item"><strong>Email:</strong> contact@arnold-mutombo.com</div>
                            <div class="method-item"><strong>Localisation:</strong> Terminal Principal / Remote</div>
                        </div>
                    </div>

                    <form action="" method="POST" class="modern-form">
                        <div class="form-row">
                            <div class="input-wrapper">
                                <label>Nom</label>
                                <input type="text" name="nom" placeholder="Nom" required>
                            </div>
                            <div class="input-wrapper">
                                <label>Prénom</label>
                                <input type="text" name="prenom" placeholder="Prénom" required>
                            </div>
                        </div>
                        <div class="input-wrapper">
                            <label>Email Professionnel</label>
                            <input type="email" name="email" placeholder="nom@exemple.com" required>
                        </div>
                        <div class="input-wrapper">
                            <label>Téléphone / Contact</label>
                            <input type="tel" name="telephone" placeholder="+2430832198687" required>
                        </div>
                        <div class="input-wrapper">
                            <label>Message</label>
                            <textarea name="message" rows="5" placeholder="Votre message..." required></textarea>
                        </div>
                        <button type="submit" name="submit_contact" class="cyber-btn neon-blue">ENVOYER LE SIGNAL</button>
                    </form>
                </div>

                <?php
                if(isset($_POST['submit_contact'])){
                    $conn = new mysqli("localhost", "root", "", "portfolio_db");
                    if (!$conn->connect_error) {
                        $nom = $conn->real_escape_string($_POST['nom']);
                        $prenom = $conn->real_escape_string($_POST['prenom']);
                        $email = $conn->real_escape_string($_POST['email']);
                        $tel = $conn->real_escape_string($_POST['telephone']);
                        $msg = $conn->real_escape_string($_POST['message']);
                        $sql = "INSERT INTO contacts (nom, prenom, email, telephone, message) VALUES ('$nom', '$prenom', '$email', '$tel', '$msg')";
                        if ($conn->query($sql) === TRUE) {
                            echo "<script>window.onload = function() { 
                                document.getElementById('landing-page').style.display = 'none';
                                document.getElementById('portfolio-content').classList.remove('hidden');
                                document.getElementById('portfolio-content').style.display = 'block';
                                showNotification('Transmission réussie'); 
                            }</script>";
                        }
                        $conn->close();
                    }
                }
                ?>
            </section>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>