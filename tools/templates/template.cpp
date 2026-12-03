// https://adventofcode.com/{{YEAR}}/day/{{DAY}} - part {{PART}}
// Run: aoc run {{DAY}} {{PART}} s   (sample)   |   aoc run {{DAY}} {{PART}}   (real input)
// Debug build (sanitizers): AOC_DEBUG=1 aoc run {{DAY}} {{PART}} s
#include <bits/stdc++.h>
using namespace std;
using ll = long long;

static vector<ll> ints(const string& s) {                      // all integers in a string
    vector<ll> v;
    for (size_t i = 0; i < s.size(); ++i) {
        bool neg = s[i] == '-' && i + 1 < s.size() && isdigit((unsigned char)s[i + 1]);
        if (!neg && !isdigit((unsigned char)s[i])) continue;
        size_t j = i + neg; ll x = 0;
        while (j < s.size() && isdigit((unsigned char)s[j])) x = x * 10 + (s[j++] - '0');
        v.push_back(neg ? -x : x); i = j - 1;
    }
    return v;
}

int main() {
    ios::sync_with_stdio(false);
    vector<string> lines;                                       // also the grid: lines[y][x]
    for (string l; getline(cin, l);) {
        if (!l.empty() && l.back() == '\r') l.pop_back();
        lines.push_back(l);
    }
    while (!lines.empty() && lines.back().empty()) lines.pop_back();

    vector<vector<string>> blocks(1);                           // groups separated by blank lines
    for (auto& l : lines) { if (l.empty()) blocks.emplace_back(); else blocks.back().push_back(l); }

    const int H = lines.size(), W = H ? lines[0].size() : 0;
    auto inside = [&](int x, int y) { return x >= 0 && y >= 0 && x < W && y < H; };
    const array<pair<int, int>, 4> DIRS4{{{0, -1}, {1, 0}, {0, 1}, {-1, 0}}};  // N E S W
    (void)inside; (void)DIRS4;

    ll answer = 0;

    for (auto& line : lines) {
        auto n = ints(line);
        answer += n.size();
    }

    cout << answer << '\n';
}
