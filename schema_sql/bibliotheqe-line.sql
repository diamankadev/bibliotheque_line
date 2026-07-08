
USE bibliotheque_line;

CREATE TABLE livres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(100) NOT NULL,
    auteur VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    maison_edition VARCHAR(100) NOT NULL,
    nombre_exemplaire INT NOT NULL
);

CREATE TABLE lecteurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE liste_lecteurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    lecteur_id INT NOT NULL,
    livre_id INT NOT NULL,
    date_emprunt DATE NOT NULL,
    date_retour DATE,
    FOREIGN KEY (lecteur_id) REFERENCES lecteurs(id),
    FOREIGN KEY (livre_id) REFERENCES livres(id)
);
