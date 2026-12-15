DROP TABLE IF EXISTS produit;
DROP TABLE IF EXISTS categorie;

CREATE TABLE categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL
);

DROP TABLE IF EXISTS produit;

CREATE TABLE produit (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prix REAL NOT NULL,
    description TEXT,
    note INTEGER NOT NULL DEFAULT 5,
    photo TEXT,
    categorie_id INTEGER NOT NULL,
    FOREIGN KEY (categorie_id) REFERENCES categorie(id)
);

INSERT INTO categorie (nom) VALUES ('Men''s'), ('Women''s'), ('Kid''s');

INSERT INTO produit (nom, prix, description, note, photo, categorie_id) VALUES
('Classic Spring', 120, 'Une tenue légère et élégante pour le printemps, confortable toute la journée.', 5, 'men-01.jpg', 1),
('Air Force 1 X', 90, 'Des baskets robustes au style urbain, faciles à associer avec tout.', 4, 'men-02.jpg', 1),
('Love Nana 20', 150, 'Une pièce haut de gamme, coupe moderne et finitions soignées.', 5, 'men-03.jpg', 1),
('New Green Jacket', 75, 'Une veste verte chaude et résistante pour les journées fraîches.', 4, 'women-01.jpg', 2),
('Classic Dress', 45, 'Une robe simple et intemporelle qui convient à toutes les occasions.', 3, 'women-02.jpg', 2),
('Spring Collection', 130, 'La collection de printemps : couleurs douces et tissus respirants.', 5, 'women-03.jpg', 2),
('School Collection', 80, 'Un ensemble pratique et solide pour la rentrée des classes.', 4, 'kid-01.jpg', 3),
('Summer Cap', 12, 'Une casquette légère qui protège du soleil pendant les vacances.', 3, 'kid-02.jpg', 3),
('Classic Kid', 30, 'Une tenue confortable pour jouer toute la journée.', 4, 'kid-03.jpg', 3);
