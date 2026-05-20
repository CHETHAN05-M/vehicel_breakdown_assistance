-- NEXGEN AUTO: FINAL CONSOLIDATED DATABASE SETUP
-- This script updates the basic 'vehassitancemsdb' to the full 'AI-Powered' version.

-- 1. UPDATE 'tblbook' to support AI Prediction Data
ALTER TABLE tblbook ADD COLUMN IF NOT EXISTS VehicleType VARCHAR(100) AFTER PhoneNumber;
ALTER TABLE tblbook ADD COLUMN IF NOT EXISTS ProblemDescription MEDIUMTEXT AFTER VehicleType;
ALTER TABLE tblbook ADD COLUMN IF NOT EXISTS ProblemCategory VARCHAR(100) AFTER ProblemDescription;
ALTER TABLE tblbook ADD COLUMN IF NOT EXISTS RecommendedMechanic VARCHAR(100) AFTER ProblemCategory;
ALTER TABLE tblbook ADD COLUMN IF NOT EXISTS PredictionConfidence INT DEFAULT 0 AFTER RecommendedMechanic;
ALTER TABLE tblbook ADD COLUMN IF NOT EXISTS UserID INT AFTER PredictionConfidence;

-- 2. UPDATE 'tbldriver' to support AI Matching System
ALTER TABLE tbldriver ADD COLUMN IF NOT EXISTS Specialization VARCHAR(100) DEFAULT 'General' AFTER Address;
ALTER TABLE tbldriver ADD COLUMN IF NOT EXISTS ServiceLocation VARCHAR(200) AFTER Specialization;
ALTER TABLE tbldriver ADD COLUMN IF NOT EXISTS Rating DECIMAL(3,2) DEFAULT 4.0 AFTER ServiceLocation;
ALTER TABLE tbldriver ADD COLUMN IF NOT EXISTS IsAvailable TINYINT(1) DEFAULT 1 AFTER Rating;

-- 3. CREATE 'tblai_analysis' for deep auditing (Critical for MCA Viva)
CREATE TABLE IF NOT EXISTS tblai_analysis (
    ID INT AUTO_INCREMENT PRIMARY KEY,
    BookingNumber VARCHAR(20),
    ProblemCategory VARCHAR(100),
    SuggestedDriverID VARCHAR(20),
    ConfidenceScore INT,
    AnalysisLog TEXT,
    LogTime TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 4. INSERT Karnataka Regional Drivers (Kolar, Bengaluru, Mysore, etc.)
-- (Using INSERT IGNORE to prevent duplicates during demo)
INSERT IGNORE INTO tbldriver (DriverID, Name, MobileNumber, Email, Address, Specialization, ServiceLocation, Rating, IsAvailable) VALUES 
('KLR01', 'Kolar Hub Specialist', '9123456701', 'kolar@nexgen.com', 'Kolar Main Rd, KA', 'General', 'Kolar', 4.5, 1),
('BLR01', 'Bengaluru Central Hub', '9880012301', 'central.blr@nexgen.com', 'MG Road, Bengaluru, KA', 'General', 'Bengaluru', 4.8, 1),
('MYS01', 'Mysore Rescue Unit', '9880054321', 'mysore@nexgen.com', 'Devaraja Mohalla, Mysuru, KA', 'General', 'Mysore', 4.7, 1),
('HSR01', 'Hosur Support', '9880076541', 'hosur@nexgen.com', 'Sipcot, Hosur, TN', 'General', 'Hosur', 4.6, 1);

-- 5. FINAL BRANDING SYNC
UPDATE tblpage SET PageDescription = REPLACE(PageDescription, 'VBAMS', 'NexGen Auto');
UPDATE tblpage SET PageTitle = 'NexGen Auto' WHERE PageType = 'aboutus';
