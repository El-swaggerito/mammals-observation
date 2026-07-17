USE scottish_mammals;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS observations;
DROP TABLE IF EXISTS species;
DROP TABLE IF EXISTS users;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE species (
    gbif_species_key VARCHAR(100) PRIMARY KEY,
    species_name VARCHAR(255),
    common_name VARCHAR(255),
    iucn_red_list_category VARCHAR(100),
    body_mass_kg VARCHAR(50),
    dietary_category VARCHAR(100),
    uk_protection_status VARCHAR(255),
    habitat VARCHAR(255),
    image_url TEXT
);

INSERT INTO species 
(gbif_species_key, species_name, common_name, iucn_red_list_category, body_mass_kg, dietary_category, uk_protection_status, habitat, image_url)
VALUES
(
    'red-deer',
    'Cervus elaphus',
    'Red Deer',
    'Least Concern',
    '110-240',
    'Herbivore',
    'Protected',
    'Highland glens, forests, and open moors',
    'https://commons.wikimedia.org/wiki/Special:Redirect/file/Red_deer_stag.jpg'
),
(
    'scottish-wildcat',
    'Felis silvestris silvestris',
    'Scottish Wildcat',
    'Critically Endangered',
    '3.7-7.2',
    'Carnivore',
    'Protected',
    'Woodland margins and remote glens',
    'https://commons.wikimedia.org/wiki/Special:Redirect/file/Scottish_wildcat_%26_kitten.jpg'
),
(
    'red-squirrel',
    'Sciurus vulgaris',
    'Red Squirrel',
    'Endangered (UK)',
    '0.25-0.35',
    'Herbivore',
    'Protected',
    'Coniferous and broadleaf woodlands',
    'https://commons.wikimedia.org/wiki/Special:Redirect/file/Squirrel_posing.jpg'
),
(
    'pine-marten',
    'Martes martes',
    'Pine Marten',
    'Recovering',
    '1.0-1.7',
    'Omnivore',
    'Protected',
    'Mature native woodlands',
    'https://commons.wikimedia.org/wiki/Special:Redirect/file/Pine_Marten_%285922622659%29.jpg'
),
(
    'european-otter',
    'Lutra lutra',
    'European Otter',
    'Near Threatened',
    '7-12',
    'Carnivore',
    'Protected',
    'Rivers, lochs, and coastal areas',
    'https://commons.wikimedia.org/wiki/Special:Redirect/file/European_Otter.jpg'
),
(
    'grey-seal',
    'Halichoerus grypus',
    'Grey Seal',
    'Least Concern',
    '150-310',
    'Carnivore',
    'Protected',
    'Coastal waters and rocky shores',
    'https://commons.wikimedia.org/wiki/Special:Redirect/file/Grey_seal_animal_halichoerus_grypus.jpg'
),
(
    'badger',
    'Meles meles',
    'Badger',
    'Least Concern',
    '7-13',
    'Omnivore',
    'Protected',
    'Deciduous woodlands and open fields',
    'https://commons.wikimedia.org/wiki/Special:Redirect/file/European_Badger_-_Meles_meles_-_Scotland_%2853260881618%29.jpg'
),
(
    'mountain-hare',
    'Lepus timidus',
    'Mountain Hare',
    'Near Threatened',
    '2.5-4',
    'Herbivore',
    'Protected',
    'High altitude moors and mountain slopes',
    'https://commons.wikimedia.org/wiki/Special:Redirect/file/Lepus_timidus_01-cropped.jpg'
),
(
    'red-fox',
    'Vulpes vulpes',
    'Red Fox',
    'Least Concern',
    '5-10',
    'Omnivore',
    'Protected',
    'Diverse habitats from mountains to urban areas',
    'https://commons.wikimedia.org/wiki/Special:Redirect/file/Red_Fox_%28Vulpes_vulpes%29_-British_Wildlife_Centre-8.jpg'
);

CREATE TABLE observations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    gbif_species_key VARCHAR(100),
    user_id INT NULL,
    locality VARCHAR(255),
    individual_count INT NULL,
    latitude DECIMAL(9,6) NULL,
    longitude DECIMAL(9,6) NULL,
    observation_date DATE NULL,
    FOREIGN KEY (gbif_species_key) REFERENCES species(gbif_species_key)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
);

INSERT INTO observations 
(gbif_species_key, user_id, locality, individual_count, latitude, longitude, observation_date) 
VALUES
('red-deer', NULL, 'Cairngorms National Park', 12, 57.0768, -3.5186, '2024-03-15'),
('scottish-wildcat', NULL, 'Angus Glens', 1, 56.8833, -3.0167, '2024-01-05'),
('red-squirrel', NULL, 'Loch Lomond', 4, 56.1052, -4.6297, '2024-04-10'),
('european-otter', NULL, 'Isle of Mull', 1, 56.4394, -6.0010, '2024-03-20'),
('pine-marten', NULL, 'Inverness', 1, 57.4778, -4.2247, '2024-02-14'),
('grey-seal', NULL, 'Aberdeen', 8, 57.1497, -2.0943, '2024-04-05'),
('badger', NULL, 'Edinburgh', 2, 55.9533, -3.1883, NULL),
('mountain-hare', NULL, 'Isle of Skye', NULL, 57.4124, -6.1963, '2024-01-22'),
('red-fox', NULL, NULL, 1, 55.6000, -2.8000, '2024-04-18');