<?php 

namespace App\Dto;

use Symfony\Component\Serializer\Annotation\Groups;

final class LocationInput
{
     /**
     * @Groups({"project:post"})
     */
    public ?int $id;
    
    /**
     * @Groups({"project:post"})
     */
    public ?string $address;

    /**
     * @Groups({"project:post"})
     */
    public ?string $zipCode;

    /**
     * @Groups({"project:post"})
     */
    public ?string $city;

    /**
     * @Groups({"project:post"})
     */
    public ?string $country;

    /**
     * @Groups({"project:post"})
     */
    public ?string $frenchDepartment;

    public function __construct(
        ?string $adress = '', 
        ?string $zipCode = '', 
        ?string $city = '', 
        ?string $country = '', 
        ?string $frenchDepartment
    ) {
        $this->adress = $adress;
        $this->zipCode = $zipCode;
        $this->city = $city;
        $this->country = $country;
        $this->frenchDepartment = $frenchDepartment;
    }
}