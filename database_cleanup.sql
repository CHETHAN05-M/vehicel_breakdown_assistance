-- Database Cleanup for NexGen Auto

-- 1. Update branding in tblpage
UPDATE tblpage SET PageDescription = REPLACE(PageDescription, 'VBAMS', 'NexGen Auto') WHERE PageDescription LIKE '%VBAMS%';

-- 2. Remove generic/test entries from tbldriver
DELETE FROM tbldriver WHERE Name IN ('TEST', 'Test');

-- 3. Remove generic/test entries from tblbook
DELETE FROM tblbook WHERE Name IN ('kjh', 'Test1');

-- 4. Clean up tracking for deleted books
DELETE FROM tbltracking WHERE BookingNumber NOT IN (SELECT BookingNumber FROM tblbook);
