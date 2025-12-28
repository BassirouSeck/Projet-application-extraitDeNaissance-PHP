-- =========================================
-- Base de données : obcsdb
-- Système de Certificat de Naissance en ligne
-- =========================================

CREATE DATABASE IF NOT EXISTS obcsdb
  DEFAULT CHARACTER SET utf8
  DEFAULT COLLATE utf8_general_ci;

USE obcsdb;

-- =========================================
-- Table : tbluser (citoyens)
-- =========================================
CREATE TABLE tbluser (
  ID INT AUTO_INCREMENT PRIMARY KEY,
  FirstName VARCHAR(100) NOT NULL,
  LastName VARCHAR(100) NOT NULL,
  MobileNumber VARCHAR(20) NOT NULL,
  Email VARCHAR(150),
  Password VARCHAR(255),
  ProfileImage VARCHAR(255),
  RegDate TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- =========================================
-- Table : tbladmin (agents / admin)
-- =========================================
CREATE TABLE tbladmin (
  ID INT AUTO_INCREMENT PRIMARY KEY,
  UserName VARCHAR(100) NOT NULL UNIQUE,
  Password VARCHAR(255) NOT NULL,
  AdminName VARCHAR(150),
  Email VARCHAR(150),
  CreationDate TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Admin par défaut (login : admin / mot de passe : admin123)
INSERT INTO tbladmin (UserName, Password)
VALUES ('admin', MD5('admin123'));

-- =========================================
-- Table : tblapplication (demandes)
-- =========================================
CREATE TABLE tblapplication (
  ID INT AUTO_INCREMENT PRIMARY KEY,
  UserID INT NOT NULL,
  ApplicationID BIGINT NOT NULL,
  DateofBirth DATE NOT NULL,
  Gender ENUM('M','F') NOT NULL,
  FullName VARCHAR(150) NOT NULL,
  PlaceofBirth VARCHAR(150) NOT NULL,
  NameOfMother VARCHAR(150) NOT NULL,
  NameofFather VARCHAR(150) NOT NULL,
  PermanentAdd VARCHAR(255) NOT NULL,
  MobileNumber VARCHAR(20) NOT NULL,
  Email VARCHAR(150),
  numero_cni_pere VARCHAR(50),
  numero_cni_mere VARCHAR(50),
  date_nais_parent DATE,
  date_nais_mere DATE,
  lieu_nais_pere VARCHAR(150),
  lieu_nais_mere VARCHAR(150),
  Status VARCHAR(50) DEFAULT 'Pending',
  ApplyDate TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

  CONSTRAINT fk_user_application
    FOREIGN KEY (UserID)
    REFERENCES tbluser(ID)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Index utiles
CREATE INDEX idx_application_id ON tblapplication(ApplicationID);
CREATE INDEX idx_user_id ON tblapplication(UserID);
