# Script PowerShell pour gérer les seeders facilement
# Encoding: UTF-8

# Couleurs pour les messages
function Write-Success { param($message) Write-Host $message -ForegroundColor Green }
function Write-Error { param($message) Write-Host $message -ForegroundColor Red }
function Write-Info { param($message) Write-Host $message -ForegroundColor Cyan }
function Write-Warning { param($message) Write-Host $message -ForegroundColor Yellow }

Clear-Host

Write-Host "
╔═══════════════════════════════════════════════════════════════╗
║                                                               ║
║         🌱 Gestionnaire de Seeders & Factories IYBA 🌱       ║
║                                                               ║
╚═══════════════════════════════════════════════════════════════╝
" -ForegroundColor Magenta

Write-Host ""
Write-Info "Que voulez-vous faire ?"
Write-Host ""

Write-Host "1. " -NoNewline -ForegroundColor Yellow
Write-Host "Remplir avec données complètes (CompleteDatabaseSeeder)" -ForegroundColor White
Write-Host "   " -NoNewline
Write-Host "→ Pour développement/test - Crée ~100+ enregistrements" -ForegroundColor Gray

Write-Host ""
Write-Host "2. " -NoNewline -ForegroundColor Yellow
Write-Host "Remplir avec données de démonstration (DemoSeeder)" -ForegroundColor White
Write-Host "   " -NoNewline
Write-Host "→ Pour présentation/démo - Données IYBA réalistes" -ForegroundColor Gray

Write-Host ""
Write-Host "3. " -NoNewline -ForegroundColor Yellow
Write-Host "Remplir avec données minimales (DatabaseSeeder)" -ForegroundColor White
Write-Host "   " -NoNewline
Write-Host "→ Juste pour démarrer - Données minimales" -ForegroundColor Gray

Write-Host ""
Write-Host "4. " -NoNewline -ForegroundColor Yellow
Write-Host "Voir les credentials des utilisateurs" -ForegroundColor White

Write-Host ""
Write-Host "5. " -NoNewline -ForegroundColor Yellow
Write-Host "Quitter" -ForegroundColor White

Write-Host ""
Write-Host ""

$choice = Read-Host "Votre choix (1-5)"

