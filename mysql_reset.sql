ALTER USER 'root'@'%' IDENTIFIED WITH caching_sha2_password BY 'Koulikou15!!';
ALTER USER 'root'@'localhost' IDENTIFIED WITH caching_sha2_password BY 'Koulikou15!!';
CREATE USER IF NOT EXISTS 'appuser'@'%' IDENTIFIED BY 'Koulikou15!!';
GRANT ALL PRIVILEGES ON formulaire.* TO 'appuser'@'%';
FLUSH PRIVILEGES;
