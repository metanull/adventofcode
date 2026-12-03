<?php
// https://adventofcode.com/2026/day/3 - part 2
// Run: aoc run 3 2 s   (sample)   |   aoc run 3 2   (real input)
declare(strict_types=1);

$raw    = rtrim(str_replace("\r", '', stream_get_contents(STDIN)));
$lines  = explode("\n", $raw);
$blocks = array_map(fn($b) => explode("\n", $b), explode("\n\n", $raw)); // groups separated by blank lines
$grid   = array_map('str_split', $lines);                                // $grid[$y][$x]
$ints   = fn(string $s): array => preg_match_all('/-?\d+/', $s, $m) ? array_map('intval', $m[0]) : [];
$H = count($grid); $W = count($grid[0] ?? []);
$inside = fn(int $x, int $y): bool => $x >= 0 && $y >= 0 && $x < $W && $y < $H;
$cellvalue = fn(int $row, int $col): string => $grid[$row][$col];
// Square corners [row, col] from corner (row, col) and edge vector (a cols, b rows), rotated 90° for the 2nd edge
$corners = fn(int $row, int $col, int $a, int $b): array => [
	[$row, $col], [$row + $b, $col + $a], [$row + $a + $b, $col + $a - $b], [$row + $a, $col - $b],
];
const DIRS4 = [[0, -1], [1, 0], [0, 1], [-1, 0]];                         // N E S W
const DIRS8 = [[0, -1], [1, -1], [1, 0], [1, 1], [0, 1], [-1, 1], [-1, 0], [-1, -1]];

$answer = 0;
for($row = 0; $row < $H; $row++) {
	for($col = 0; $col < $W; $col++) {
		if($cellvalue($row,$col) != '#') {
			continue;
		}
		// a >= 1, b >= 0: one vector per square, so each square is counted once
		for($a = 1; $col + $a < $W && $row + $a < $H; $a ++) {
			for($b = 0; $b <= $col && $row + $a + $b < $H; $b ++) {
				$square = true;
				foreach($corners($row, $col, $a, $b) as [$r, $c]) {
					if($cellvalue($r, $c) != '#') {
						$square = false;
						break;
					}
				}
				if($square) {
					$answer ++;
				}
			}
		}
	}
}
echo $answer, PHP_EOL;
