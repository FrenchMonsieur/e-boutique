INSERT INTO
    dealers (
        username,
        company_name,
        email,
        password
    )
VALUES (
        'techstore_fr',
        'TechStore France',
        'contact@techstore-fr.test',
        '$2y$10$jAF5gKVlhw8sATfFeN.YqODEyZWbSTc49XLQIqWxcF8ava1NTWHhu'
    ),
    (
        'bookmarket',
        'BookMarket',
        'admin@bookmarket.test',
        '$2y$10$jAF5gKVlhw8sATfFeN.YqODEyZWbSTc49XLQIqWxcF8ava1NTWHhu'
    ),
    (
        'homeplus_shop',
        'HomePlus Shop',
        'service@homeplus-shop.test',
        '$2y$10$jAF5gKVlhw8sATfFeN.YqODEyZWbSTc49XLQIqWxcF8ava1NTWHhu'
    ),
    (
        'gaming_universe',
        'Gaming Universe',
        'contact@gaming-universe.test',
        '$2y$10$jAF5gKVlhw8sATfFeN.YqODEyZWbSTc49XLQIqWxcF8ava1NTWHhu'
    ),
    (
        'smartchoice_store',
        'SmartChoice Store',
        'admin@smartchoice-store.test',
        '$2y$10$jAF5gKVlhw8sATfFeN.YqODEyZWbSTc49XLQIqWxcF8ava1NTWHhu'
    ),
    (
        'media_corner',
        'Media Corner',
        'hello@media-corner.test',
        '$2y$10$jAF5gKVlhw8sATfFeN.YqODEyZWbSTc49XLQIqWxcF8ava1NTWHhu'
    ),
    (
        'dailybuy_fr',
        'DailyBuy France',
        'contact@dailybuy-fr.test',
        '$2y$10$jAF5gKVlhw8sATfFeN.YqODEyZWbSTc49XLQIqWxcF8ava1NTWHhu'
    ),
    (
        'electrohouse',
        'ElectroHouse',
        'service@electrohouse.test',
        '$2y$10$jAF5gKVlhw8sATfFeN.YqODEyZWbSTc49XLQIqWxcF8ava1NTWHhu'
    ),
    (
        'topdeal_market',
        'TopDeal Market',
        'admin@topdeal-market.test',
        '$2y$10$jAF5gKVlhw8sATfFeN.YqODEyZWbSTc49XLQIqWxcF8ava1NTWHhu'
    ),
    (
        'clicknshop',
        'ClickNShop',
        'contact@clicknshop.test',
        '$2y$10$jAF5gKVlhw8sATfFeN.YqODEyZWbSTc49XLQIqWxcF8ava1NTWHhu'
    ),
    (
        'nextgen_boutique',
        'NextGen Boutique',
        'hello@nextgen-boutique.test',
        '$2y$10$jAF5gKVlhw8sATfFeN.YqODEyZWbSTc49XLQIqWxcF8ava1NTWHhu'
    ),
    (
        'urban_select',
        'Urban Select',
        'service@urban-select.test',
        '$2y$10$jAF5gKVlhw8sATfFeN.YqODEyZWbSTc49XLQIqWxcF8ava1NTWHhu'
    );

INSERT INTO
    categories (nom, description)
VALUES (
        'Informatique',
        'Ordinateurs, composants, accessoires USB, claviers, souris et équipements informatiques.'
    ),
    (
        'Smartphones',
        'Téléphones mobiles, coques, chargeurs, protections et accessoires associés.'
    ),
    (
        'TV & Son',
        'Téléviseurs, enceintes, casques audio, barres de son et équipements multimédia.'
    ),
    (
        'Gaming',
        'Consoles, jeux vidéo, manettes, accessoires gaming et produits pour joueurs.'
    ),
    (
        'Livres',
        'Romans, BD, mangas, livres scolaires, professionnels et culture générale.'
    ),
    (
        'Papeterie & Bureau',
        'Fournitures scolaires, cahiers, stylos, imprimantes et accessoires de bureau.'
    ),
    (
        'Maison',
        'Produits utiles pour la maison, rangement, décoration et petit équipement domestique.'
    ),
    (
        'Cuisine',
        'Ustensiles, petit électroménager, accessoires de cuisson et articles de cuisine.'
    ),
    (
        'Électroménager',
        'Appareils pour l’entretien, la cuisson, le lavage et le confort de la maison.'
    ),
    (
        'Beauté & Santé',
        'Produits de soin, hygiène, bien-être et accessoires du quotidien.'
    ),
    (
        'Jouets',
        'Jeux, jouets, loisirs créatifs et produits pour enfants.'
    ),
    (
        'Sport & Loisirs',
        'Matériel de sport, accessoires fitness, plein air et loisirs.'
    ),
    (
        'Mode',
        'Vêtements, chaussures, sacs et accessoires de mode.'
    ),
    (
        'Accessoires',
        'Petits objets utiles, accessoires variés, gadgets et équipements complémentaires.'
    ),
    (
        'Culture & Multimédia',
        'Films, musique, produits culturels et contenus multimédias.'
    );

INSERT INTO
    products (
        category_id,
        dealer_name,
        nom,
        description,
        prix,
        quantity
    )
