-- Restore Kolar District Mechanics
INSERT INTO tbldriver (DriverID, Name, MobileNumber, Email, Address, Password, JoiningDate, Specialization, ServiceLocation, Rating, IsAvailable) VALUES 
('KLR01', 'NexGen Kolar Hub', '9123456701', 'kolar@nexgen.com', 'Kolar Main Road, Kolar, KA', MD5('Pass@123'), NOW(), 'General', 'Kolar', 4.5, 1),
('KLR02', 'Bangarapet Rescue', '9123456702', 'bangarapet@nexgen.com', 'Bangarapet Junction, Bangarapet, KA', MD5('Pass@123'), NOW(), 'General', 'Bangarapet', 4.2, 1),
('KLR03', 'Malur Tech Assist', '9123456703', 'malur@nexgen.com', 'Malur Industrial Area, Malur, KA', MD5('Pass@123'), NOW(), 'General', 'Malur', 4.1, 1),
('KLR04', 'Mulbagal Highway Help', '9123456704', 'mulbagal@nexgen.com', 'Mulbagal Bypass, Mulbagal, KA', MD5('Pass@123'), NOW(), 'General', 'Mulbagal', 4.3, 1),
('KLR05', 'Srinivaspur AI Tech', '9123456705', 'srinivaspur@nexgen.com', 'Srinivaspur Center, Srinivaspur, KA', MD5('Pass@123'), NOW(), 'General', 'Srinivaspur', 4.0, 1),
('KLR06', 'KGF Professional Auto', '9123456706', 'kgf@nexgen.com', 'KGF Town Square, KGF, KA', MD5('Pass@123'), NOW(), 'General', 'KGF', 4.4, 1);
