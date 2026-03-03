# ProjectStatus Enum

Énumération des statuts de projet disponibles dans l'application.

## Valeurs disponibles

| Valeur | Constante | Label | Couleur de badge |
|--------|-----------|-------|------------------|
| 1 | `ProjectStatus::DRAFT` | Brouillon | gray |
| 2 | `ProjectStatus::VALIDATE` | Validé | green |
| 3 | `ProjectStatus::PENDING` | En attente | yellow |
| 4 | `ProjectStatus::CANCEL` | Annulé | red |
| 5 | `ProjectStatus::DONE` | Terminé | blue |

## Utilisation

### Dans les entités

```php
use App\Enum\ProjectStatus;

class Project
{
    #[ORM\Column(type: 'integer', enumType: ProjectStatus::class)]
    private ProjectStatus $status;
    
    public function __construct()
    {
        $this->status = ProjectStatus::DRAFT;
    }
    
    public function getStatus(): ?ProjectStatus
    {
        return $this->status;
    }
    
    public function setStatus(ProjectStatus $status): self
    {
        $this->status = $status;
        return $this;
    }
}
```

### Dans les contrôleurs

```php
use App\Enum\ProjectStatus;

// Créer un projet avec un statut
$project = new Project();
$project->setStatus(ProjectStatus::DRAFT);

// Comparer le statut
if ($project->getStatus() === ProjectStatus::PENDING) {
    // Faire quelque chose
}

// Obtenir le label
$statusLabel = $project->getStatus()->label(); // "En attente"

// Obtenir la couleur du badge
$badgeColor = $project->getStatus()->badge(); // "yellow"

// Convertir depuis un entier (depuis l'API ou la base de données)
$status = ProjectStatus::fromInt(3); // ProjectStatus::PENDING

// Obtenir la valeur entière
$statusValue = ProjectStatus::VALIDATE->value; // 2
```

### Dans les templates

```php
// Afficher le statut avec son label
echo $project->getStatus()->label();

// Afficher un badge coloré
$badgeColor = $project->getStatus()->badge();
echo "<span class='badge badge-{$badgeColor}'>{$project->getStatus()->label()}</span>";
```

### Dans les fixtures (YAML)

Les fixtures continuent d'utiliser les valeurs entières :

```yaml
App\Entity\Project:
    project_1:
        status: 1  # DRAFT
        # ...
    
    project_2:
        status: 2  # VALIDATE
        # ...
    
    project_random_{1..10}:
        status: <numberBetween(1,5)>
        # ...
```

## API

L'API retourne toujours les valeurs entières pour la rétrocompatibilité :

```json
{
  "id": 1,
  "title": "Mon projet",
  "status": 3,
  ...
}
```

## Migration depuis l'ancien système

Aucune migration de base de données n'est nécessaire car :
- Les valeurs en base restent des entiers (1-5)
- L'enum PHP utilise le backing type `int`
- Doctrine gère automatiquement la conversion entre l'entier en base et l'enum PHP
- L'API Platform sérialise automatiquement l'enum en entier pour le JSON

Le code existant continue de fonctionner sans modification.
