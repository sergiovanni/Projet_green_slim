-- ============================================================
-- NBO Store - Structure BD et données de test
-- ============================================================

-- Création de la table Articlephp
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

-- ============================================================
-- Données de test (Maillots de football)
-- ============================================================

-- Insérer des articles de test
INSERT INTO
    Articlephp (
        titre,
        description,
        prix,
        url,
        qteStocks
    )
VALUES (
        'Maillot France Domicile 2024',
        'Maillot officiel de l''équipe de France pour la saison 2024. Coupe confortable, technologie respirante.',
        89.99,
        'maillot_france.jpg',
        50
    ),
    (
        'Maillot Espagne Extérieur 2024',
        'Maillot extérieur de l''équipe d''Espagne. Design moderne avec bandes rouges et bleues.',
        79.99,
        'maillot_espagne.jpg',
        35
    ),
    (
        'Maillot Allemagne Domicile 2024',
        'Maillot traditionnel allemand noir. Coupe ergonomique et tissu de haute qualité.',
        84.99,
        'maillot_allemagne.jpg',
        28
    ),
    (
        'Maillot Italie Rose 2024',
        'Célèbre maillot rose de l''équipe italienne (Azzurri). Authentique et officiel.',
        87.99,
        'maillot_italie.jpg',
        40
    ),
    (
        'Maillot Brésil Jaune 2024',
        'Iconic yellow jersey du Brasil. Qualité premium avec broderies détaillées.',
        92.99,
        'maillot_bresil.jpg',
        60
    ),
    (
        'Maillot Argentine Bleu et Blanc 2024',
        'Légendaire maillot rayé bleu et blanc de l''Argentine. Tissu respirant et durable.',
        88.99,
        'maillot_argentine.jpg',
        45
    ),
    (
        'Maillot Portugal Extérieur 2024',
        'Maillot extérieur vert du Portugal. Design unique avec motifs géométriques.',
        76.99,
        'maillot_portugal.jpg',
        22
    ),
    (
        'Maillot Pays-Bas Orange 2024',
        'Vibrant orange néerlandais. Coupe moderne et confortable pour tous les âges.',
        81.99,
        'maillot_pays_bas.jpg',
        55
    ),
    (
        'Maillot Belgique Rouge 2024',
        'Maillot rouge de la Belgique. Qualité supérieure avec finitions premium.',
        79.99,
        'maillot_belgique.jpg',
        30
    ),
    (
        'Maillot Suède Bleu 2024',
        'Traditional Swedish blue jersey. Confortable et durable pour les vrais fans.',
        77.99,
        'maillot_suede.jpg',
        18
    );

-- ============================================================
-- Vérifier les données
-- ============================================================

-- Voir tous les articles
SELECT * FROM Articlephp;

-- Voir les articles en stock
SELECT * FROM Articlephp WHERE qteStocks > 0;

-- Voir le nombre total d'articles
SELECT COUNT(*) as total_articles FROM Articlephp;

-- Voir la valeur totale du stock
SELECT SUM(prix * qteStocks) as stock_value FROM Articlephp;

-- ============================================================
-- Opérations courantes
-- ============================================================

-- Diminuer le stock après une vente
UPDATE Articlephp SET qteStocks = qteStocks - 2 WHERE id = 1;

-- Augmenter le stock lors d'une réapprovision
UPDATE Articlephp SET qteStocks = qteStocks + 10 WHERE id = 5;

-- Modifier le prix d'un article
UPDATE Articlephp SET prix = 99.99 WHERE id = 1;

-- Mettre à jour la description
UPDATE Articlephp
SET
    description = 'Nouvelle description ici'
WHERE
    id = 1;

-- Supprimer un article
DELETE FROM Articlephp WHERE id = 10;

-- Voir les articles avec peu de stock (< 10)
SELECT * FROM Articlephp WHERE qteStocks < 10 ORDER BY qteStocks ASC;

-- Voir les articles les plus chers
SELECT * FROM Articlephp ORDER BY prix DESC LIMIT 5;

-- Voir les articles les moins chers
SELECT * FROM Articlephp ORDER BY prix ASC LIMIT 5;

-- Voir le prix moyen
SELECT AVG(prix) as prix_moyen FROM Articlephp;

-- Voir les articles rajoutés récemment
SELECT * FROM Articlephp ORDER BY created_at DESC LIMIT 5;

-- ============================================================
-- Notes pour le développement
-- ============================================================

/*
Table structure:
- id: Clé primaire auto-incrémentée
- titre: Nom du produit (VARCHAR 255)
- description: Description longue (TEXT)
- prix: Prix unitaire (DECIMAL 10,2)
- url: Nom du fichier image (VARCHAR 255)
- qteStocks: Quantité en stock (INT, >=0)
- created_at: Date de création (TIMESTAMP)
- updated_at: Date de modification (TIMESTAMP)

Points importants:
1. Les prix doivent toujours être > 0
2. Les quantités doivent toujours être >= 0
3. Les URL images doivent pointer vers /public/images/
4. Les miniatures se trouvent dans /public/images/M{filename}
5. Toujours utiliser des requêtes préparées en PHP
6. Utiliser PDO::FETCH_ASSOC pour récupérer les données
*/