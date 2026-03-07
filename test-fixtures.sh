#!/bin/bash

echo "🔄 Migration des fixtures YAML vers PHP"
echo "========================================"
echo ""

echo "📋 Étape 1/4 : Suppression de la base de données..."
docker exec makeitbook-back php bin/console doctrine:schema:drop --force --full-database

echo ""
echo "📋 Étape 2/4 : Création du schéma de base de données..."
docker exec makeitbook-back php bin/console doctrine:schema:create

echo ""
echo "📋 Étape 3/4 : Chargement des fixtures PHP..."
docker exec makeitbook-back php bin/console doctrine:fixtures:load --no-interaction

echo ""
echo "📋 Étape 4/4 : Vérification des données..."
echo ""

echo "👥 Users:"
docker exec makeitbook-back php bin/console doctrine:query:sql "SELECT COUNT(*) as total FROM user"

echo ""
echo "💼 Jobs:"
docker exec makeitbook-back php bin/console doctrine:query:sql "SELECT COUNT(*) as total FROM job"

echo ""
echo "🎭 Events:"
docker exec makeitbook-back php bin/console doctrine:query:sql "SELECT COUNT(*) as total FROM event"

echo ""
echo "🎯 Benefits:"
docker exec makeitbook-back php bin/console doctrine:query:sql "SELECT COUNT(*) as total FROM benefit"

echo ""
echo "📍 Locations:"
docker exec makeitbook-back php bin/console doctrine:query:sql "SELECT COUNT(*) as total FROM location"

echo ""
echo "💰 Rates:"
docker exec makeitbook-back php bin/console doctrine:query:sql "SELECT COUNT(*) as total FROM rate"

echo ""
echo "📅 Availabilities:"
docker exec makeitbook-back php bin/console doctrine:query:sql "SELECT COUNT(*) as total FROM availability"

echo ""
echo "📁 Projects:"
docker exec makeitbook-back php bin/console doctrine:query:sql "SELECT COUNT(*) as total FROM project"

echo ""
echo "📄 Contracts:"
docker exec makeitbook-back php bin/console doctrine:query:sql "SELECT COUNT(*) as total FROM contract"

echo ""
echo "📬 Requests:"
docker exec makeitbook-back php bin/console doctrine:query:sql "SELECT COUNT(*) as total FROM request"

echo ""
echo "✅ Migration terminée avec succès !"
echo ""
echo "📊 Résumé attendu:"
echo "  - Users: 13 (admin + test + test2 + 10 random)"
echo "  - Jobs: 13 (8 fixes + 5 random)"
echo "  - Events: 13 (8 fixes + 5 random)"
echo "  - Benefits: 9 (4 fixes + 5 random)"
echo "  - Locations: 11 (1 test + 10 random)"
echo "  - Rates: 11 (1 test + 10 random)"
echo "  - Availabilities: 51 (1 test + 50 random)"
echo "  - Projects: 17 (1 test + 5 admin + 3*3 past + 3 future)"
echo "  - Contracts: 20 (1 + 9 admin + 10 past)"
echo "  - Requests: 13 (3 admin + 1 + 9 random)"
