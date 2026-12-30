<?php

declare(strict_types=1);

namespace App\Advent\Infrastructure\Progress;

use App\Advent\Domain\SolvedPartStore;
use App\Entity\AocDay;
use App\Entity\AocYear;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;

final readonly class DoctrineSolvedPartStore implements SolvedPartStore
{
    private const int MAX_RETRIES = 3;

    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    public function isSolved(int $year, int $day, int $part): bool
    {
        $row = $this->entityManager->createQueryBuilder()
            ->select('d.part1Status AS part1Status, d.part2Status AS part2Status')
            ->from(AocDay::class, 'd')
            ->innerJoin('d.year', 'y')
            ->where('y.yearNumber = :year')
            ->andWhere('d.dayNumber = :day')
            ->setParameter('year', $year)
            ->setParameter('day', $day)
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();

        if (!is_array($row)) {
            return false;
        }

        return ($part === 1 ? $row['part1Status'] : $row['part2Status']) === AocDay::STATUS_SOLVED;
    }

    public function markSolved(int $year, int $day, int $part): void
    {
        $this->updateStatus($year, $day, $part, true);
    }

    public function markOpen(int $year, int $day, int $part): void
    {
        $this->updateStatus($year, $day, $part, false);
    }

    private function updateStatus(int $year, int $day, int $part, bool $solved): void
    {
        $this->entityManager->clear();

        for ($attempt = 1; $attempt <= self::MAX_RETRIES; ++$attempt) {
            try {
                $this->entityManager->wrapInTransaction(function () use ($year, $day, $part, $solved): void {
                    $aocYear = $this->findOrCreateYear($year);
                    $aocDay = $this->findOrCreateDay($aocYear, $day);

                    if ($solved) {
                        $aocDay->markSolved($part);
                    } else {
                        $aocDay->markOpen($part);
                    }

                    $this->entityManager->flush();
                });

                return;
            } catch (UniqueConstraintViolationException $exception) {
                $this->entityManager->clear();

                if ($attempt === self::MAX_RETRIES) {
                    throw $exception;
                }
            }
        }
    }

    private function findOrCreateYear(int $year): AocYear
    {
        $aocYear = $this->entityManager->getRepository(AocYear::class)
            ->findOneBy(['yearNumber' => $year]);

        if ($aocYear instanceof AocYear) {
            return $aocYear;
        }

        $aocYear = new AocYear($year, 25);
        $this->entityManager->persist($aocYear);

        return $aocYear;
    }

    private function findOrCreateDay(AocYear $aocYear, int $day): AocDay
    {
        $aocDay = $this->entityManager->getRepository(AocDay::class)
            ->findOneBy(['year' => $aocYear, 'dayNumber' => $day]);

        if ($aocDay instanceof AocDay) {
            return $aocDay;
        }

        $aocDay = new AocDay($aocYear, $day);
        $this->entityManager->persist($aocDay);

        return $aocDay;
    }
}
