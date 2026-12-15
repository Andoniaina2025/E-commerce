CREATE TABLE IF NOT EXISTS categories (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom VARCHAR(100) NOT NULL
);

INSERT INTO categories (nom) VALUES ('Men''s');
INSERT INTO categories (nom) VALUES ('Women''s');
INSERT INTO categories (nom) VALUES ('Kids');