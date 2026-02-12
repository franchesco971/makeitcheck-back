<?php 

namespace App\Dto;

use Symfony\Component\Serializer\Annotation\Groups;

final class RegionInput
{
    /**
     * @Groups({"project:post"})
     */
    public ?string $id;

    /**
     * @Groups({"project:post"})
     */
    public ?string $label;

    public function __construct(
        ?string $id = '', 
        ?string $label = ''
    ) {
        $this->id = $id;
        $this->label = $label;
    }
}