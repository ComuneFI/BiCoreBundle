<?php

declare(strict_types=1);

namespace Cdf\BiCoreBundle\Twig\Extension;

use Cdf\BiCoreBundle\Utils\Tabella\ParametriTabella;
use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;
use Twig\TwigFunction;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

class UtilitaExtension
{
    public function __construct(private readonly ParameterBagInterface $parameterBag)
    {
    }

    #[\Twig\Attribute\AsTwigFunction(name: 'json_decode')]
    public function jsonDecode(string $string): mixed
    {
        return json_decode($string);
    }

    #[\Twig\Attribute\AsTwigFunction(name: 'parameter')]
    public function getParameter(string $parameter): bool|string|int|float|\UnitEnum|array|null
    {
        return $this->parameterBag->get($parameter);
    }

    #[\Twig\Attribute\AsTwigFilter(name: 'getparametrotabella')]
    public function getParametroTabella(string $parametro): string
    {
        return ParametriTabella::getParameter($parametro);
    }

    #[\Twig\Attribute\AsTwigFilter(name: 'larghezzacolonna')]
    public function getLarghezzacolonna(?string $larghezza): string
    {
        if ($larghezza) {
            return 'biw-' . $larghezza;
        }

        return 'biw-5';
    }
}
