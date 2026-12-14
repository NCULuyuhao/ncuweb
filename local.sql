-- Reconstructed empty demo tables for local development only.
CREATE TABLE `user` (
 id INT AUTO_INCREMENT PRIMARY KEY, uname VARCHAR(255), username VARCHAR(64) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL, school VARCHAR(255), country INT, profession VARCHAR(32)
);
CREATE TABLE point (country INT PRIMARY KEY, develop INT DEFAULT 0, protect INT DEFAULT 0);
INSERT INTO point(country) VALUES (1),(2),(3),(4),(5),(6),(7),(8),(9),(10);
CREATE TABLE `index` (id INT PRIMARY KEY);
CREATE TABLE busform (
 id INT, location TEXT, type TEXT, text1 TEXT, round TEXT, createtime TEXT, profession TEXT,
 country INT, type2 TEXT, `DO` TEXT, BOD5 TEXT, SS TEXT, NH3N TEXT, RPI TEXT, text2 TEXT,
 type3 TEXT, text3 TEXT, type4 TEXT
);
CREATE TABLE busform1 LIKE busform;
CREATE TABLE busform2 LIKE busform;
CREATE TABLE conform LIKE busform;
CREATE TABLE conform1 LIKE busform;
CREATE TABLE conform2 LIKE busform;
CREATE TABLE goverform LIKE busform;
CREATE TABLE goverform1 LIKE busform;
CREATE TABLE goverform2 LIKE busform;
CREATE TABLE unbuscomform LIKE busform;
ALTER TABLE unbuscomform ADD concase TEXT, ADD why TEXT;
CREATE TABLE unconcomform LIKE unbuscomform;
CREATE TABLE buscomform (country INT, buscase TEXT, location TEXT, type TEXT, type2 TEXT, text2 TEXT);
CREATE TABLE concompleteform (country INT, concase TEXT, location TEXT, type TEXT, type2 TEXT, text2 TEXT);
