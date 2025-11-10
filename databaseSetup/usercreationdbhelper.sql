CREATE USER 'P3'@'localhost' IDENTIFIED BY 'P3';

GRANT ALL PRIVILEGES ON webtech_registration.* TO 'P3'@'localhost';

FLUSH PRIVILEGES;
