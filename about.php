<!doctype html>
<html lang="fr">

<head>
    <!-- Meta + structure de base -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Boisson énergétiques">
    <meta name="author" content="PinkWhale SA">
    <title>PinkWhale | Présentation</title>
    <link rel="icon" type="image/png" href="favicon.ico
    ">

    <!-- Styles globaux -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/8.0.1/normalize.min.css">
    <link rel="stylesheet" href="http://fonts.googleapis.com/css?family=Roboto">
    <link rel="stylesheet" href="style.css">

    <!-- Script jQuery -->
    <script src="https://code.jquery.com/jquery-3.12.4.min.js"></script>
</head>
<?php
date_default_timezone_set('UTC');
$name = "PinkWhale";
$creation_date = "1993";
$nombre_employes = 160;
$lieu ="Ascain";
$chiffre_affaires = 4000000;
$nb_ventes = 1500000;
$chiffre_affaires_par_vente= $chiffre_affaires / $nb_ventes;
$date_actuelle = date("Y");
$salesTarget = 1500000;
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

    <main>
        <section id='about' class='content-region'>
            <h2>Présentation de l'entreprise</h2>
            <ul>
                <li>Nom de l'entreprise : PinkWhale</li>
                <li>Statut : Organisation à but lucratif</li>
                <li>Activité : Vente de boissons énergétiques à base d'hormones d'Orques &#40;sous forme de
                    canettes&#41;</li>
                <li>Date et lieu de fondation : Ascain, France</li>
                <li>Valeurs et engagements : Produits innovants, de haute qualité, conquête du marché international,
                    stimulation de l'énergie tout en respectant l'environnement et le bien-être animal.</li>
            </ul>

            <h3>Quelques chiffres</h3>
            <ul>
                <li>Année de fabrication : <span class='italic'>",$creation_date,"</span></li>
                <li>Effectif : <span class='italic'>",$nombre_employes,"</span> salariés</li>
                <li>Ventes de l'année précédente : <span class='italic'>plus de 1,5 million</span> de ventes</li>
                <li>Nombre de ventes : ",$nb_ventes," ventes</li>
                <li>Chiffre d'affaires : <span class='italic'>",$chiffre_affaires,"€</span></li>
                <li>Chiffre d'affaires par vente : ",round($chiffre_affaires_par_vente ,$precision = 2),"</li>
                <li>Âge de l'entreprise : ",$date_actuelle-$creation_date,"</li>";
                if ($nb_ventes >= $salesTarget)
                {echo '<li>Objectif de vente atteint</li>';}
                else {echo '<li>Objectif de vente non atteint</li>';}
                if ($nb_ventes <1000000) {echo '<li>Résultats insuffisants</li>';}
                else if ($nb_ventes > 1000000 & $nb_ventes<1500000) {echo '<li>Résultats satisfaisants</li>';}
                else if ($nb_ventes >= 1500000) {echo '<li>Excellent résultat';}
            echo"
            
            </ul>
        </section>
    </main>

    <!-- Pied de page -->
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
"
?>
</html>