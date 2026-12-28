<?php

declare(strict_types=1);

namespace App\Advent\Presentation\Web\Controller;

use App\Advent\Application\Bus\CommandBus;
use App\Advent\Application\Bus\QueryBus;
use App\Advent\Application\Command\MarkOpen\MarkOpenCommand;
use App\Advent\Application\Command\MarkSolved\MarkSolvedCommand;
use App\Advent\Application\Command\RunSolution\RunSolutionCommand;
use App\Advent\Application\Query\GetPuzzle\GetPuzzleQuery;
use App\Advent\Application\Query\GetPuzzleMenu\GetPuzzleMenuQuery;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PuzzleController extends AbstractController
{
    public function __construct(
        private readonly CommandBus $commandBus,
        private readonly QueryBus $queryBus
    )
    {
    }
    #[Route('/', name: 'aoc_home', methods: ['GET'])]
    public function home(): Response
    {
        $menu = $this->queryBus->dispatch(new GetPuzzleMenuQuery());

        return $this->render('puzzle/menu.html.twig', [
            'years' => $menu->years,
            'days' => $menu->days,
            'parts' => $menu->parts,
            'dayProgresses' => $menu->dayProgresses,
            'partStatuses' => $menu->partStatuses,
            'selectedYear' => $menu->selectedYear,
            'selectedDay' => $menu->selectedDay,
            'selectedPart' => $menu->selectedPart,
        ]);
    }

    #[Route('/{year}', name: 'aoc_year', requirements: ['year' => '\d{4}'], methods: ['GET'])]
    public function year(int $year): Response
    {
        $menu = $this->queryBus->dispatch(new GetPuzzleMenuQuery($year));

        return $this->render('puzzle/menu.html.twig', [
            'years' => $menu->years,
            'days' => $menu->days,
            'parts' => $menu->parts,
            'dayProgresses' => $menu->dayProgresses,
            'partStatuses' => $menu->partStatuses,
            'selectedYear' => $menu->selectedYear,
            'selectedDay' => $menu->selectedDay,
            'selectedPart' => $menu->selectedPart,
        ]);
    }

    #[Route('/{year}/{day}', name: 'aoc_day', requirements: ['year' => '\d{4}', 'day' => '\d{1,2}'], methods: ['GET'])]
    public function day(int $year, int $day): Response
    {
        $menu = $this->queryBus->dispatch(new GetPuzzleMenuQuery($year, $day));

        return $this->render('puzzle/menu.html.twig', [
            'years' => $menu->years,
            'days' => $menu->days,
            'parts' => $menu->parts,
            'dayProgresses' => $menu->dayProgresses,
            'partStatuses' => $menu->partStatuses,
            'selectedYear' => $menu->selectedYear,
            'selectedDay' => $menu->selectedDay,
            'selectedPart' => $menu->selectedPart,
        ]);
    }

    #[Route('/{year}/{day}/{part}', name: 'aoc_part', requirements: ['year' => '\d{4}', 'day' => '\d{1,2}', 'part' => '[1-2]'], methods: ['GET', 'POST'])]
    public function part(
        int $year,
        int $day,
        int $part,
        Request $request
    ): Response {
        $menu = $this->queryBus->dispatch(new GetPuzzleMenuQuery($year, $day, $part));
        $days = $menu->days;
        $parts = $menu->parts;

        if ($days === [] || !in_array($day, $days, true) || !in_array($part, $parts, true)) {
            throw $this->createNotFoundException('Puzzle not found.');
        }

        $part1Puzzle = $this->queryBus->dispatch(new GetPuzzleQuery($year, $day, 1));
        $part2Puzzle = $this->queryBus->dispatch(new GetPuzzleQuery($year, $day, 2));
        if ($part1Puzzle === null || $part2Puzzle === null) {
            throw $this->createNotFoundException('Puzzle not found.');
        }

        $input = '';
        $results = [
            1 => null,
            2 => null,
        ];
        $errorMessage = null;
        if ($request->isMethod('POST')) {
            $input = (string) $request->request->get('input', '');
            $result1Output = trim((string) $request->request->get('result_1_output', ''));
            $result2Output = trim((string) $request->request->get('result_2_output', ''));
            $results = [
                1 => $result1Output === '' ? null : ['output' => $result1Output],
                2 => $result2Output === '' ? null : ['output' => $result2Output],
            ];

            try {
                $results[$part] = $this->commandBus->dispatch(
                    new RunSolutionCommand($year, $day, $part, $input)
                );
            } catch (\InvalidArgumentException|\RuntimeException $exception) {
                $errorMessage = $exception->getMessage();
                if (!$request->headers->has('Turbo-Frame')) {
                    $this->addFlash('error', $errorMessage);
                }
            }

            $frameId = $request->headers->get('Turbo-Frame');
            if ($frameId === sprintf('part-result-%d', $part)) {
                return $this->render('puzzle/_part_result.html.twig', [
                    'frameId' => $frameId,
                    'result' => $results[$part],
                    'errorMessage' => $errorMessage,
                    'emptyText' => sprintf('Nog geen resultaat voor part %d.', $part),
                ]);
            }
        }

        return $this->render('puzzle/run.html.twig', [
            'years' => $menu->years,
            'days' => $days,
            'parts' => $parts,
            'dayProgresses' => $menu->dayProgresses,
            'partStatuses' => $menu->partStatuses,
            'partStatus' => in_array($part, $parts, true) ? 'not_started' : null,
            'selectedYear' => $year,
            'selectedDay' => $day,
            'selectedPart' => $part,
            'puzzlePart1' => $part1Puzzle,
            'puzzlePart2' => $part2Puzzle,
            'input' => $input,
            'results' => $results,
        ]);
    }

    #[Route('/admin/solutions', name: 'aoc_admin_solutions', methods: ['GET'])]
    public function adminSolutions(): Response
    {
        $menu = $this->queryBus->dispatch(new GetPuzzleMenuQuery());

        return $this->render('puzzle/admin_solutions.html.twig', [
            'solutionIndex' => $menu->index,
        ]);
    }

    #[Route('/{year}/{day}/{part}/solve', name: 'aoc_mark_solved', requirements: ['year' => '\d{4}', 'day' => '\d{1,2}', 'part' => '[1-2]'], methods: ['POST'])]
    public function markSolved(int $year, int $day, int $part): RedirectResponse
    {
        try {
            $this->commandBus->dispatch(new MarkSolvedCommand($year, $day, $part));
        } catch (\InvalidArgumentException $exception) {
            throw $this->createNotFoundException($exception->getMessage());
        } catch (\Throwable $exception) {
            $this->addFlash('error', $exception->getMessage());
        }

        return $this->redirectToRoute('aoc_part', [
            'year' => $year,
            'day' => $day,
            'part' => $part,
        ]);
    }

    #[Route('/{year}/{day}/{part}/open', name: 'aoc_mark_open', requirements: ['year' => '\d{4}', 'day' => '\d{1,2}', 'part' => '[1-2]'], methods: ['POST'])]
    public function markOpen(int $year, int $day, int $part): RedirectResponse
    {
        try {
            $this->commandBus->dispatch(new MarkOpenCommand($year, $day, $part));
        } catch (\InvalidArgumentException $exception) {
            throw $this->createNotFoundException($exception->getMessage());
        } catch (\Throwable $exception) {
            $this->addFlash('error', $exception->getMessage());
        }

        return $this->redirectToRoute('aoc_part', [
            'year' => $year,
            'day' => $day,
            'part' => $part,
        ]);
    }

}
