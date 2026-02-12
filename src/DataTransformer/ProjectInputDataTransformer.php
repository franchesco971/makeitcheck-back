<?php 

namespace App\DataTransformer;

use ApiPlatform\Core\Api\IriConverterInterface;
use ApiPlatform\Core\DataTransformer\DataTransformerInterface;
use ApiPlatform\Core\Serializer\AbstractItemNormalizer;
use ApiPlatform\Core\Validator\ValidatorInterface;
use App\Dto\ProjectInput;
use App\Entity\Contract;
use App\Entity\Event;
use App\Entity\Location;
use App\Entity\ModelContract;
use App\Entity\Project;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;

final class ProjectInputDataTransformer implements DataTransformerInterface
{
    private IriConverterInterface $iriConverter;

    private ValidatorInterface $validator;

    private EntityManagerInterface $em;

    protected RequestStack $requestStack;
    
    public function __construct(IriConverterInterface $iriConverter, ValidatorInterface $validator, EntityManagerInterface $em, RequestStack $requestStack) {
        $this->iriConverter = $iriConverter;
        $this->validator = $validator;
        $this->em = $em;
        $this->requestStack = $requestStack;
    }

    protected function isMethodPut(): bool
    {
        return $this->requestStack->getCurrentRequest()->getMethod() === Request::METHOD_PUT;
    }
    
    public function transform($data, string $to, array $context = [])
    {
        // dd($data);
        // dd($context);
        // dd($data->location);
        // dd($data->location->adress);
        // dd(json_decode($data->location));

        

        $project = new Project();

        if ($this->isMethodPut()) {
            $project = $context[AbstractItemNormalizer::OBJECT_TO_POPULATE];
        }

        /** @var ProjectInput $data */
        $location = $this->getLocation($data);
        $event = $this->iriConverter->getItemFromIri($data->event);

        $project->setLocation($location);
        $project->setDeadlineDate(new \Datetime($data->deadlineDate));
        $project->setStartDate(new \Datetime($data->startDate));
        $project->setEndDate(new \Datetime($data->endDate));
        $project->setDescription($data->description);
        $project->setTransportFree($data->transportFree ?? false);
        $project->setTitle($data->title);
        $project->setEvent($this->iriConverter->getItemFromIri($data->event));
        $project->setApplicant($this->iriConverter->getItemFromIri($data->applicant));
        // dd($location);
        // if (!empty($data->benefits)) {
            $this->createContracts($project, $data->benefits, $event);
        // }

        // if (!empty($data->contracts)) {
        //     $this->createContracts($project, $data->contracts, $event);
        // }

        return $project;
    }
    
    public function supportsTransformation($data, string $to, array $context = []): bool
    {
        if ($data instanceof Project) {
            return false;
        }

        return Project::class === $to && null !== ($context['input']['class'] ?? null);
    }

    public function getLocation(ProjectInput $data)
    {
        $location = new Location();
        
        if ($this->isMethodPut()) {
            $location = $this->em->getRepository(Location::class)->find($data->location->id);
        }

        if ($data->location) {
            // dd($data->location);
            $location->setAddress($data->location->address ?? null);
            $location->setCity($data->location->city ?? null);
            $location->setCountry($data->location->country ?? 'France');
            $location->setZipcode($data->location->zipCode ?? null);
            $location->setFrenchDepartment($this->iriConverter->getItemFromIri($data->location->frenchDepartment));
        }
        // dd($location);
        $this->em->persist($location);

        $this->validator->validate($location);
        
        return $location;
    }

    /**
     * @todo Event subcribers
     */
    public function createContracts(Project $project, array $iriBenefits, Event $event)
    {        
        $defaultModel = $this->em->getRepository(ModelContract::class)->find(1);
        // dd($iriBenefits);
        foreach ($iriBenefits as $iriBenefit) {
            // dd($iriBenefit);
            $benefit = $this->iriConverter->getItemFromIri($iriBenefit['iri']);
            $contract = new Contract();
            if (!$iriBenefit['isNew']) {
                $contract = $this->em->getRepository(Contract::class)->find($iriBenefit['contractId']);
            }
            $contract->setBenefit($benefit);
            $contract->setProject($project);
            $contract->setRequestDate(new \Datetime());
            $contract->setModelContract($defaultModel);
            $contract->setStatus(Contract::UNSIGNED);

            $this->em->persist($contract);
        }
    }

    // public function putContracts(array $contracts)
    // {
    //     foreach ($contracts as $contract) {
    //         # code...
    //     }
    // }
}
