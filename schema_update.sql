USE vehassitancemsdb;

-- Add location fields to tblbook
ALTER TABLE tblbook ADD COLUMN UserLat DECIMAL(10, 8) DEFAULT NULL;
ALTER TABLE tblbook ADD COLUMN UserLng DECIMAL(11, 8) DEFAULT NULL;

-- Add payment fields to tblbook
ALTER TABLE tblbook ADD COLUMN PaymentMethod VARCHAR(50) DEFAULT NULL;
ALTER TABLE tblbook ADD COLUMN PaymentStatus VARCHAR(50) DEFAULT 'Pending';
ALTER TABLE tblbook ADD COLUMN ServiceAmount DECIMAL(10, 2) DEFAULT NULL;

-- Add real-time location fields to tbldriver
ALTER TABLE tbldriver ADD COLUMN CurrentLat DECIMAL(10, 8) DEFAULT NULL;
ALTER TABLE tbldriver ADD COLUMN CurrentLng DECIMAL(11, 8) DEFAULT NULL;
ALTER TABLE tbldriver ADD COLUMN LastLocationUpdate TIMESTAMP NULL DEFAULT NULL;
