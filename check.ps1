# Script de vérification complète avant production (PowerShell)

Write-Host "`n╔═══════════════════════════════════════════════════════════╗" -ForegroundColor Cyan
Write-Host "║         Checklist de vérification NBO Store              ║" -ForegroundColor Cyan
Write-Host "╚═══════════════════════════════════════════════════════════╝`n" -ForegroundColor Cyan

$passed = 0
$failed = 0
$warnings = 0

function Check-Item {
    param(
        [string]$Path,
        [string]$Description
    )
    
    if (Test-Path -Path $Path) {
        Write-Host "✓ $Description" -ForegroundColor Green
        $script:passed++
    } else {
        Write-Host "✗ $Description" -ForegroundColor Red
        $script:failed++
    }
}

function Warn {
    param([string]$Message)
    Write-Host "⚠ $Message" -ForegroundColor Yellow
    $script:warnings++
}

# ============================================================
# VÉRIFICATIONS
# ============================================================

Write-Host "STRUCTURE DE BASE :" -ForegroundColor White
Check-Item "app" "Dossier 'app'"
Check-Item "public" "Dossier 'public'"
Check-Item ".github" "Dossier '.github'"

Write-Host "`nCONTRÔLEURS :" -ForegroundColor White
Check-Item "app/Controllers/ArticleController.php" "ArticleController.php"
Check-Item "app/Controllers/AdminController.php" "AdminController.php"
Check-Item "app/Controllers/AuthController.php" "AuthController.php"
Check-Item "app/Controllers/CartController.php" "CartController.php"
Check-Item "app/Controllers/PaymentController.php" "PaymentController.php"

Write-Host "`nMODÈLES :" -ForegroundColor White
Check-Item "app/Models/Article.php" "Article.php"
Check-Item "app/Models/User.php" "User.php"
Check-Item "app/Models/Cart.php" "Cart.php"

Write-Host "`nTRAITS :" -ForegroundColor White
Check-Item "app/Traits/ImageHandler.php" "ImageHandler.php"
Check-Item "app/Traits/Validator.php" "Validator.php"

Write-Host "`nVUES :" -ForegroundColor White
Check-Item "app/views/home.php" "home.php"
Check-Item "app/views/login.php" "login.php"
Check-Item "app/views/cart.php" "cart.php"
Check-Item "app/views/payment.php" "payment.php"
Check-Item "app/views/payment-success.php" "payment-success.php"
Check-Item "app/views/admin/edit-articles.php" "admin/edit-articles.php"
Check-Item "app/views/admin/add-article.php" "admin/add-article.php"
Check-Item "app/views/admin/edit-article.php" "admin/edit-article.php"

Write-Host "`nFICHIERS DE CONFIGURATION :" -ForegroundColor White
Check-Item "app/route.php" "route.php"
Check-Item "app/db.php" "db.php"
Check-Item "public/index.php" "public/index.php"
Check-Item "public/css/styles.css" "public/css/styles.css"
Check-Item "public/images" "public/images/"

Write-Host "`nDÉPENDANCES :" -ForegroundColor White
Check-Item "composer.json" "composer.json"
if (Test-Path -Path "vendor") {
    Write-Host "✓ vendor/ (dépendances installées)" -ForegroundColor Green
    $script:passed++
} else {
    Warn "vendor/ non trouvé (exécutez: composer install)"
}

Write-Host "`nDOCUMENTATION :" -ForegroundColor White
Check-Item "README.md" "README.md"
Check-Item ".github/copilot-instructions.md" "copilot-instructions.md"
Check-Item "GETTING_STARTED.md" "GETTING_STARTED.md"
Check-Item "USE_CASES.md" "USE_CASES.md"
Check-Item "schema.sql" "schema.sql"

Write-Host "`nSCRIPTS DE LANCEMENT :" -ForegroundColor White
Check-Item "start-server.bat" "start-server.bat"
Check-Item "start-server.sh" "start-server.sh"
Check-Item "test-routes.php" "test-routes.php"

Write-Host "`nFICHIERS D'ENVIRONNEMENT :" -ForegroundColor White
Check-Item ".env.example" ".env.example"
if (Test-Path -Path ".env") {
    Write-Host "✓ .env (fichier de configuration)" -ForegroundColor Green
    $script:passed++
} else {
    Warn ".env non trouvé (créez-le à partir de .env.example)"
}

Write-Host "`nSYNTAXE PHP :" -ForegroundColor White
$output = php -l app/route.php 2>&1
if ($LASTEXITCODE -eq 0) {
    Write-Host "✓ route.php - pas d'erreurs" -ForegroundColor Green
    $script:passed++
} else {
    Write-Host "✗ route.php - erreurs détectées" -ForegroundColor Red
    $script:failed++
}

$output = php -l app/db.php 2>&1
if ($LASTEXITCODE -eq 0) {
    Write-Host "✓ db.php - pas d'erreurs" -ForegroundColor Green
    $script:passed++
} else {
    Write-Host "✗ db.php - erreurs détectées" -ForegroundColor Red
    $script:failed++
}

$output = php -l public/index.php 2>&1
if ($LASTEXITCODE -eq 0) {
    Write-Host "✓ public/index.php - pas d'erreurs" -ForegroundColor Green
    $script:passed++
} else {
    Write-Host "✗ public/index.php - erreurs détectées" -ForegroundColor Red
    $script:failed++
}

Write-Host "`nPERMISSIONS :" -ForegroundColor White
if (Test-Path -Path "public/images" -PathType Container) {
    Write-Host "✓ public/images/ accessible" -ForegroundColor Green
    $script:passed++
} else {
    Warn "public/images/ - vérifier les permissions"
}

# ============================================================
# RÉSUMÉ
# ============================================================

Write-Host "`n╔═══════════════════════════════════════════════════════════╗" -ForegroundColor Cyan
Write-Host "║                       RÉSUMÉ                             ║" -ForegroundColor Cyan
Write-Host "╚═══════════════════════════════════════════════════════════╝`n" -ForegroundColor Cyan

Write-Host "Réussis  : " -NoNewline
Write-Host "$passed" -ForegroundColor Green
Write-Host "Échoués  : " -NoNewline
Write-Host "$failed" -ForegroundColor Red
Write-Host "Avertiss : " -NoNewline
Write-Host "$warnings" -ForegroundColor Yellow
Write-Host ""

if ($failed -eq 0) {
    Write-Host "✓ L'application est prête !" -ForegroundColor Green
    Write-Host ""
    Write-Host "Pour démarrer :" -ForegroundColor White
    Write-Host "  php -S localhost:8000 -t public"
    Write-Host ""
    Write-Host "Accès :" -ForegroundColor White
    Write-Host "  http://localhost:8000/"
    Write-Host "  http://localhost:8000/login (root/root)"
} else {
    Write-Host "✗ Veuillez corriger les erreurs" -ForegroundColor Red
    Write-Host ""
}

Write-Host ""
