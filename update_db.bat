@echo off
"C:\xampp\mysql\bin\mysql.exe" -u root vehassitancemsdb < "c:\xampp\htdocs\vehicleassitancems\kolar_drivers.sql"
if %ERRORLEVEL% EQU 0 (
    echo ✅ Kolar drivers restored successfully.
) else (
    echo ⚠️ SQL execution failed.
)
