<?php 

namespace App\Dto;

use App\Entity\Project;
use Symfony\Component\Serializer\Annotation\Groups;

final class ProjectInput
{
    /**
     * @Groups({"project:post"})
     */
    public ?LocationInput $location = null;

    /**
     * @Groups({"project:post"})
     */
    public string $deadlineDate;

    /**
     * @Groups({"project:post"})
     */
    public string $startDate;

    /**
     * @Groups({"project:post"})
     */
    public string $endDate;

    /**
     * @Groups({"project:post"})
     */
    public $applicant;

    /**
     * @Groups({"project:post"})
     */
    public $event;

    /**
     * @Groups({"project:post"})
     */
    public $description;

    /**
     * @Groups({"project:post"})
     */
    public $transportFree;

    /**
     * @Groups({"project:post"})
     */
    public $title;

    /**
     * @Groups({"project:post"})
     */
    public $benefits;
    
}