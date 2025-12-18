#!/bin/bash
# Script de vérification complète avant production

echo "╔═══════════════════════════════════════════════════════════╗"
echo "║         Checklist de vérification NBO Store              ║"
echo "╚═══════════════════════════════════════════════════════════╝"
echo ""

# Couleurs pour le terminal
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

passed=0
failed=0
warnings=0

# Fonction de test
check() {
    if [ $? -eq 0 ]; then
        echo -e "${GREEN}✓${NC} $1"
        ((passed++))
    else
        echo -e "${RED}✗${NC} $1"
        ((failed++))
    fi
}

warn() {
    echo -e "${YELLOW}⚠${NC} $1"
    ((warnings++))
}

# ============================================================
# VÉRIFICATIONS
# ============================================================

echo "STRUCTURE DE BASE :"
[ -d "app" ] && check "Dossier 'app' existant" || check "Dossier 'app' existant"
[ -d "public" ] && check "Dossier 'public' existant" || check "Dossier 'public' existant"
[ -d ".github" ] && check "Dossier '.github' existant" || check "Dossier '.github' existant"

echo ""
echo "CONTRÔLEURS :"
[ -f "app/Controllers/ArticleController.php" ] && check "ArticleController.php" || check "ArticleController.php"
[ -f "app/Controllers/AdminController.php" ] && check "AdminController.php" || check "AdminController.php"
[ -f "app/Controllers/AuthController.php" ] && check "AuthController.php" || check "AuthController.php"
[ -f "app/Controllers/CartController.php" ] && check "CartController.php" || check "CartController.php"
[ -f "app/Controllers/PaymentController.php" ] && check "PaymentController.php" || check "PaymentController.php"

echo ""
echo "MODÈLES :"
[ -f "app/Models/Article.php" ] && check "Article.php" || check "Article.php"
[ -f "app/Models/User.php" ] && check "User.php" || check "User.php"
[ -f "app/Models/Cart.php" ] && check "Cart.php" || check "Cart.php"

echo ""
echo "TRAITS :"
[ -f "app/Traits/ImageHandler.php" ] && check "ImageHandler.php" || check "ImageHandler.php"
[ -f "app/Traits/Validator.php" ] && check "Validator.php" || check "Validator.php"

echo ""
echo "VUES :"
[ -f "app/views/home.php" ] && check "home.php" || check "home.php"
[ -f "app/views/login.php" ] && check "login.php" || check "login.php"
[ -f "app/views/cart.php" ] && check "cart.php" || check "cart.php"
[ -f "app/views/payment.php" ] && check "payment.php" || check "payment.php"
[ -f "app/views/payment-success.php" ] && check "payment-success.php" || check "payment-success.php"
[ -f "app/views/admin/edit-articles.php" ] && check "admin/edit-articles.php" || check "admin/edit-articles.php"
[ -f "app/views/admin/add-article.php" ] && check "admin/add-article.php" || check "admin/add-article.php"
[ -f "app/views/admin/edit-article.php" ] && check "admin/edit-article.php" || check "admin/edit-article.php"

echo ""
echo "FICHIERS DE CONFIGURATION :"
[ -f "app/route.php" ] && check "route.php" || check "route.php"
[ -f "app/db.php" ] && check "db.php" || check "db.php"
[ -f "public/index.php" ] && check "public/index.php" || check "public/index.php"
[ -f "public/css/styles.css" ] && check "public/css/styles.css" || check "public/css/styles.css"
[ -d "public/images" ] && check "public/images/" || check "public/images/"

echo ""
echo "DÉPENDANCES :"
[ -f "composer.json" ] && check "composer.json" || check "composer.json"
[ -d "vendor" ] && check "vendor/ (dépendances installées)" || warn "vendor/ non trouvé (exécutez: composer install)"

echo ""
echo "DOCUMENTATION :"
[ -f "README.md" ] && check "README.md" || check "README.md"
[ -f ".github/copilot-instructions.md" ] && check "copilot-instructions.md" || check "copilot-instructions.md"
[ -f "GETTING_STARTED.md" ] && check "GETTING_STARTED.md" || check "GETTING_STARTED.md"
[ -f "USE_CASES.md" ] && check "USE_CASES.md" || check "USE_CASES.md"
[ -f "schema.sql" ] && check "schema.sql" || check "schema.sql"

echo ""
echo "SCRIPTS DE LANCEMENT :"
[ -f "start-server.bat" ] && check "start-server.bat" || check "start-server.bat"
[ -f "start-server.sh" ] && check "start-server.sh" || check "start-server.sh"
[ -f "test-routes.php" ] && check "test-routes.php" || check "test-routes.php"

echo ""
echo "FICHIERS D'ENVIRONNEMENT :"
[ -f ".env.example" ] && check ".env.example" || check ".env.example"
if [ -f ".env" ]; then
    check ".env (fichier de configuration)"
else
    warn ".env non trouvé (créez-le à partir de .env.example)"
fi

echo ""
echo "SYNTAXE PHP :"
php -l app/route.php > /dev/null 2>&1 && check "route.php - pas d'erreurs" || check "route.php - pas d'erreurs"
php -l app/db.php > /dev/null 2>&1 && check "db.php - pas d'erreurs" || check "db.php - pas d'erreurs"
php -l public/index.php > /dev/null 2>&1 && check "public/index.php - pas d'erreurs" || check "public/index.php - pas d'erreurs"

echo ""
echo "PERMISSIONS :"
[ -w "public/images" ] && check "public/images/ accessible en écriture" || warn "public/images/ - vérifier les permissions"

# ============================================================
# RÉSUMÉ
# ============================================================

echo ""
echo "╔═══════════════════════════════════════════════════════════╗"
echo "║                       RÉSUMÉ                             ║"
echo "╚═══════════════════════════════════════════════════════════╝"
echo ""
echo -e "Réussis  : ${GREEN}$passed${NC}"
echo -e "Échoués  : ${RED}$failed${NC}"
echo -e "Avertiss : ${YELLOW}$warnings${NC}"
echo ""

if [ $failed -eq 0 ]; then
    echo -e "${GREEN}✓ L'application est prête !${NC}"
    echo ""
    echo "Pour démarrer :"
    echo "  php -S localhost:8000 -t public"
    echo ""
    echo "Accès :"
    echo "  http://localhost:8000/"
    echo "  http://localhost:8000/login (root/root)"
else
    echo -e "${RED}✗ Veuillez corriger les erreurs${NC}"
    echo ""
fi
