<?php

namespace App\Advent\Infrastructure\Solution\Registry\TSP;

class PermutationGenerator
{
    /**
     * Generates all unique permutations of the given set of items.
     *
     * @param array<T> $items De set van items waaruit permutaties gemaakt moeten worden.
     * @return \Generator<array<T>> Een generator die elke unieke permutatie retourneert.
     * @template T
     * @param array<T> $items
     * @return \Generator<array<T>>
     */
    public function generate(array $items): \Generator
    {
        $n = count($items);
        if ($n === 0) {
            // Een lege lijst heeft slechts één permutatie: de lege lijst.
            yield [];
            return;
        }

        $this->recursiveGenerate($items, []);
    }

    /**
     * Private recursive function to yield permutations.
     *
     * @param array<mixed> $remainingItems De items die nog gebruikt kunnen worden.
     * @param array<mixed> $currentPermutation De permutatie die tot nu toe is opgebouwd.
     * @return void
     */
    private function recursiveGenerate(array $remainingItems, array $currentPermutation): iterable
    {
        if (empty($remainingItems)) {
            // Stapel de volledige permutatie en yield deze.
            yield $currentPermutation;
            return;
        }

        foreach ($remainingItems as $key => $item) {
            // 1. Nieuwe resterende items: alles behalve het huidige item.
            $remainingItems = $remainingItems;
            unset($remainingItems[$key]);
            $remainingItems = array_values($remainingItems); // Reset keys

            // 2. Nieuwe permutatie: bestaande permutatie plus het huidige item.
            $newPermutation = array_merge($currentPermutation, [$item]);

            // 3. Recursief oproepen en de resultaten doorgeven (yield from)
            // Dit zorgt voor het streamen van de resultaten.
            foreach ($this->recursiveGenerate($remainingItems, $newPermutation) as $permutation) {
                yield $permutation;
            }
        }
    }
}
