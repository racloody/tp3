
<?php
$name = "PinkWhale";
$subscriptionOpen = False;
$sports = array("Triathlon", "Base jumping", "Cycling", "Ultra running");
$compteur_sponso = 0;
$compteur_triathlon = 0;
$athletes = [
    [
        "name" => "Kristian",
        "sport" => "Triathlon",
        "country" => "Norway",
        "sponsored" => TRUE,
        "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTugenxL2GyE2hXTUiEAAbt6lZemUMz7WFDQA&usqp=CAU",
        "born" => 1995
    ],
    [
        "name" => "Lucy",
        "sport" => "Triathlon",
        "country" => "Great-Britain",
        "sponsored" => FALSE,
        "image" => "https://img.redbull.com/images/c_crop,x_0,y_843,h_5202,w_5202/c_fill,w_200,h_200/q_auto,f_auto/redbullcom/2021/7/22/jwzgimx0rxuuugfd0zs9/lucy-charles-barclay-2021",
        "born" => 2007
    ],
    [
        "name" => "Wout",
        "sport" => "Cycling",
        "country" => "Belgium",
        "sponsored" => FALSE,
        "image" => "https://img.redbull.com/images/c_limit,w_1500,h_1000,f_auto,q_auto/redbullcom/2022/2/23/dtryiaefmeu5covocqci/wout-van-aert-road-velo-route-belgique",
        "born" => 2018
    ]
];
$athletes[] = ["name" => "Pedro", "sport" => "Bateau", "country" => "Porto-Rico", "sponsored" => TRUE, "image" => "https://upload.wikimedia.org/wikipedia/commons/d/dd/Veliki_Viharnik.jpg?utm_source=fr.wikipedia.org&utm_campaign=index&utm_content=original","born" => 1995];



echo '
<html>
    <head>
        <title>Athletes</title>
        <link rel="stylesheet" type="text/css" href="styles-athletes.css"/>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <meta name="charset" content="UTF-8">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Roboto+Slab:wght@100..900&display=swap" rel="stylesheet">
    </head>
    <body>
    <nav>
        <div class="container">
            <div class="logo"><a href="index.php">', $name, '</a></div>

            <ul>
                ';
foreach ($sports as $sport) {
    echo '<li>';
    echo (htmlspecialchars($sport));
    echo '</li>';
}
echo '
            </ul>
            <div class="actions">
                <span>Login</span>
                ';
if ($subscriptionOpen) {
    echo '<button class="btn">Subscribe</button>';
} else {
    echo '<button class="btn-closed">Subscribtions closed</button>';
}

echo '
                
            </div>
        </div>
    </nav>
        <main>
                    ';
foreach ($athletes as $a) {
    if ($a['sponsored'] == TRUE) {
        $compteur_sponso += 1;
    }
    if ($a['sport'] == 'Triathlon') {
        $compteur_triathlon += 1;
    }
}
;
echo 'Il y a ' . $compteur_sponso . ' athlètes sponsorisé(e)(s) et ' . $compteur_triathlon . ' athlètes qui font du triathlon.';
echo '
            <div class="container">
                <div class="left">
                    <h1>
                        Be.<br/>
                        The.<br/>
                        Best.<br/>
                    </h1>
                    <div class="search" method="get">
                        <input type="text" placeholder="Find an Athlete" name="nom">
                        <button class="search-btn">Go</button>
                    </div>
                </div>
                <div class="right">';

foreach ($athletes as $a) {
    echo '<div class="item" style="background-image:
                        url(' . $a['image'] . ')">' . $a['name'] . '<br>' . $a['sport'] . '<br>' . $a['country'] . '<br>'.date("Y")-$a["born"].' ans<br>';
    if ($a['sponsored']) {
        echo 'Athlète PinkWhale';
    } else {
        echo 'Guest';
    }
    ;
    echo '</div>';
}
;


echo '</div>

                </div>
            </div>
        </main>
    </body>
    <footer>
        <ul>
            <li>All Athletes</li>
            <li>Legal notices</li>
            <li>About</li>
            <li>Contact</li>
        </ul>
    </footer>
</html>';

?>

