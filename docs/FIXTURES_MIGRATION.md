# Migration des Fixtures - Hautelook vers DoctrineFixturesBundle

## Vue d'ensemble

Les fixtures ont été migrées de **Hautelook/AliceBundle** (YAML) vers **DoctrineFixturesBundle** (classes PHP).

## Avantages de la nouvelle approche

✅ **Typage fort** : PHP avec types stricts vs YAML  
✅ **IDE support** : Autocomplétion et détection d'erreurs  
✅ **Contrôle total** : Logique complexe en PHP natif  
✅ **Performances** : Pas de parsing YAML  
✅ **Maintenance** : Code moderne et maintenable  

## Structure des fixtures

```
src/DataFixtures/
├── JobFixtures.php              # Métiers/Jobs
├── EventFixtures.php            # Types d'événements
├── BenefitFixtures.php          # Prestations
├── FrenchRegionFixtures.php     # Régions françaises
├── FrenchDepartmentFixtures.php # Départements français
├── LocationFixtures.php         # Adresses/Localisations
├── VatRateFixtures.php          # Taux de TVA
├── ModelContractFixtures.php    # Modèles de contrats
├── UserFixtures.php             # Utilisateurs
└── ... (autres entités à créer)
```

## Fixtures créées

### ✅ Toutes les entités migrées (17 fixtures)

#### Entités de base (sans dépendances)
- **JobFixtures** : 8 jobs fixes + 5 aléatoires
- **EventFixtures** : 8 événements fixes + 5 aléatoires
- **BenefitFixtures** : 4 prestations fixes + 5 aléatoires
- **FrenchRegionFixtures** : 18 régions françaises
- **VatRateFixtures** : 4 taux de TVA (0%, 5.5%, 10%, 20%)
- **ModelContractFixtures** : 6 modèles de contrats
- **SocialNetworkFixtures** : 4 réseaux sociaux (Facebook, Instagram, Twitter, Youtube)

#### Entités avec dépendances
- **FrenchDepartmentFixtures** : 27 départements français
  - Dépend de : `FrenchRegionFixtures`
- **LocationFixtures** : 11 adresses/localisations
  - Dépend de : `FrenchDepartmentFixtures`
- **UserFixtures** : 4 users fixes (admin, photographe, vidéaste, organisateur) + 9 aléatoires
  - Dépend de : `JobFixtures`
- **LinkFixtures** : 10 liens de réseaux sociaux pour les utilisateurs
  - Dépend de : `UserFixtures`, `SocialNetworkFixtures`
- **RateFixtures** : 11 tarifs de prestation
  - Dépend de : `UserFixtures`, `BenefitFixtures`
- **AvailabilityFixtures** : 51 périodes de disponibilité (3 mois de données)
  - Dépend de : `UserFixtures`
- **ProjectFixtures** : 18 projets
  - Dépend de : `UserFixtures`, `EventFixtures`, `LocationFixtures`
- **ContractFixtures** : 20 contrats
  - Dépend de : `ProjectFixtures`, `BenefitFixtures`, `ModelContractFixtures`
- **RequestFixtures** : 13 demandes de contrats (avec intégration Yousign)
  - Dépend de : `ContractFixtures`, `UserFixtures`

## Utilisation

### Charger toutes les fixtures
```bash
# Via Docker
docker exec makeitbook-back php bin/console doctrine:fixtures:load --no-interaction

# Via Makefile (si configuré)
make fixtures
```

### Charger une fixture spécifique
```bash
docker exec makeitbook-back php bin/console doctrine:fixtures:load \
  --group=job --no-interaction
```

### Ajouter des groupes (optionnel)
```php
class JobFixtures extends Fixture
{
    // Ajouter cette méthode pour créer des groupes
    public static function getGroups(): array
    {
        return ['job', 'base'];
    }
}
```

## Références entre fixtures

### Créer une référence
```php
$this->addReference('user_admin', $userAdmin);
```

### Utiliser une référence
```php
$user = $this->getReference(UserFixtures::USER_ADMIN);
```

### Déclarer les dépendances
```php
public function getDependencies(): array
{
    return [
        JobFixtures::class,
        LocationFixtures::class,
    ];
}
```

## Constantes publiques

Utilisez des constantes pour les références importantes :

```php
class UserFixtures extends Fixture
{
    public const USER_ADMIN = 'user_admin';
    public const USER_TEST = 'user_test';
    
    // ...
    
    $this->addReference(self::USER_ADMIN, $userAdmin);
}

// Dans une autre fixture
$admin = $this->getReference(UserFixtures::USER_ADMIN);
```

## Faker pour données aléatoires

```php
use Faker\Factory as FakerFactory;

$faker = FakerFactory::create('fr_FR');

$user->setFirstname($faker->firstName());
$user->setEmail($faker->unique()->safeEmail());
$user->setPhoneNumber($faker->e164PhoneNumber());
```

## Ordre d'exécution

L'ordre est géré automatiquement via `getDependencies()` :

1. JobFixtures, EventFixtures, BenefitFixtures, VatRateFixtures, ModelContractFixtures (pas de dépendances)
2. FrenchRegionFixtures (pas de dépendances)
3. FrenchDepartmentFixtures (dépend de FrenchRegionFixtures)
4. LocationFixtures (dépend de FrenchDepartmentFixtures)
5. UserFixtures (dépend de JobFixtures)
6. ... (autres fixtures selon dépendances)

## Migration d'une fixture YAML existante

### 1. Ancienne version (YAML)
```yaml
App\Entity\User:
  user_admin:
    username: admin
    email: admin@example.com
    roles: ["ROLE_ADMIN"]
    job: '@job_admin'
```

### 2. Nouvelle version (PHP)
```php
class UserFixtures extends Fixture implements DependentFixtureInterface
{
    public const USER_ADMIN = 'user_admin';

    public function load(ObjectManager $manager): void
    {
        $userAdmin = new User();
        $userAdmin->setUsername('admin');
        $userAdmin->setEmail('admin@example.com');
        $userAdmin->setRoles(['ROLE_ADMIN']);
        $userAdmin->setJob($this->getReference(JobFixtures::JOB_ADMIN));
        
        $manager->persist($userAdmin);
        $this->addReference(self::USER_ADMIN, $userAdmin);
        
        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [JobFixtures::class];
    }
}
```

## Bonnes pratiques

1. **Une classe par entité** : Facilite la maintenance
2. **Constantes pour références** : Évite les erreurs de typage
3. **Dépendances explicites** : Via `getDependencies()`
4. **Faker pour aléatoire** : Données réalistes
5. **Références nommées** : `user_admin`, `job_photographe`, etc.
6. **Flush à la fin** : Un seul `$manager->flush()` par fixture

## Désinstallation de Hautelook (optionnel)

Une fois toutes les fixtures migrées :

```bash
docker exec makeitbook-back composer remove hautelook/alice-bundle
```

Supprimer les anciens fichiers YAML :
```bash
rm -rf back/fixtures/*.yml
```

## Prochaines étapes

1. ✅ Créer les fixtures manquantes (SocialNetwork, Link, Rate, Availability, Project, Contract, Request)
2. ✅ Tester le chargement complet
3. ✅ Vérifier l'intégrité des données
4. ✅ Mettre à jour la documentation
5. ⏳ Désinstaller Hautelook si tout fonctionne

## Support

En cas de problème :
- Vérifier les dépendances entre fixtures
- Vérifier que toutes les références existent
- Vider le cache : `php bin/console cache:clear`
- Recréer la base : `php bin/console doctrine:schema:drop --force && php bin/console doctrine:schema:create`
