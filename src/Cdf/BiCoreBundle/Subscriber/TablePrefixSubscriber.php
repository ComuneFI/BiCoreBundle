<?php

namespace Cdf\BiCoreBundle\Subscriber;

use Doctrine\ORM\Event\LoadClassMetadataEventArgs;
use Doctrine\ORM\Mapping\ManyToManyOwningSideMapping;

class TablePrefixSubscriber
{
    public function __construct(private readonly string $tableprefix)
    {
    }

    public function loadClassMetadata(LoadClassMetadataEventArgs $args): void
    {
        $classMetadata = $args->getClassMetadata();
        if ($classMetadata->isInheritanceTypeSingleTable() && !$classMetadata->isRootEntity()) {
            // if we are in an inheritance hierarchy, only apply this once
            return;
        }
        if (str_contains($classMetadata->namespace, 'Cdf\BiCoreBundle')) {
            $tableprefix = $this->tableprefix;
            $classMetadata->setPrimaryTable(['name' => $tableprefix . $classMetadata->getTableName()]);
            foreach ($classMetadata->associationMappings as $mapping) {
                if ($mapping instanceof ManyToManyOwningSideMapping) {
                    $mapping->joinTable->name = $tableprefix . $mapping->joinTable->name;
                }
            }
        }
    }
}