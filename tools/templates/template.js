// https://adventofcode.com/{{YEAR}}/day/{{DAY}} - part {{PART}}
// Run: aoc run {{DAY}} {{PART}} s   (sample)   |   aoc run {{DAY}} {{PART}}   (real input)
import { readFileSync } from 'fs';

const raw = readFileSync(0, 'utf8').replace(/\r/g, '').trimEnd();
const lines = raw.split('\n');
const blocks = raw.split('\n\n').map(b => b.split('\n'));       // groups separated by blank lines
const grid = lines.map(l => [...l]);                             // grid[y][x]
const ints = s => (s.match(/-?\d+/g) ?? []).map(Number);         // all integers in a string
const H = grid.length, W = grid[0]?.length ?? 0;
const inside = (x, y) => x >= 0 && y >= 0 && x < W && y < H;
const DIRS4 = [[0, -1], [1, 0], [0, 1], [-1, 0]];                // N E S W
const DIRS8 = [[0, -1], [1, -1], [1, 0], [1, 1], [0, 1], [-1, 1], [-1, 0], [-1, -1]];
const key = (...a) => a.join(',');                               // for Map/Set keys

let answer = 0;

for (const line of lines) {
    const n = ints(line);
    answer += n.length;
}

console.log(answer);
