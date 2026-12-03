<?php
// https://adventofcode.com/2026/day/1 - part 1
// Run: aoc run 1 1 s   (sample)   |   aoc run 1 1   (real input)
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
$input_array = [];
foreach ($lines as $line) {
	$n = $ints($line);
	$input_array[] = $n[0];
}

$occurences = array_count_values($input_array);
// print_r($occurences);
arsort($occurences);
// print_r($occurences);
// echo "---\n";
// print_r(array_slice(array_keys($occurences),0,3));
$occurences_sorted = array_keys($occurences);
$top3 = array_slice($occurences_sorted,0,3);
print_r($top3);
$answer = array_product($top3); 
echo "Answer: $answer" . PHP_EOL;
