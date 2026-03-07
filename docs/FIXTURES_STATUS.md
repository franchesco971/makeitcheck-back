# Guide de Migration des Fixtures - Statut actuel

## ✅ Fixtures créées (17/17) - Migration terminée !

### Entités de base (sans dépendances)
- ✅ **JobFixtures** - 8 jobs fixes + 5 aléatoires
- ✅ **EventFixtures** - 8 événements fixes + 5 aléatoires
- ✅ **BenefitFixtures** - 4 prestations fixes + 5 aléatoires
- ✅ **FrenchRegionFixtures** - 18 régions françaises
- ✅ **VatRateFixtures** - 4 taux de TVA
- ✅ **ModelContractFixtures** - 6 modèles de contrats
- ✅ **SocialNetworkFixtures** - 4 réseaux sociaux

### Entités avec dépendances
- ✅ **FrenchDepartmentFixtures** - 27 départements principaux
  - Dépend de : FrenchRegionFixtures
- ✅ **LocationFixtures** - 11 locations
  - Dépend de : FrenchDepartmentFixtures
- ✅ **UserFixtures** - 4 users fixes + 9 aléatoires
  - Dépend de : JobFixtures
- ✅ **LinkFixtures** - 10 liens sociaux
  - Dépend de : UserFixtures, SocialNetworkFixtures
- ✅ **RateFixtures** - 11 tarifs
  - Dépend de : UserFixtures, BenefitFixtures
- ✅ **AvailabilityFixtures** - 51 disponibilités
  - Dépend de : UserFixtures
- ✅ **ProjectFixtures** - 18 projets
  - Dépend de : UserFixtures, EventFixtures, LocationFixtures
- ✅ **ContractFixtures** - 20 contrats
  - Dépend de : ProjectFixtures, BenefitFixtures, ModelContractFixtures
- ✅ **RequestFixtures** - 13 demandes de contrats
  - Dépend de : ContractFixtures, UserFixtures

## ✅ Migration terminée

## Commandes de test

### Charger les fixtures
```bash
# Via Docker
docker exec makeitbook-back php bin/console doctrine:fixtures:load --no-interaction

# Via Makefile (avec reset de la base)
make fixtures
```

### Vérifier les données chargées
```bash
docker exec makeitbook-back php bin/console doctrine:query:sql "SELECT COUNT(*) FROM user"
docker exec makeitbook-back php bin/console doctrine:query:sql "SELECT COUNT(*) FROM job"
docker exec makeitbook-back php bin/console doctrine:query:sql "SELECT COUNT(*) FROM contract"
docker exec makeitbook-back php bin/console doctrine:query:sql "SELECT COUNT(*) FROM request"
```

## ✅ Migration réussie

Toutes les fixtures YAML Hautelook/AliceBundle ont été converties en fixtures PHP DoctrineFixturesBundle.

## Notes importantes

### Différences avec les fixtures YAML

#### Gestion des relations multiples
```yaml
# YAML (Hautelook)
locations: '<numberBetween(1, 3)>x @location_*'

# PHP (DoctrineFixturesBundle)
$numLocations = $faker->numberBetween(1, 3);
for ($j = 0; $j < $numLocations; $j++) {
    $rate->addLocation($this->getReference('location_' . $faker->numberBetween(1, 10)));
}
```

#### Gestion des dates
```yaml
# YAML
createdAt: '<datetime("now")>'

# PHP
$entity->setCreatedAt(new \DateTimeImmutable('now'));
```

#### Gestion des valeurs optionnelles
```yaml
# YAML
updatedAt: 50%? <dateTimeBetween("-1 day","now")>

# PHP
if ($faker->boolean(50)) {
    $entity->setUpdatedAt(new \DateTimeImmutable(...));
}
```

### Références croisées

Toutes les fixtures utilisent des constantes publiques pour les références :

```php
// Dans UserFixtures
public const USER_ADMIN = 'user_admin';
$this->addReference(self::USER_ADMIN, $userAdmin);

// Dans une autre fixture
$user = $this->getReference(UserFixtures::USER_ADMIN);
```

Cela permet :
- ✅ Autocomplétion IDE
- ✅ Refactoring sûr
- ✅ Détection d'erreurs à la compilation
- ✅ Code auto-documenté
