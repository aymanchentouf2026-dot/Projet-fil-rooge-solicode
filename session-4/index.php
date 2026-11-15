
<?php

$demandes = [
    [
        "id" => "ATL-2048",
        "depart" => "Casablanca",
        "arrivee" => "Marrakech",
        "type" => "Routier",
        "marchandise" => "Équipements",
        "poids" => "12 tonnes",
        "date" => "22 oct. 2026",
        "budget" => "À proposer",
        "status" => "Ouverte",
        "icon" => "fa-arrow-right"
    ],
    [
        "id" => "ATL-2047",
        "depart" => "Rabat",
        "arrivee" => "Tanger",
        "type" => "Express",
        "marchandise" => "Colis prioritaires",
        "poids" => "1,5 tonne",
        "date" => "21 oct. 2026",
        "budget" => "À proposer",
        "status" => "Ouverte",
        "icon" => "fa-arrow-right"
    ],
    [
        "id" => "ATL-2046",
        "depart" => "Tanger Med",
        "arrivee" => "Marseille",
        "type" => "Maritime",
        "marchandise" => "Équipements",
        "poids" => "12 tonnes",
        "date" => "25 oct. 2026",
        "budget" => "À proposer",
        "status" => "À confirmer",
        "icon" => "fa-ship"
    ],
    [
        "id" => "ATL-2045",
        "depart" => "Agadir",
        "arrivee" => "Casablanca",
        "type" => "Routier",
        "marchandise" => "Produits alimentaires",
        "poids" => "6 tonnes",
        "date" => "23 oct. 2026",
        "budget" => "À proposer",
        "status" => "Ouverte",
        "icon" => "fa-arrow-right"
    ]
];

$filtres = [
    "Toutes",
    "Routier",
    "Express",
    "Maritime"
];

require 'index-template.php';

?>
