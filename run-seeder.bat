@echo off
chcp 65001 >nul
color 0A

:MENU
cls
echo.
echo ╔═══════════════════════════════════════════════════════════════╗
echo ║                                                               ║
echo ║         🌱 Gestionnaire de Seeders ^& Factories IYBA 🌱       ║
echo ║                                                               ║
echo ╚═══════════════════════════════════════════════════════════════╝
echo.
echo.
echo Que voulez-vous faire ?
echo.
echo [1] Remplir avec données complètes (CompleteDatabaseSeeder)
echo     → Pour développement/test - Crée ~100+ enregistrements
echo.
echo [2] Remplir avec données de démonstration (DemoSeeder)
echo     → Pour présentation/démo - Données IYBA réalistes
echo.
echo [3] Remplir avec données minimales (DatabaseSeeder)
echo     → Juste pour démarrer - Données minimales
echo.
echo [4] Voir les credentials des utilisateurs
echo.
echo [5] Quitter
echo.
echo.

set /p choice="Votre choix (1-5): "

if "%choice%"=="1" goto COMPLETE
if "%choice%"=="2" goto DEMO
if "%choice%"=="3" goto MINIMAL
if "%choice%"=="4" goto CREDENTIALS
if "%choice%"=="5" goto EXIT
goto MENU

:COMPLETE
cls
echo.
color 0C
echo ⚠️  ATTENTION: Cette action va SUPPRIMER toutes les données existantes!
echo ⚠️  Toutes les tables seront réinitialisées.
echo.
color 0A
set /p confirm="Êtes-vous sûr? (oui/non): "

if /i not "%confirm%"=="oui" (
    color 0C
    echo.
    echo ❌ Opération annulée.
    timeout /t 2 >nul
    goto MENU
)

echo.
echo 🔄 Réinitialisation de la base de données...
php artisan migrate:fresh

echo.
echo 🌱 Exécution du CompleteDatabaseSeeder...
php artisan db:seed --class=CompleteDatabaseSeeder

echo.
color 0B
echo ✅ Base de données remplie avec succès!
echo.
echo 📧 Credentials:
echo    Admin: admin@example.com
echo    Mot de passe: password
color 0A
echo.
pause
goto MENU

:DEMO
cls
echo.
color 0C
echo ⚠️  ATTENTION: Cette action va SUPPRIMER toutes les données existantes!
echo ⚠️  Toutes les tables seront réinitialisées.
echo.
color 0A
set /p confirm="Êtes-vous sûr? (oui/non): "

if /i not "%confirm%"=="oui" (
    color 0C
    echo.
    echo ❌ Opération annulée.
    timeout /t 2 >nul
    goto MENU
)

echo.
echo 🔄 Réinitialisation de la base de données...
php artisan migrate:fresh

echo.
echo 🌱 Exécution du DemoSeeder...
php artisan db:seed --class=DemoSeeder

color 0B
echo.
echo ✅ Base de données remplie avec les données de démonstration IYBA!
echo.
echo 📧 Credentials IYBA:
echo.
echo    👤 Admin (Directrice):
echo       Email: admin@iyba.cm
echo       Mot de passe: password
echo.
echo    👤 Responsable:
echo       Email: responsable@iyba.cm
echo       Mot de passe: password
echo.
echo    👥 Coachs:
echo       - sarah.mballa@iyba.cm / password
echo       - david.tchoupo@iyba.cm / password
echo       - grace.ebelle@iyba.cm / password
echo.
echo    🚀 Entrepreneurs:
echo       - aicha.fouda@example.cm / password (AfroStyle Market)
echo       - boris.nkengue@example.cm / password (MobiPay)
echo       - sandrine.amougou@example.cm / password (FarmConnect)
echo       - patrick.mvogo@example.cm / password (TeleMed Afrique)
echo       - clarisse.eyoum@example.cm / password (EduPlus)
color 0A
echo.
pause
goto MENU

:MINIMAL
cls
echo.
color 0C
echo ⚠️  ATTENTION: Cette action va SUPPRIMER toutes les données existantes!
echo.
color 0A
set /p confirm="Êtes-vous sûr? (oui/non): "

if /i not "%confirm%"=="oui" (
    color 0C
    echo.
    echo ❌ Opération annulée.
    timeout /t 2 >nul
    goto MENU
)

echo.
echo 🔄 Réinitialisation de la base de données...
php artisan migrate:fresh

echo.
echo 🌱 Exécution du DatabaseSeeder...
php artisan db:seed

echo.
color 0B
echo ✅ Base de données remplie avec les données minimales!
echo.
echo 📧 Credentials:
echo    Email: davidadmin@gmail.com
echo    Mot de passe: password
color 0A
echo.
pause
goto MENU

:CREDENTIALS
cls
echo.
echo 📧 CREDENTIALS DISPONIBLES
echo.
echo ═══════════════════════════════════════════════════════════
echo.
echo 🔹 CompleteDatabaseSeeder:
echo    Admin: admin@example.com / password
echo    Tous les utilisateurs: password
echo.
echo 🔹 DemoSeeder (IYBA):
echo    Admin: admin@iyba.cm / password
echo    Responsable: responsable@iyba.cm / password
echo    Coachs: {prenom}.{nom}@iyba.cm / password
echo    Entrepreneurs: Voir liste complète dans le menu Demo
echo.
echo 🔹 DatabaseSeeder:
echo    Admin: davidadmin@gmail.com / password
echo    Entrepreneur: entrepreneur@test.com / password
echo.
echo ═══════════════════════════════════════════════════════════
echo.
pause
goto MENU

:EXIT
cls
echo.
echo 👋 Au revoir!
timeout /t 1 >nul
exit
