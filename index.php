<!doctype html>
<html lang="fr">

<head>
  <!-- Meta + compatibilité navigateur -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Boisson énergétiques">
  <meta name="author" content="PinkWhale SA">
  <title>PinkWhale | Accueil</title>
  <link rel="icon" type="image/png" href="favicon.ico
  ">

  <!-- Feuilles de style -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/8.0.1/normalize.min.css">
  <link rel="stylesheet" href="http://fonts.googleapis.com/css?family=Roboto">
  <link rel="stylesheet" href="style.css">

  <!-- Bibliothèque JavaScript -->
  <script src="https://code.jquery.com/jquery-3.12.4.min.js"></script>
</head>
<?php
$name = "PinkWhale";
$creation_date = "1993";
$nombre_employes = 160;
$lieu ="Ascain";
$chiffre_affaires = 4000000;
$nb_ventes = 1500000;
$chiffre_affaires_par_vente= $chiffre_affaires / $nb_ventes;

echo"
<body>
  <!-- En-tête du site -->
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

  <!-- Contenu principal -->
  <main>
    <section id='home' class='content-region'>
      <h2>Accueil</h2>
      <p>
        Retrouvez nos vidéos sur <a href = 'youtube.com' target='_blank' rel='noreferrer'>Youtube</a>
        et découvrez Pink Whale !
      </p>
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
</body>"
?>
</html>