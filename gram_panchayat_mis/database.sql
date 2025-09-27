CREATE DATABASE gram_panchayat_mis;
USE gram_panchayat_mis;

CREATE TABLE users (
    UserID INT AUTO_INCREMENT PRIMARY KEY,
    FullName VARCHAR(100) NOT NULL,
    Email VARCHAR(100) UNIQUE NOT NULL,
    Password VARCHAR(255) NOT NULL,
    Gender ENUM('Male', 'Female', 'Other') NOT NULL,
    AadhaarNumber VARCHAR(12) UNIQUE NOT NULL,
    Role ENUM('Citizen', 'Sarpanch', 'Deputy Sarpanch', 'Member', 'Admin') NOT NULL,
    CreatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE certificates (
    CertificateID INT AUTO_INCREMENT PRIMARY KEY,
    UserID INT,
    CertificateType VARCHAR(50) NOT NULL,
    Status ENUM('Pending', 'Approved', 'Rejected') DEFAULT 'Pending',
    ApplicationDate DATE NOT NULL,
    IssueDate DATE,
    VerifiedBy INT,
    FOREIGN KEY (UserID) REFERENCES users(UserID),
    FOREIGN KEY (VerifiedBy) REFERENCES users(UserID)
);

CREATE TABLE complaints (
    ComplaintID INT AUTO_INCREMENT PRIMARY KEY,
    UserID INT,
    ComplaintType VARCHAR(100) NOT NULL,
    Description TEXT NOT NULL,
    Status ENUM('Filed', 'In Progress', 'Resolved') DEFAULT 'Filed',
    DateFiled DATE NOT NULL,
    ResolvedBy INT,
    FOREIGN KEY (UserID) REFERENCES users(UserID),
    FOREIGN KEY (ResolvedBy) REFERENCES users(UserID)
);

CREATE TABLE schemes (
    SchemeID INT AUTO_INCREMENT PRIMARY KEY,
    SchemeName VARCHAR(255) NOT NULL,
    Description TEXT,
    StartDate DATE,
    EndDate DATE
);

CREATE TABLE scheme_applications (
    ApplicationID INT AUTO_INCREMENT PRIMARY KEY,
    UserID INT,
    SchemeID INT,
    ApplicationDate DATE NOT NULL,
    Status ENUM('Pending', 'Approved', 'Rejected') DEFAULT 'Pending',
    VerifiedBy INT,
    FOREIGN KEY (UserID) REFERENCES users(UserID),
    FOREIGN KEY (SchemeID) REFERENCES schemes(SchemeID),
    FOREIGN KEY (VerifiedBy) REFERENCES users(UserID)
);

CREATE TABLE documents (
    DocumentID INT AUTO_INCREMENT PRIMARY KEY,
    UserID INT,
    RelatedID INT,
    RelatedType ENUM('Certificate', 'Scheme', 'Profile') NOT NULL,
    FileName VARCHAR(255) NOT NULL,
    FilePath VARCHAR(255) NOT NULL,
    UploadDate TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (UserID) REFERENCES users(UserID)
);

-- Insert a default Admin user
INSERT INTO `users` (`FullName`, `Email`, `Password`, `Gender`, `AadhaarNumber`, `Role`) VALUES
('Admin User', 'admin@panchayat.com', '$2y$10$Q.lFpB2o.w./jZ0C4c2v0O8x/a5rM2kL/E8m.Z6h4K.3.sZ3a.0oW', 'Male', '123456789012', 'Admin');
-- The password for the admin is 'password123'

-- Insert a default Sarpanch user
INSERT INTO `users` (`FullName`, `Email`, `Password`, `Gender`, `AadhaarNumber`, `Role`) VALUES
('Sarpanch User', 'sarpanch@panchayat.com', '$2y$10$Q.lFpB2o.w./jZ0C4c2v0O8x/a5rM2kL/E8m.Z6h4K.3.sZ3a.0oW', 'Male', '987654321098', 'Sarpanch');
-- The password for the sarpanch is 'password123'