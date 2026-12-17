<?php

namespace Cdf\BiCoreBundle\Twig\Extension;

use Cdf\BiCoreBundle\Utils\Entity\DoctrineFieldReader;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

class ObjectToTabellaExtension
{
    public function __construct(private readonly string $tableprefix)
    {
    }

    /**
     *
     * @param mixed $object
     * @param string $type
     * @param array<mixed> $decodifiche
     * @return mixed|null
     */
    #[\Twig\Attribute\AsTwigFunction(name: 'object2view')]
    public function object2View($object, ?string $type = null, $decodifiche = null)
    {
        $dfr = new DoctrineFieldReader($this->tableprefix);

        return $dfr->object2View($object, $type, $decodifiche);
    }

    /**
     *
     * @param string $fieldname
     * @param mixed $object
     * @param array<mixed> $decodifiche
     * @return mixed|null
     */
    #[\Twig\Attribute\AsTwigFunction(name: 'field2object')]
    public function field2Object($fieldname, $object, $decodifiche = null)
    {
        $dfr = new DoctrineFieldReader($this->tableprefix);

        return $dfr->getField2Object($fieldname, $object, $decodifiche);
    }

    /**
     *
     * @param mixed $object
     * @return int|null
     */
    #[\Twig\Attribute\AsTwigFunction(name: 'joinfieldid')]
    public function joinFieldId($object)
    {
        if ($object) {
            return $object->getId();
        }

        return null;
    }
}
