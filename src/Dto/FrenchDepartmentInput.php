<?php 

namespace App\Dto;

use Symfony\Component\Serializer\Annotation\Groups;

final class FrenchDepartmentInput
{
    /**
     * @Groups({"project:post"})
     */
    public ?string $id;

    /**
     * @Groups({"project:post"})
     */
    public ?string $label;

    /**
     * @Groups({"project:post"})
     */
    public ?RegionInput $region;

    public function __construct(
        ?string $id = '', 
        ?string $label = '', 
        ?RegionInput $region
    ) {
        $this->id = $id;
        $this->label = $label;
        $this->region = $region;
    }
}