CREATE DATABASE IF NOT EXISTS todolist
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE todolist;

CREATE TABLE IF NOT EXISTS tasks (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  done TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Données de test
SET NAMES utf8mb4;
INSERT INTO tasks (title, done) VALUES
  ('Lire l''énoncé de l''exercice', 1),
  ('Créer le modèle Task', 0),
  ('Tester le routage', 0);
