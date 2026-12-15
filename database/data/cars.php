<?php

// Catalogue de départ : sert au seeder MySQL et de secours si la base n'est pas joignable.
return [
    [
        'slug' => 'byd-sealion-07', 'brand' => 'BYD', 'model' => 'Sealion 07', 'year' => 2025,
        'price' => 32500000, 'mileage' => 0, 'fuel' => 'Électrique', 'transmission' => 'Automatique',
        'body_type' => 'SUV coupé', 'power_hp' => 530, 'range_km' => 502, 'seats' => 5,
        'color_name' => 'Gris Aurore', 'color_hex' => '#c9c4bc', 'image' => 'images/cars/byd-front.jpg',
        'featured' => true, 'stock' => 2,
        'description' => "SUV coupé 100 % électrique, transmission intégrale, phares LED effilés et intérieur premium. Recharge rapide, garantie batterie et livraison immédiate à Abidjan.",
        'features' => ['Transmission intégrale', 'Toit panoramique', 'Écran rotatif 15,6"', 'Recharge rapide 230 kW', 'Caméra 360°', 'Sièges ventilés'],
    ],
    [
        'slug' => 'byd-sealion-05-dmi', 'brand' => 'BYD', 'model' => 'Sealion 05 DM-i', 'year' => 2025,
        'price' => 21900000, 'mileage' => 0, 'fuel' => 'Hybride rechargeable', 'transmission' => 'Automatique',
        'body_type' => 'SUV', 'power_hp' => 218, 'range_km' => 1100, 'seats' => 5,
        'color_name' => 'Blanc Glacier', 'color_hex' => '#e6e6e3', 'image' => 'images/cars/byd-rear.jpg',
        'featured' => true, 'stock' => 3,
        'description' => "Hybride rechargeable DM-i : roulez en électrique en ville et partez loin sans stress grâce à plus de 1 000 km d'autonomie combinée.",
        'features' => ['Hybride DM-i', 'Feux arrière traversants', 'Hayon électrique', 'Apple CarPlay / Android Auto', 'Régulateur adaptatif'],
    ],
    [
        'slug' => 'changan-cs75-plus', 'brand' => 'Changan', 'model' => 'CS75 Plus', 'year' => 2025,
        'price' => 18500000, 'mileage' => 0, 'fuel' => 'Essence', 'transmission' => 'Automatique',
        'body_type' => 'SUV', 'power_hp' => 188, 'range_km' => null, 'seats' => 5,
        'color_name' => 'Noir Onyx', 'color_hex' => '#121316', 'image' => 'images/cars/black-suv.jpg',
        'featured' => true, 'stock' => 2,
        'description' => "SUV familial au design affirmé : calandre chromée, jantes alliage 19\" et équipements haut de gamme à un prix imbattable.",
        'features' => ['Moteur 2.0 turbo', 'Jantes 19"', 'Sellerie cuir', 'Démarrage sans clé', 'Caméra de recul'],
    ],
    [
        'slug' => 'suv-electrique-bleu-acier', 'brand' => 'Nouvel arrivage', 'model' => 'SUV électrique Bleu Acier', 'year' => 2025,
        'price' => 24900000, 'mileage' => 0, 'fuel' => 'Électrique', 'transmission' => 'Automatique',
        'body_type' => 'SUV', 'power_hp' => 245, 'range_km' => 520, 'seats' => 5,
        'color_name' => 'Bleu Acier', 'color_hex' => '#4f5d6e', 'image' => 'images/cars/grey-suv.jpg',
        'featured' => true, 'stock' => 1,
        'description' => "SUV électrique tout juste arrivé : signature lumineuse LED, jantes bi-ton et grand écran central. Disponible à l'essai sur rendez-vous.",
        'features' => ['Jantes bi-ton 19"', 'Signature LED', 'Grand écran tactile', 'Aide au stationnement', 'Recharge domestique incluse'],
    ],
];
