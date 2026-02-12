<?php

/*
 * This file is part of the API Platform project.
 *
 * (c) Kévin Dunglas <dunglas@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types=1);

namespace App\Filter;

use ApiPlatform\Core\Bridge\Doctrine\Orm\Filter\AbstractFilter;
use ApiPlatform\Core\Api\IriConverterInterface;
use ApiPlatform\Core\Bridge\Doctrine\Orm\Filter\AbstractContextAwareFilter;
use ApiPlatform\Core\Bridge\Doctrine\Orm\Util\QueryBuilderHelper;
use ApiPlatform\Core\Bridge\Doctrine\Orm\Util\QueryNameGeneratorInterface;
use ApiPlatform\Core\Exception\InvalidArgumentException;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\DBAL\Types\Type;
use Doctrine\ORM\QueryBuilder;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\PropertyAccess\PropertyAccess;
use Symfony\Component\PropertyAccess\PropertyAccessorInterface;

/**
 * Filter the collection by given properties.
 *
 * @author Kévin Dunglas <dunglas@gmail.com>
 */
class CustomsearchFilter extends AbstractContextAwareFilter
{
    /**
     * @var string Exact matching
     */
    const STRATEGY_EXACT = 'exact';

    /**
     * @var string The value must be contained in the field
     */
    const STRATEGY_PARTIAL = 'partial';

    /**
     * @var string Finds fields that are starting with the value
     */
    const STRATEGY_START = 'start';

    /**
     * @var string Finds fields that are ending with the value
     */
    const STRATEGY_END = 'end';

    /**
     * @var string Finds fields that are starting with the word
     */
    const STRATEGY_WORD_START = 'word_start';

    protected $iriConverter;
    protected $propertyAccessor;
    protected $increment;

    /**
     * @param RequestStack|null $requestStack No prefix to prevent autowiring of this deprecated property
     */
    public function __construct(ManagerRegistry $managerRegistry, $requestStack = null, IriConverterInterface $iriConverter = null, PropertyAccessorInterface $propertyAccessor = null, LoggerInterface $logger = null, array $properties = null)
    {
        parent::__construct($managerRegistry, $requestStack, $logger, $properties);

        $this->increment = 0;
        $this->iriConverter = $iriConverter;
        $this->propertyAccessor = $propertyAccessor ?: PropertyAccess::createPropertyAccessor();
    }

    /**
     * {@inheritdoc}
     */
    public function getDescription(string $resourceClass): array
    {
        $description = [];

        $description["search"] = [
            'property' => 'search',
            'type' => 'string',
            'required' => false,
            'swagger' => [
                'description' => 'Recherche sur les produits',
                'name' => 'search',
                'type' => 'string',
            ],
        ];
        // $description["interdit"] = [
        //     'property' => 'interdit',
        //     'type' => 'string',
        //     'required' => false,
        //     'swagger' => [
        //         'description' => 'Recherche sur les produits interdits',
        //         'name' => 'interdit',
        //         'type' => 'string',
        //     ],
        // ];

        // $description["group"] = [
        //     'property' => 'group',
        //     'type' => 'integer',
        //     'required' => false,
        //     'swagger' => [
        //         'description' => "Recherche sur l'id groupe",
        //         'name' => 'group',
        //         'type' => 'integer',
        //     ],
        // ];

        // $description["family"] = [
        //     'property' => 'family',
        //     'type' => 'integer',
        //     'required' => false,
        //     'swagger' => [
        //         'description' => "Recherche sur l'id famille",
        //         'name' => 'family',
        //         'type' => 'integer',
        //     ],
        // ];

        // $description["chapter"] = [
        //     'property' => 'chapter',
        //     'type' => 'integer',
        //     'required' => false,
        //     'swagger' => [
        //         'description' => "Recherche sur l'id chapter",
        //         'name' => 'chapter',
        //         'type' => 'integer',
        //     ],
        // ];

        // $description["visioPresta"] = [
        //     'property' => 'visioPresta',
        //     'type' => 'integer',
        //     'required' => false,
        //     'swagger' => [
        //         'description' => "Recherche sur la visibilité des prestataires",
        //         'name' => 'visioPresta',
        //         'type' => 'integer',
        //     ],
        // ];

        // $description["excludeSupply"] = [
        //     'property' => 'supply',
        //     'type' => 'integer',
        //     'required' => false,
        //     'swagger' => [
        //         'description' => "Recherche sur les approvisionnements",
        //         'name' => 'excludeSupply',
        //         'type' => 'integer',
        //     ],
        // ];

        return $description;
    }

