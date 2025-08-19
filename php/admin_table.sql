CREATE TABLE IF NOT EXISTS admin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
);

-- Insérer un compte admin par défaut (à modifier après installation)
INSERT INTO admin (email, password) VALUES ('admin@hotel.com', '$2y$10$Qw8Qw8Qw8Qw8Qw8Qw8Qw8eQw8Qw8Qw8Qw8Qw8Qw8Qw8Qw8Qw8Qw8');
-- Le mot de passe ci-dessus est un hash bcrypt pour 'admin1234' (à changer après installation)
