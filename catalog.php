<!doctype html>
<html lang='fr'>

<head>
    <!-- Meta + chargement des ressources -->
    <meta charset='utf-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <meta name='description' content='Boisson énergétiques'>
    <meta name='author' content='PinkWhale SA'>
    <title>PinkWhale | Catalogue</title>
    <link rel='icon' type='image/png' href='favicon.ico
    ">

    <!-- Styles du site -->
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/normalize/8.0.1/normalize.min.css'>
    <link rel='stylesheet' href='http://fonts.googleapis.com/css?family=Roboto'>
    <link rel='stylesheet' href='style.css'>

    <!-- JavaScript -->
    <script src='https://code.jquery.com/jquery-3.12.4.min.js'></script>
</head>


    <!-- Menu commun pour toutes les pages -->
    <?php
date_default_timezone_set("UTC");
$name = "PinkWhale";
$creation_date = "1993";
$nombre_employes = 160;
$lieu ="Ascain";
$chiffre_affaires = 4000000;
$nb_ventes = 1500000;
$chiffre_affaires_par_vente= $chiffre_affaires / $nb_ventes;
$date_actuelle = date("Y");
echo"
<body>
    <!-- En-tête identique sur toutes les pages -->
    <header id='header'>
    <img src='logo.jpg' alt='Logo PinkWhale'>
    <h1>",$name,"</h1>

    <nav aria-label='Menu principal'>
      <ul class='main-menu'>
        <li><a href='index.php'>Accueil</a></li>
        <li><a href='about.php'>Présentation de l'entreprise</a></li>
        <li><a href='catalog.php'>Notre Catalogue</a></li>
        <li><a href='athletes.php'>Athlètes</a></li>

      </ul>
    </nav>
  </header>

    <!-- Contenu principal du catalogue -->
    <main>
        <section id='catalog' class='content-region'>
            <h2>Notre catalogue</h2>

            <div class='catalog-grid'>
                <article class='product-card'>
                    <div class='product-image product-image--fraise'>
                        <span class='product-badge'>Best seller</span>
                    </div>
                    <div class='product-body'>
                        <h3>Goût fraise</h3>
                        <p>Une boisson énergisante douce, fruitée et ultra rafraîchissante.</p>
                        <ul class='product-meta'>
                            <li>330 ml</li>
                            <li>Sans sucre</li>
                            <li>Boost +30%</li>
                        </ul>

                        <div class='nutrition-box'>
                            <p><strong>Nutrition</strong> (pour 100 ml)</p>
                            <ul>
                                <li>Énergie : 42 kcal</li>
                                <li>Glucides : 8 g</li>
                                <li>Protéines : 0,5 g</li>
                                <li>Vitamine B12 : 15%</li>
                            </ul>
                        </div>

                        <div class='product-footer'>
                            <span class='product-price'>4,90€</span>
                            <button type='button'>Acheter</button>
                        </div>
                    </div>
                </article>

                <article class='product-card'>
                    <div class='product-image product-image--citron'>
                        <span class='product-badge'>Vitalité</span>
                    </div>
                    <div class='product-body'>
                        <h3>Goût citron</h3>
                        <p>Une formule vive et tonifiante pour une énergie nette et légère.</p>
                        <ul class='product-meta'>
                            <li>330 ml</li>
                            <li>Citron vert</li>
                            <li>Hydratation</li>
                        </ul>

                        <div class='nutrition-box'>
                            <p><strong>Nutrition</strong> (pour 100 ml)</p>
                            <ul>
                                <li>Énergie : 38 kcal</li>
                                <li>Glucides : 7 g</li>
                                <li>Protéines : 0,4 g</li>
                                <li>Vitamine C : 18%</li>
                            </ul>
                        </div>

                        <div class='product-footer'>
                            <span class='product-price'>5,20€</span>
                            <button type='button'>Acheter</button>
                        </div>
                    </div>
                </article>

                <article class='product-card'>
                    <div class='product-image product-image--mangue'>
                        <span class='product-badge'>Nouveau</span>
                    </div>
                    <div class='product-body'>
                        <h3>Goût mangue</h3>
                        <p>Un goût exotique, énergisant et parfait pour les journées intenses.</p>
                        <ul class='product-meta'>
                            <li>330 ml</li>
                            <li>Exotique</li>
                            <li>Énergie durable</li>
                        </ul>

                        <div class='nutrition-box'>
                            <p><strong>Nutrition</strong> (pour 100 ml)</p>
                            <ul>
                                <li>Énergie : 45 kcal</li>
                                <li>Glucides : 9 g</li>
                                <li>Protéines : 0,6 g</li>
                                <li>Magnésium : 12%</li>
                            </ul>
                        </div>

                        <div class='product-footer'>
                            <span class='product-price'>5,50€</span>
                            <button type='button'>Acheter</button>
                        </div>
                    </div>
                </article>
            </div>
        </section>
    </main>

    <footer>
        <h3>Contacts de l'entreprise PinkWhale</h3>
        <ul id='contacts-ul'>
            <li>
                <strong>Ressources Humaines :</strong>
                <ul class='contacts2ul'>
                    <li>Email : <a href='mailto:rh@pinkwhale.fr'>rh@pinkwhale.fr</a></li>
                    <li>Téléphone : 06 51 44 66 32</li>
                </ul>
            </li>
            <li>
                <strong>Recherche et Développement (R&D) :</strong>
                <ul class='contacts2ul'>
                    <li>Email : <a href='mailto:rd@pinkwhale.fr'>rd@pinkwhale.fr</a></li>
                    <li>Téléphone : 06 51 44 66 32</li>
                </ul>
            </li>
            <li>
                <strong>Direction Administrative et Financière (DAF) :</strong>
                <ul class='contacts2ul'>
                    <li>Email : <a href='mailto:daf@pinkwhale.fr'>daf@pinkwhale.fr</a></li>
                    <li>Téléphone : 06 51 44 66 32</li>
                </ul>
            </li>
            <li>
                <strong>Marketing :</strong>
                <ul class='contacts2ul'>
                    <li>Email : <a href='mailto:marketing@pinkwhale.fr'>marketing@pinkwhale.fr</a></li>
                    <li>Téléphone : 06 51 44 66 32</li>
                </ul>
            </li>
            <li>
                <strong>Production :</strong>
                <ul class='contacts2ul'>
                    <li>Email : <a href='mailto:production@pinkwhale.fr'>production@pinkwhale.fr</a></li>
                    <li>Téléphone : 06 51 44 66 32</li>
                </ul>
            </li>
            <li>
                <strong>DSI (Direction des Systèmes d'Information) :</strong>
                <ul class='contacts2ul'>
                    <li>Email : <a href='mailto:dsi@pinkwhale.fr'>dsi@pinkwhale.fr</a></li>
                    <li>Téléphone : 06 51 44 66 32</li>
                </ul>
            </li>
        </ul>
    </footer>

    <script src='script.js'></script>
</body>

</html>"?>