VALUES (
        1,
        'TechStore France',
        'PC Portable NovaBook 15',
        'Ordinateur portable 15 pouces pour bureautique, navigation web et travail quotidien.',
        649.99,
        12
    ),
    (
        1,
        'NextGen Boutique',
        'Clavier mécanique RGB',
        'Clavier mécanique avec rétroéclairage RGB et touches résistantes pour jeu et saisie.',
        89.90,
        25
    ),
    (
        2,
        'SmartChoice Store',
        'Smartphone PixelOne X',
        'Smartphone 128 Go avec écran OLED et double capteur photo.',
        499.99,
        18
    ),
    (
        2,
        'DailyBuy France',
        'Chargeur rapide USB-C 30W',
        'Chargeur secteur compatible smartphone et tablette avec charge rapide.',
        24.99,
        40
    ),
    (
        3,
        'Media Corner',
        'Casque audio Bluetooth WaveSound',
        'Casque sans fil avec réduction de bruit légère et autonomie longue durée.',
        79.99,
        20
    ),
    (
        3,
        'ElectroHouse',
        'Barre de son HomeCinema S200',
        'Barre de son compacte pour téléviseur avec connexion Bluetooth.',
        149.99,
        10
    ),
    (
        4,
        'Gaming Universe',
        'Manette Pro GX',
        'Manette ergonomique compatible PC avec vibrations et connexion USB.',
        59.99,
        30
    ),
    (
        4,
        'Gaming Universe',
        'Chaise gaming StormSeat',
        'Chaise gaming réglable avec accoudoirs et coussins lombaires.',
        189.99,
        8
    ),
    (
        5,
        'BookMarket',
        'Roman Les Ombres du Futur',
        'Roman de science-fiction grand format pour amateurs d aventures futuristes.',
        19.90,
        35
    ),
    (
        6,
        'BookMarket',
        'Lot de 10 cahiers A4',
        'Pack de cahiers grands formats pour école, prise de notes et organisation.',
        14.50,
        50
    ),
    (
        7,
        'HomePlus Shop',
        'Lampe de bureau moderne',
        'Lampe LED design pour bureau ou chambre avec intensité agréable.',
        34.99,
        16
    ),
    (
        8,
        'HomePlus Shop',
        'Set de poêles inox 3 pièces',
        'Ensemble de poêles inox adaptées à une utilisation quotidienne en cuisine.',
        69.99,
        11
    ),
    (
        9,
        'ElectroHouse',
        'Aspirateur Compact CleanMax',
        'Aspirateur compact pour sols durs et tapis avec sac amovible.',
        119.99,
        9
    ),
    (
        14,
        'ClickNShop',
        'Sac à dos urbain',
        'Sac à dos polyvalent pour cours, travail ou déplacements quotidiens.',
        44.90,
        22
    ),
    (
        15,
        'Media Corner',
        'Coffret 3 films classiques',
        'Sélection de trois films incontournables pour les amateurs de cinéma.',
        29.99,
        14
    );

INSERT INTO
    products (
        category_id,
        dealer_name,
        nom,
        description,
        prix,
        quantity
    )
VALUES (
        1,
        'TechStore France',
        'Écran Full HD 24 pouces',
        'Moniteur 24 pouces adapté au travail bureautique, à la navigation web et au multimédia.',
        139.99,
        15
    ),
    (
        1,
        'NextGen Boutique',
        'Souris sans fil SilentClick',
        'Souris ergonomique sans fil avec clic silencieux et connexion USB.',
        29.90,
        28
    ),
    (
        2,
        'SmartChoice Store',
        'Tablette SmartTab 10',
        'Tablette tactile 10 pouces idéale pour le web, les vidéos et les applications du quotidien.',
        219.99,
        13
    ),
    (
        2,
        'DailyBuy France',
        'Coque renforcée pour smartphone',
        'Coque de protection antichoc pour téléphone avec finition sobre et prise en main confortable.',
        12.99,
        45
    ),
    (
        3,
        'Media Corner',
        'Enceinte Bluetooth PocketBeat',
        'Petite enceinte sans fil portable avec autonomie adaptée aux déplacements.',
        39.99,
        24
    ),
    (
        3,
        'ElectroHouse',
        'Téléviseur LED 43 pouces',
        'Téléviseur 43 pouces Full HD pour films, séries et chaînes du quotidien.',
        329.99,
        7
    ),
    (
        4,
        'Gaming Universe',
        'Tapis de souris XXL gamer',
        'Grand tapis de souris conçu pour clavier et souris avec surface fluide.',
        22.90,
        32
    ),
    (
        4,
        'Gaming Universe',
        'Micro casque gamer Vortex',
        'Casque-micro filaire pour communication en jeu et sessions longues.',
        64.99,
        19
    ),
    (
        5,
        'BookMarket',
        'Manga Chroniques d Acier Tome 1',
        'Premier tome d une série manga orientée action et aventure.',
        7.95,
        60
    ),
    (
        6,
        'BookMarket',
        'Agenda semainier scolaire',
        'Agenda pratique pour l organisation des cours, devoirs et rendez-vous.',
        9.50,
        38
    ),
    (
        7,
        'HomePlus Shop',
        'Étagère murale décorative',
        'Étagère compacte pour rangement léger et décoration intérieure.',
        27.99,
        17
    ),
    (
        8,
        'HomePlus Shop',
        'Bouilloire inox 1,7 L',
        'Bouilloire électrique en inox pour eau chaude rapide au quotidien.',
        36.90,
        14
    ),
    (
        9,
        'ElectroHouse',
        'Machine à café filtre EasyBrew',
        'Cafetière simple d utilisation pour préparer plusieurs tasses rapidement.',
        54.99,
        10
    ),
    (
        13,
        'Urban Select',
        'Sweat à capuche unisexe',
        'Sweat confortable à coupe classique pour usage quotidien.',
        39.90,
        21
    ),
    (
        14,
        'ClickNShop',
        'Montre digitale sport',
        'Montre légère avec affichage digital et fonctions de base pour le quotidien.',
        24.99,
        26
    );