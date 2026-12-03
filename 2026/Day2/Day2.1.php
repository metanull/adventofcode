<?php
// https://adventofcode.com/2026/day/2 - part 1
// Run: aoc run 2 1 s   (sample)   |   aoc run 2 1   (real input)
declare(strict_types=1);

$raw    = rtrim(str_replace("\r", '', stream_get_contents(STDIN)));
$lines  = explode("\n", $raw);
$blocks = array_map(fn($b) => explode("\n", $b), explode("\n\n", $raw)); // groups separated by blank lines
$grid   = array_map('str_split', $lines);                                // $grid[$y][$x]
$ints   = fn(string $s): array => preg_match_all('/-?\d+/', $s, $m) ? array_map('intval', $m[0]) : [];
$H = count($grid); $W = count($grid[0] ?? []);
$inside = fn(int $x, int $y): bool => $x >= 0 && $y >= 0 && $x < $W && $y < $H;
const DIRS4 = [[0, -1], [1, 0], [0, 1], [-1, 0]];                         // N E S W
const DIRS8 = [[0, -1], [1, -1], [1, 0], [1, 1], [0, 1], [-1, 1], [-1, 0], [-1, -1]];

$answer = 0;

foreach ($lines as $line) {
    $n = $ints($line);
    $answer += count($n);
}

// echo "Answer: $distance" . PHP_EOL;

$s = 'roygbv';
$l = strlen($s);
function stepto(int & $p, string $c) : int {
	global $s, $l;
	$i = 0;
	do {
		$p = $p < $l - 1 ? $p + 1 : 0;
		$i ++;
	} while ($s[$p] != $c);
	return $i;
}
$program = $lines[0];
$length = strlen($program);
$pointer = 0;
$distance = 0;
// echo "PROGRAM: $program" . PHP_EOL;
// echo "PTR: $pointer, VAL: {$s[$pointer]}, STEP: 0" . PHP_EOL;
for ($p = 0; $p < $length; $p++) {
	$step = stepto($pointer, $program[$p]);
	$distance += $step;
	// echo "PGM: {$program[$p]}, PTR: $pointer, VAL: {$s[$pointer]}, STEP: $step, DISTANCE: $distance" . PHP_EOL;
}

echo $distance, PHP_EOL;
