# aoc

Runs solutions in throwaway Docker containers (Node 24, PHP 8.5, g++ 15). Solutions read their input on stdin.

```bash
ln -s "$PWD/tools/aoc" ~/.local/bin/aoc   # install once

aoc new 3 [js|php|cpp]   # 2026/Day3/Day3.{1,2}.<ext> + sample-input.txt, from tools/templates/
aoc get 3                # download the input to 2026/Input/Day3.txt (git-ignored)
aoc run 3 1 s            # part 1 on the sample; without "s": the real input
aoc watch 3 1 s          # rerun on every save
AOC_DEBUG=1 aoc run 3 1  # C++ with sanitizers
aoc down                 # stop the containers
```

`aoc get` reads the `session` cookie of adventofcode.com from `~/.config/aoc/session` (chmod 600).
