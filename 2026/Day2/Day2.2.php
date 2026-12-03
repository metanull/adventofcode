<?php
// https://adventofcode.com/2026/day/2 - part 2
// Run: aoc run 2 2 s   (sample)   |   aoc run 2 2   (real input)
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


$program = $lines[0];
$cnt = array_fill(0, 6, 0);
foreach (count_chars($program, 1) as $ch => $n) {  // get individual colors and frequency
	$cnt[strpos('roygbv', chr($ch))] = $n;     // remap the array keys, replacing the value by their position in the sequence roygbv (to get the distance)
}

$pos = 0;
$distance = 0;
while (true) {
    $distance += 6 * $cnt[$pos];               // same colour: 6 each, position unchanged
    $cnt[$pos] = 0;
    for ($d = 1; $d <= 5 && $cnt[($pos - $d + 6) % 6] === 0; $d++) {
	    // no-op; the loop just updates $d
    }
    if ($d > 5) {
	    break;                             // nothing left
    }
    $pos = ($pos - $d + 6) % 6;                // the colour d steps behind costs 6-d
    $distance += 6 - $d;
    $cnt[$pos]--;
}
echo $distance, PHP_EOL;

