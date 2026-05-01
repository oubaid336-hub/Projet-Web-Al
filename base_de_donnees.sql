CREATE TABLE utilisateurs (
    id           SERIAL PRIMARY KEY,
    nom          VARCHAR(100) NOT NULL,
    email        VARCHAR(150) UNIQUE NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL
);

CREATE TABLE produits (
    id          SERIAL PRIMARY KEY,
    nom         VARCHAR(100) NOT NULL,
    prix        DECIMAL(10,2) NOT NULL,
    description TEXT,
    stock       INT DEFAULT 0
);

CREATE TABLE commandes (
    id             SERIAL PRIMARY KEY,
    utilisateur_id INT REFERENCES utilisateurs(id),
    date_commande  TIMESTAMP DEFAULT NOW(),
    total          DECIMAL(10,2),
    statut         VARCHAR(50) DEFAULT 'en attente'
);

CREATE TABLE lignes_commande (
    id            SERIAL PRIMARY KEY,
    commande_id   INT REFERENCES commandes(id),
    produit_id    INT REFERENCES produits(id),
    quantite      INT NOT NULL,
    prix_unitaire DECIMAL(10,2) NOT NULL
);

INSERT INTO utilisateurs (nom, email, mot_de_passe) VALUES
('Admin', 'Admin@test.com', '$2y$10$MQ2yCUzZs5HuxxjPGO4uV..KaUdfE5FrbYHWvWtZTcHJHBsiL4pxq');

INSERT INTO produits (nom, prix, description, stock) VALUES
('Laptop Pro 15"',   1200.00, 'Ordinateur portable haute performance', 10),
('Souris Sans Fil',    25.00, 'Souris ergonomique Bluetooth',          50),
('Clavier Mécanique',  85.00, 'Clavier rétroéclairé RGB',              30),
('Écran 27 pouces',   350.00, 'Moniteur Full HD 144Hz',                15),
('Casque Audio',       60.00, 'Casque stéréo avec micro intégré',      40);