    /**
     * {@inheritdoc}
     */
    protected function filterProperty(string $property, $value, QueryBuilder $queryBuilder, QueryNameGeneratorInterface $queryNameGenerator, string $resourceClass, string $operationName = null)
    {
        $alias = $queryBuilder->getRootAliases()[0];
        $queryBuilder->leftJoin($alias . '.chapter', 'chap' . $this->increment);
        $this->increment++;
        $words = [];
        $wordsSpc = [];


        if ($property === 'search') {
            $searchOnNum = false;
            foreach (explode(' ', $value) as $i => $word) {
                $searchOnNumSql = '';
                if (strlen($word) > 3 && ctype_digit($word)) {
                    $searchOnNum = true;
                    $searchOnNumSql = $alias . '.num, ';
                }
                $words[] = ':word' . $i;
                $wordsSpc[] = ':word_spc' . $i;
                $queryBuilder->andWhere('(CONCAT_WS(\' \', ' . $searchOnNumSql . $alias . '.title, ' . $alias . '.description, chap0.name) LIKE :word' . $i . ')')
                    ->setParameter('word' . $i, '%' . $word . '%')
                    ->setParameter('word_spc' . $i, '% ' . $word . ' %');
            }
            $caseOnNum = '';
            $i = 1;
            if ($searchOnNum) {
                $caseOnNum = '
                WHEN ' . $alias . '.num like :fullsearh_starting THEN ' . $i++ . '
                WHEN ' . $alias . '.num like :fullsearh_nospc THEN ' . $i++;
            }
            $queryBuilder->addSelect('(CASE ' .
                $caseOnNum . '
                WHEN ' . $alias . '.title like :fullsearh_starting_spc THEN ' . $i++ . '
                
                WHEN concat(' . $alias . '.title, \' \') like :fullsearh_spc THEN ' . $i++ . '
                
                WHEN ' . $alias . '.title like :fullsearh_starting THEN ' . $i++ . '
                WHEN ' . $alias . '.title like :fullsearh_ending OR ' . $alias . '.title LIKE :fullsearh_nospc THEN ' . $i++ . '
                WHEN concat(' . $alias . '.title, \' \') like ' . implode( ' AND ' . $alias . '.title LIKE ', $wordsSpc) . ' THEN ' . $i++ . '                
                WHEN concat(\' \', ' . $alias . '.title, \' \') like ' . implode(' OR ' . $alias . '.title LIKE ', $wordsSpc) . ' THEN ' . $i++ . '
                WHEN ' . $alias . '.title like ' . implode(' AND ' . $alias . '.title LIKE ', $words) . ' THEN ' . $i++ . '
                WHEN ' . $alias . '.title like ' . implode(' OR ' . $alias . '.title LIKE ', $words) . ' THEN ' . $i++ . '
                WHEN ' . $alias . '.description like :fullsearh_spc THEN ' . $i++ . '
                WHEN ' . $alias . '.description like :fullsearh_nospc THEN ' . $i++ . '
                ELSE ' . $i . ' END) AS HIDDEN ORD ')
                ->setParameter('fullsearh_spc', '% ' . $value . ' %')
                ->setParameter('fullsearh_nospc', '%' . $value . '%')
                ->setParameter('fullsearh_ending', '%' . $value)
                ->setParameter('fullsearh_starting_spc', $value . ' %')
                ->setParameter('fullsearh_starting', $value . '%');
            $queryBuilder->orderBy('ORD', 'ASC');

            return;
        }
        // if ($property === 'group') {
        //     $queryBuilder
        //         ->andWhere($alias . '.group = :group')
        //         ->setParameter('group', $value);

        //     return;
        // }

        // if ($property === 'family') {
        //     $queryBuilder
        //         ->andWhere($alias . '.family = :family')
        //         ->setParameter('family', $value);

        //     return;
        // }

        // if ($property === 'chapter') {
        //     $queryBuilder
        //         ->andWhere($alias . '.chapter = :chapter')
        //         ->setParameter('chapter', $value);

        //     return;
        // }
        // // value is "0" keep '=='
        // if ($property === 'interdit') {
        //     $queryBuilder
        //         ->andWhere(
        //             $queryBuilder->expr()->orX()
        //                 ->add($queryBuilder->expr()->neq($alias.'.utilisation', 7))
        //                 ->add($queryBuilder->expr()->eq($alias.'.num', $queryBuilder->expr()->literal($value)))
        //         );
        // }

        // // value is "0" keep '=='
        // if ($property === 'nonew') {
        //     $queryBuilder
        //         ->andWhere($alias . '.new = 0');
        // }

        // if ($property === 'visioPresta') {
        //     $queryBuilder
        //         ->andWhere($alias . '.visioPresta = :visioPresta')
        //         ->setParameter('visioPresta', $value);
        // }

        // if ($property === 'excludeSupply') {
        //     $queryBuilder
        //         ->andWhere($alias . '.supply <> :excludeSupply')
        //         ->setParameter('excludeSupply', $value);
        // }
    }
}
