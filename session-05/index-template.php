<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AtlasLoop — Transport intelligent</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header>
        <div>
            <a href="#Accueil">Atlas<span>Loop</span></a>
            <ul>
                <li><a href="#Accueil">Accueil</a></li>
                <li><a href="#Comment-ça-marche">Comment ça marche</a></li>
                <li><a href="#Annonces">Annonces</a></li>
                <li><a href="#Transporteurs">Transporteurs</a></li>
                <li><a href="#Suivi">Suivi</a></li>
            </ul>
            <div>
                <a href="#">Se connecter</a>
                <a href="#">S'inscrire</a>
            </div>
        </div>
    </header>
    <main>
        <section id="Accueil">
            <div class="accueil-container">
                <a href="#"><i class="fa-jelly-fill fa-regular fa-circle-check"></i>La logistique, autrement</a>
                <h1>Ne rentrez plus à vide.<br><span>Rentabilisez chaque trajet.</span></h1>
                <p>AtlasLoop connecte les entreprises qui expédient des marchandises aux<br>transporteurs qui ont de la
                    capacité disponible. Simple, rapide et transparent.</p>
                <ul>
                    <li><i class="fa-solid fa-bolt-lightning"></i>Mise en relation rapide</li>
                    <li><i class="fa-solid fa-shield-halved"></i>Transporteurs vérifiés</li>
                    <li><i class="fa-solid fa-chart-line"></i>Coûts optimisés</li>
                </ul>
                <div>
                    <a href="#">Trouver un transport<i class="fa-solid fa-arrow-right"></i></a>
                    <a href="#">Publier une demande</a>
                </div>
                <ul>
                    <li><span>1 250+</span><span>Transporteurs</span></li>
                    <li><span>8 400+</span><span>Trajets réalisés</span></li>
                    <li><span>4,8/5</span><span>Note moyenne</span></li>
                </ul>
            </div>
        </section>
        <section class="search panel">
            <div class="section-head">
                <div><span class="eyebrow">Commencez ici</span>
                    <h2>Trouvez le bon transport</h2>
                </div>
                <p>Quelques informations suffisent pour commencer.</p>
            </div>
            <form class="search-grid">
                <label>Lieu de départ
                    <div class="field"><i class="fa-solid fa-location-dot"></i><input id="from"
                            placeholder="Ex. Casablanca" required>
                    </div>
                </label>
                <label>Destination<div class="field"><i class="fa-solid fa-location-crosshairs"></i><input id="to"
                            placeholder="Ex. Marrakech" required></div>
                </label>
                <label>Date souhaitée<div class="field"><i class="fa-regular fa-calendar"></i><input id="date"
                            type="date"></div>
                </label><button class="btn-primary" type="submit"><i class="fa-solid fa-magnifying-glass"></i>
                    Rechercher</button>
            </form>
            <p id="searchMsg" class="message"></p>
        </section>
        <section>
            <div class="container">
                <h3>Simple comme bonjour</h3>
                <h2>Comment fonctionne AtlasLoop ?</h2>
                <p>Une seule plateforme pour organiser vos transports de bout en bout.</p>
                <div>
                    <div>
                        <span>01</span>
                        <i class="fa-solid fa-box icon"></i>
                        <h4>Publiez votre demande</h4>
                        <p>Indiquez le trajet, la marchandise, le poids et la date souhaitée.</p>
                    </div>
                    <div>
                        <span>02</span>
                        <i class="fa-solid fa-magnifying-glass-location icon"></i>
                        <h4>Recevez des offres</h4>
                        <p>Les transporteurs compatibles consultent votre annonce et proposent leur tarif.</p>
                    </div>
                    <div>
                        <span>03</span>
                        <i class="fa-solid fa-handshake icon"></i>
                        <h4>Choisissez votre partenaire</h4>
                        <p>Comparez les prix, les profils et les avis avant de confirmer.</p>
                    </div>
                    <div>
                        <span>04</span>
                        <i class="fa-solid fa-truck-fast icon"></i>
                        <h4>Suivez la livraison</h4>
                        <p>Consultez les étapes du transport depuis un espace unique.</p>
                    </div>
                </div>
            </div>
        </section>

        <section>
            <div class="container2">
                <h3>Opportunités de transport</h3>
                <h2>Demandes récentes</h2>
                <p>Exemples de demandes publiées sur la plateforme.</p>

                <button class="outline" type="button">
                    <i class="fa-solid fa-plus"></i>
                    <span>Publier une demande</span>
                </button>
                <div class="filters">
                    <?php foreach ($filtres as $filtre): ?>
                        <button type="button">
                            <?= htmlspecialchars($filtre) ?>
                        </button>
                    <?php endforeach; ?>
                </div>
                <div class="loads">
                    <?php foreach ($demandes as $demande): ?>
                        <div class="load">
                            <div>
                                <div>
                                    <?php if ($demande['status'] == "Ouverte"): ?>
                                        <span class="status">● Ouverte</span>
                                    <?php else: ?>
                                        <span class="status status1">
                                            ● À confirmer
                                        </span>
                                    <?php endif; ?>
                                    <p>
                                        DÉPART <br>
                                        <span>
                                            <?= htmlspecialchars($demande['depart']) ?>
                                        </span>
                                        <br>
                                        Maroc
                                    </p>
                                </div>
                                <i class="fa-solid <?= htmlspecialchars($demande['icon']) ?>"></i>
                                <div>
                                    <span>
                                        <?= htmlspecialchars($demande['id']) ?>
                                    </span>
                                    <p>
                                        ARRIVÉE <br>
                                        <span>
                                            <?= htmlspecialchars($demande['arrivee']) ?>
                                        </span>
                                        <br>
                                        <?= $demande['type'] == "Maritime" ? "France" : "Maroc" ?>
                                    </p>
                                </div>
                            </div>
                            <hr>
                            <span>
                                <i class="fa-solid fa-box icon"></i>
                                <?= htmlspecialchars($demande['marchandise']) ?>
                            </span>
                            <span>
                                <i class="fa-solid fa-weight-hanging"></i>
                                <?= htmlspecialchars($demande['poids']) ?>
                            </span>
                            <span>
                                <i class="fa-regular fa-calendar"></i>
                                <?= htmlspecialchars($demande['date']) ?>
                            </span>
                            <hr>
                            <div>
                                <p>
                                    Budget indicatif <br>
                                    <span><?= htmlspecialchars($demande['budget']) ?></span>
                                </p>
                                <a href="#">Faire une offre</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <p><i class="fa-solid fa-circle-info"></i>
                    Les demandes affichées sont des exemples de démonstration, pas des offres réelles.
                </p>
            </div>
        </section>
        <section class="compte">
            <div class="cta">
                <div>
                    <h3>Prêt à commencer ?</h3>
                    <h2>Faites avancer votre activité avec AtlasLoop.</h2>
                    <P>Que vous expédiiez des marchandises ou proposiez des services de transport, votre prochaine opportunité commence ici.</P>
                </div>
                <div>
                    <a href="#">Créer un compte</a>
                    <a href="#">Publier une demande</a>
                </div>
            </div>
        </section>
        <footer>
            <p>&copy; 2026 AtlasLoop</p>
        </footer>
    </main>
</body>

</html>