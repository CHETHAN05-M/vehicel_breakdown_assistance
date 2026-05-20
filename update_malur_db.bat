@echo off
"C:\xampp\mysql\bin\mysql.exe" -u root vehassitancemsdb < "c:\xampp\htdocs\vehicleassitancems\malur_expansion.sql"
if %ERRORLEVEL% EQU 0 (
    echo ✅ Malur deep coverage added successfully.
) else (
    echo ⚠️ SQL execution failed.
)
