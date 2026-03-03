<?php 

namespace App\Dto;

use Symfony\Component\Serializer\Annotation\Groups;

final class LocationInput
{
    #[Groups(["project:post"])]
    public ?int $id;
    
    #[Groups(["project:post"])]
    public ?string $address;

    #[Groups(["project:post"])]
    public ?string $zipCode;

    #[Groups(["project:post"])]
    public ?string $city;

    #[Groups(["project:post"])]
    public ?string $country;

    #[Groups(["project:post"])]
    public ?string $frenchDepartment;

    public function __construct(
        ?string $address = null,
        ?string $zipCode = null,
        ?string $city = null,
        ?string $country = null,
        ?string $frenchDepartment = null
    ) {
        $this->address = $address;
        $this->zipCode = $zipCode;
        $this->city = $city;
        $this->country = $country;
        $this->frenchDepartment = $frenchDepartment;
    }
}