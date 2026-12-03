<?php
$name = "PinkWhale";
$subscriptionOpen = False;
$sports = array("Triathlon", "Base jumping", "Cycling", "Ultra running");
$athletes = [[
    "name" => "Kristian", 
    "sport" => "Triathlon", 
    "country" => "Norway", 
    "sponsored" => "True"
    ],
    [
    "name" => "Lucy", 
    "sport" => "Triathlon", 
    "country" => "Great-Britain", 
    "sponsored" => "False"
    ],
    [
    "name" => "Wout", 
    "sport" => "Cycling", 
    "country" => "Belgium", 
    "sponsored" => "False"
    ]];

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
                <div class="right">
                    <div class="item" style="background-image: 
                        url(https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTugenxL2GyE2hXTUiEAAbt6lZemUMz7WFDQA&usqp=CAU)">
                    <div class="item" style="background-image:
                        url(https://img.redbull.com/images/c_crop,x_0,y_843,h_5202,w_5202/c_fill,w_200,h_200/q_auto,f_auto/redbullcom/2021/7/22/jwzgimx0rxuuugfd0zs9/lucy-charles-barclay-2021)">Lucy</div>
                    <div class="item" style="background-image:
                        url(https://img.redbull.com/images/c_limit,w_1500,h_1000,f_auto,q_auto/redbullcom/2022/2/23/dtryiaefmeu5covocqci/wout-van-aert-road-velo-route-belgique)">Wout</div>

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