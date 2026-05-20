@echo off
"C:\xampp\mysql\bin\mysql.exe" -u root vehassitancemsdb < "c:\xampp\htdocs\vehicleassitancems\bengaluru_drivers.sql"
if %ERRORLEVEL% EQU 0 (
    echo ✅ Bengaluru drivers added successfully.
) else (
    echo ⚠️ SQL execution failed.
)
