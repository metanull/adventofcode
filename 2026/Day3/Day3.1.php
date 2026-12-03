<?php
// https://adventofcode.com/2026/day/3 - part 1
// Run: aoc run 3 1 s   (sample)   |   aoc run 3 1   (real input)
declare(strict_types=1);

$raw    = rtrim(str_replace("\r", '', stream_get_contents(STDIN)));
$lines  = explode("\n", $raw);
$blocks = array_map(fn($b) => explode("\n", $b), explode("\n\n", $raw)); // groups separated by blank lines
$grid   = array_map('str_split', $lines);                                // $grid[$y][$x]
$ints   = fn(string $s): array => preg_match_all('/-?\d+/', $s, $m) ? array_map('intval', $m[0]) : [];
$H = count($grid); $W = count($grid[0] ?? []);
$inside = fn(int $x, int $y): bool => $x >= 0 && $y >= 0 && $x < $W && $y < $H;
$cellvalue = fn(int $row, int $col): string => $grid[$row][$col];
const DIRS4 = [[0, -1], [1, 0], [0, 1], [-1, 0]];                         // N E S W
const DIRS8 = [[0, -1], [1, -1], [1, 0], [1, 1], [0, 1], [-1, 1], [-1, 0], [-1, -1]];

// var_dump($grid);

$answer = 0;
for($row = 0; $row < $W; $row++) {
	for($col = 0; $col < $H; $col++) {
		// echo "($row:$col) = {$cellvalue($row,$col)}", PHP_EOL;
		if($cellvalue($row,$col) != '#') {
			continue;
		}
		for($side = 1; $side < $W - $col && $side < $H - $row; $side ++) {
			$tl = $cellvalue($row, $col);
			$tr = $cellvalue($row, $col + $side);
			$bl = $cellvalue($row + $side, $col);
			$br = $cellvalue($row + $side, $col + $side);
			if( $tl == $tr && $tl == $bl && $tl == $br ) {
				// echo "Square ($side) in ($row:$col)", PHP_EOL;
				$answer ++;
			}
		}
	}
	// echo PHP_EOL;
}
echo $answer, PHP_EOL;
