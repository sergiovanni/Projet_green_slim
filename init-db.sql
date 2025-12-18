-- Script pour créer la table Articlephp dans Vente_maillot
-- Exécutez ce script dans votre MySQL

USE vente_maillot;

CREATE TABLE IF NOT EXISTS Articlephp (
    id INT PRIMARY KEY AUTO_INCREMENT,
    titre VARCHAR(255) NOT NULL,
    description TEXT,
    prix DECIMAL(10, 2) NOT NULL,
    url VARCHAR(255),
    qteStocks INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insérer des données de test si la table est vide
INSERT IGNORE INTO
    Articlephp (
        id,
        titre,
        description,
        prix,
        url,
        qteStocks
    )
VALUES (
        1,
        'Maillot France Domicile 2024',
        'Maillot officiel de l''équipe de France. Coupe confortable, technologie respirante.',
        89.99,
        'maillot_france.jpg',
        50
    ),
    (
        2,
        'Maillot Espagne Extérieur 2024',
        'Maillot extérieur de l''équipe d''Espagne. Design moderne avec bandes rouges et bleues.',
        79.99,
        'maillot_espagne.jpg',
        35
    ),
    (
        3,
        'Maillot Allemagne Domicile 2024',
        'Maillot traditionnel allemand noir. Coupe ergonomique et tissu de haute qualité.',
        84.99,
        'maillot_allemagne.jpg',
        28
    ),
    (
        4,
        'Maillot Italie Rose 2024',
        'Célèbre maillot rose de l''équipe italienne (Azzurri). Authentique et officiel.',
        87.99,
        'maillot_italie.jpg',
        40
    ),
    (
        5,
        'Maillot Brésil Jaune 2024',
        'Iconic yellow jersey du Brasil. Qualité premium avec broderies détaillées.',
        92.99,
        'maillot_bresil.jpg',
        60
    );

-- Vérifier les données
SELECT * FROM Articlephp;