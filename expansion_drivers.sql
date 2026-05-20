-- Expansion: Mysore, Hosur, and KR Puram Coverage
INSERT INTO tbldriver (DriverID, Name, MobileNumber, Email, Address, Password, JoiningDate, Specialization, ServiceLocation, Rating, IsAvailable) VALUES 
('MYS01', 'NexGen Mysore Central', '9880054321', 'mysore.central@nexgen.com', 'Devaraja Mohalla, Mysuru, KA', MD5('Pass@123'), NOW(), 'General', 'Mysore', 4.8, 1),
('MYS02', 'Kuvempunagar Rescue', '9880054322', 'mysore.kuvempu@nexgen.com', 'Kuvempunagar, Mysuru, KA', MD5('Pass@123'), NOW(), 'General', 'Kuvempunagar', 4.6, 1),
('MYS03', 'Chamundi Hill AI Tech', '9880054323', 'mysore.chamundi@nexgen.com', 'Chamundi Hill Rd, Mysuru, KA', MD5('Pass@123'), NOW(), 'General', 'Chamundi Hill', 4.5, 1),
('HSR01', 'Hosur Industrial Assist', '9880076541', 'hosur.ind@nexgen.com', 'Sipcot Phase 1, Hosur, TN', MD5('Pass@123'), NOW(), 'General', 'Hosur', 4.7, 1),
('HSR02', 'Hosur Town Center', '9880076542', 'hosur.town@nexgen.com', 'Bus Stand Road, Hosur, TN', MD5('Pass@123'), NOW(), 'General', 'Hosur', 4.4, 1),
('KRP01', 'KR Puram Tin Factory Hub', '9880098761', 'krpuram.tin@nexgen.com', 'Old Madras Rd, KR Puram, Bengaluru, KA', MD5('Pass@123'), NOW(), 'General', 'KR Puram', 4.6, 1),
('KRP02', 'Hoodi AI Specialized', '9880098762', 'krpuram.hoodi@nexgen.com', 'Hoodi Circle, KR Puram, Bengaluru, KA', MD5('Pass@123'), NOW(), 'General', 'Hoodi', 4.7, 1);