switch ($choice) {
    "1" {
        Write-Host ""
        Write-Warning "⚠️  ATTENTION: Cette action va SUPPRIMER toutes les données existantes!"
        Write-Warning "⚠️  Toutes les tables seront réinitialisées."
        Write-Host ""
        $confirm = Read-Host "Êtes-vous sûr? (oui/non)"
        
        if ($confirm -eq "oui") {
            Write-Info "🔄 Réinitialisation de la base de données..."
            php artisan migrate:fresh
            
            Write-Info "🌱 Exécution du CompleteDatabaseSeeder..."
            php artisan db:seed --class=CompleteDatabaseSeeder
            
            Write-Host ""
            Write-Success "✅ Base de données remplie avec succès!"
            Write-Host ""
            Write-Info "📧 Credentials:"
            Write-Host "   Admin: " -NoNewline
            Write-Host "admin@example.com" -ForegroundColor Cyan
            Write-Host "   Mot de passe: " -NoNewline
            Write-Host "password" -ForegroundColor Cyan
        } else {
            Write-Error "❌ Opération annulée."
        }
    }
    
    "2" {
        Write-Host ""
        Write-Warning "⚠️  ATTENTION: Cette action va SUPPRIMER toutes les données existantes!"
        Write-Warning "⚠️  Toutes les tables seront réinitialisées."
        Write-Host ""
        $confirm = Read-Host "Êtes-vous sûr? (oui/non)"
        
        if ($confirm -eq "oui") {
            Write-Info "🔄 Réinitialisation de la base de données..."
            php artisan migrate:fresh
            
            Write-Info "🌱 Exécution du DemoSeeder..."
            php artisan db:seed --class=DemoSeeder
            
            Write-Host ""
            Write-Success "✅ Base de données remplie avec les données de démonstration IYBA!"
            Write-Host ""
            Write-Info "📧 Credentials IYBA:"
            Write-Host ""
            Write-Host "   👤 Admin (Directrice):" -ForegroundColor Yellow
            Write-Host "      Email: " -NoNewline
            Write-Host "admin@iyba.cm" -ForegroundColor Cyan
            Write-Host "      Mot de passe: " -NoNewline
            Write-Host "password" -ForegroundColor Cyan
            Write-Host ""
            Write-Host "   👤 Responsable:" -ForegroundColor Yellow
            Write-Host "      Email: " -NoNewline
            Write-Host "responsable@iyba.cm" -ForegroundColor Cyan
            Write-Host "      Mot de passe: " -NoNewline
            Write-Host "password" -ForegroundColor Cyan
            Write-Host ""
            Write-Host "   👥 Coachs:" -ForegroundColor Yellow
            Write-Host "      - sarah.mballa@iyba.cm / password" -ForegroundColor Cyan
            Write-Host "      - david.tchoupo@iyba.cm / password" -ForegroundColor Cyan
            Write-Host "      - grace.ebelle@iyba.cm / password" -ForegroundColor Cyan
            Write-Host ""
            Write-Host "   🚀 Entrepreneurs:" -ForegroundColor Yellow
            Write-Host "      - aicha.fouda@example.cm / password (AfroStyle Market)" -ForegroundColor Cyan
            Write-Host "      - boris.nkengue@example.cm / password (MobiPay)" -ForegroundColor Cyan
            Write-Host "      - sandrine.amougou@example.cm / password (FarmConnect)" -ForegroundColor Cyan
            Write-Host "      - patrick.mvogo@example.cm / password (TeleMed Afrique)" -ForegroundColor Cyan
            Write-Host "      - clarisse.eyoum@example.cm / password (EduPlus)" -ForegroundColor Cyan
        } else {
            Write-Error "❌ Opération annulée."
        }
    }
    
    "3" {
        Write-Host ""
        Write-Warning "⚠️  ATTENTION: Cette action va SUPPRIMER toutes les données existantes!"
        Write-Host ""
        $confirm = Read-Host "Êtes-vous sûr? (oui/non)"
        
        if ($confirm -eq "oui") {
            Write-Info "🔄 Réinitialisation de la base de données..."
            php artisan migrate:fresh
            
            Write-Info "🌱 Exécution du DatabaseSeeder..."
            php artisan db:seed
            
            Write-Host ""
            Write-Success "✅ Base de données remplie avec les données minimales!"
            Write-Host ""
            Write-Info "📧 Credentials:"
            Write-Host "   Email: " -NoNewline
            Write-Host "davidadmin@gmail.com" -ForegroundColor Cyan
            Write-Host "   Mot de passe: " -NoNewline
            Write-Host "password" -ForegroundColor Cyan
        } else {
            Write-Error "❌ Opération annulée."
        }
    }
    
    "4" {
        Write-Host ""
        Write-Info "📧 CREDENTIALS DISPONIBLES"
        Write-Host ""
        Write-Host "═══════════════════════════════════════════════════════════" -ForegroundColor DarkGray
        Write-Host ""
        Write-Host "🔹 CompleteDatabaseSeeder:" -ForegroundColor Yellow
        Write-Host "   Admin: admin@example.com / password" -ForegroundColor Cyan
        Write-Host "   Tous les utilisateurs: password" -ForegroundColor Gray
        Write-Host ""
        Write-Host "🔹 DemoSeeder (IYBA):" -ForegroundColor Yellow
        Write-Host "   Admin: admin@iyba.cm / password" -ForegroundColor Cyan
        Write-Host "   Responsable: responsable@iyba.cm / password" -ForegroundColor Cyan
        Write-Host "   Coachs: {prenom}.{nom}@iyba.cm / password" -ForegroundColor Cyan
        Write-Host "   Entrepreneurs: Voir liste dans le script ci-dessus" -ForegroundColor Gray
        Write-Host ""
        Write-Host "🔹 DatabaseSeeder:" -ForegroundColor Yellow
        Write-Host "   Admin: davidadmin@gmail.com / password" -ForegroundColor Cyan
        Write-Host "   Entrepreneur: entrepreneur@test.com / password" -ForegroundColor Cyan
        Write-Host ""
        Write-Host "═══════════════════════════════════════════════════════════" -ForegroundColor DarkGray
    }
    
    "5" {
        Write-Info "👋 Au revoir!"
        exit
    }
    
    default {
        Write-Error "❌ Choix invalide. Veuillez choisir entre 1 et 5."
    }
}

Write-Host ""
Write-Host ""
Write-Info "Appuyez sur une touche pour quitter..."
$null = $Host.UI.RawUI.ReadKey("NoEcho,IncludeKeyDown")
