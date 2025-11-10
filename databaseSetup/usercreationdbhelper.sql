--LOCAL SETUP 

CREATE USER 'P3'@'localhost' IDENTIFIED BY 'CIS525*2025*';
GRANT ALL PRIVILEGES ON webtech_registration.* TO 'P3'@'localhost';
FLUSH PRIVILEGES;

--AWS DB INFORMATION
--mariadb
--admin
--CIS525*2025*
--vpc vpc-0577dc37fbd5e4c80
--DB Identifier: brad-byard-cis525 

--AWS SETUP

CREATE USER 'P3'@'%' IDENTIFIED BY 'CIS525*2025*';
GRANT ALL PRIVILEGES ON `webtech_registration`.* TO 'P3'@'%';
