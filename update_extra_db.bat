@echo off
"C:\xampp\mysql\bin\mysql.exe" -u root vehassitancemsdb < "c:\xampp\htdocs\vehicleassitancems\expansion_drivers.sql"
if %ERRORLEVEL% EQU 0 (
    echo ✅ Regional expansion added successfully.
) else (
    echo ⚠️ SQL execution failed.
)
