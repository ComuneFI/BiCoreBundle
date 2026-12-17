<?php

namespace Cdf\BiCoreBundle\Twig\Extension;

use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

class HeaderTabellaExtension
{

    /**
     *
     * @param array<mixed> $modellocampo
     */
    #[\Twig\Attribute\AsTwigFunction(name: 'sort_class')]
    public function sortClass(string $colonneordinamento, array $modellocampo): string
    {
        if (true === $modellocampo['association'] || true === $modellocampo['campoextra']) {
            $sorttype = '';
        } else {
            $cursort = json_decode($colonneordinamento, true);
            if (array_key_exists($modellocampo['nomecampo'], $cursort)) {
                if ('ASC' == $cursort[$modellocampo['nomecampo']]) {
                    $sorttype = 'sorting_asc';
                } else {
                    $sorttype = 'sorting_desc';
                }
            } else {
                $sorttype = 'sorting';
            }
        }

        return $sorttype;
    }
}
