#!/bin/bash
# Script de démarrage du serveur NBO Store

echo "╔═══════════════════════════════════════════════════════════╗"
echo "║           Démarrage du serveur NBO Store                 ║"
echo "╚═══════════════════════════════════════════════════════════╝"
echo ""
echo "Serveur PHP en démarrage..."
echo ""
echo "Accédez à l'application sur :"
echo "  - Accueil        : http://localhost:8000/"
echo "  - Admin (root)   : http://localhost:8000/login"
echo "  - Test BD        : http://localhost:8000/test-db.php"
echo ""
echo "Appuyez sur Ctrl+C pour arrêter le serveur"
echo ""

php -S localhost:8000 -t public
