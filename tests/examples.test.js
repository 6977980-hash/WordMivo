// Run: node tests/examples.test.js
// The worked examples on the tool pages must match what the tools return with the current word lists.
const assert = require('assert');
const fs = require('fs');
const path = require('path');
const { checkGuess, wordleCandidates, bestGuesses, decodeGuesses } = require('../assets/js/wordmivo.js');
const file = (f) => fs.readFileSync(path.join(__dirname, '..', f), 'utf8');
const read = (f) => file(f).split(/\r?\n/).filter((l) => l && l[0] !== '#');
const n = (x) => x.toLocaleString('en-US');

// Wordle Solver.
const words = read('assets/dataset/five-letter-words.csv').slice(1).map((l) => l.split(',')).map((r) => [r[0], +r[1], +r[2], r[3] === '1' ? 2 : 0]);
const likelyAll = words.filter((w) => w[3]).map((w) => w[0]);
const state = (game) => {
	const all = wordleCandidates(words, decodeGuesses(game)).map((w) => w[0]);
	return { all, likely: all.filter((w) => likelyAll.includes(w)) };
};
const wordle = file('templates/tool-wordle-solver.php');
[...wordle.matchAll(/tile_row\( '([a-z]+)', '(\d+)' \)/g)].forEach(([, g, c]) => {
	assert.strictEqual(checkGuess(g, 'pound').map((s) => ['gray', 'yellow', 'green'].indexOf(s)).join(''), c, g);
});
let s = state('slate00000');
assert(wordle.includes(`${s.all.length} possible words, ${s.likely.length} likely answers`) && wordle.includes(`from ${s.all.length} words to one`));
assert.strictEqual(bestGuesses(s.likely, likelyAll.concat(s.likely), 5)[0], 'mourn');
s = state('slate00000.mourn02201');
assert.deepStrictEqual([...s.all].sort(), ['bound', 'found', 'hound', 'pound', 'wound', 'young']);
assert.strictEqual(bestGuesses(s.likely, likelyAll.concat(s.likely), 5)[0], 'phony');
const groups = {};
s.all.forEach((a) => { const k = checkGuess('phony', a).join(); groups[k] = (groups[k] || 0) + 1; });
assert.strictEqual(Math.max(...Object.values(groups)), 3);
assert.deepStrictEqual(state('slate00000.mourn02201.phony20120').all, ['pound']);
assert.deepStrictEqual(state('slate00000.mourn02200').likely.sort(), ['bough', 'couch', 'cough', 'dough', 'pouch']);

// Word Unscrambler.
const blocked = new Set(read('data/blocklist.txt'));
const dict = read('data/enable1.txt').map((w) => w.trim()).filter((w) => !blocked.has(w));
const fits = (w, letters) => {
	const left = letters.split('');
	return [...w].every((l) => { const i = left.indexOf(l); if (i < 0) { return false; } left.splice(i, 1); return true; });
};
const make = (letters) => dict.filter((w) => w.length >= 3 && w.length <= letters.length && fits(w, letters));
const unscramble = file('templates/tool-word-unscrambler.php');
const rows = [...unscramble.matchAll(/array\( '([a-z]+)', '([A-Z, ]+)', (\d+) \)/g)];
assert.strictEqual(rows.length, 6);
rows.forEach(([, letters, full, total]) => {
	const found = make(letters);
	assert.strictEqual(found.length, +total, letters);
	assert.deepStrictEqual(full.toLowerCase().split(', ').sort(), found.filter((w) => w.length === letters.length).sort(), letters);
});
const garden = make('garden');
[...unscramble.matchAll(/(\d) letters \((\d+) words\)/g)].forEach(([, len, count]) => assert.strictEqual(garden.filter((w) => w.length === +len).length, +count));
['grade', 'grand', 'raged', 'anger', 'range', 'redan', 'regna', 'drag', 'gear', 'read', 'near', 'age', 'red', 'ear', 'ran'].forEach((w) => assert(garden.includes(w), w));
const mid = dict.filter((w) => w.length >= 6 && w.length <= 8);
assert(unscramble.includes(`${n(mid.length)} words of six to eight letters`));
const shares = [...unscramble.matchAll(/<td>(ends in|starts with) -?([A-Z]+)-?<\/td><td>([\d.]+)%/g)];
assert.strictEqual(shares.length, 6);
shares.forEach(([, where, part, share]) => {
	const hit = mid.filter((w) => (where === 'ends in' ? w.endsWith(part.toLowerCase()) : w.startsWith(part.toLowerCase()))).length;
	assert.strictEqual((hit * 100 / mid.length).toFixed(1), share, part);
});

// Crossword Solver: word counts per pattern.
const patterns = [...file('templates/tool-crossword-solver.php').matchAll(/<td>([a-z?]{5})(?: \(length only\))?<\/td><td>([\d,]+)</g)];
assert.strictEqual(patterns.length, 4);
patterns.forEach(([, p, count]) => {
	const re = new RegExp(`^${p.replace(/\?/g, '.')}$`);
	assert.strictEqual(n(dict.filter((w) => re.test(w)).length), count, p);
});
console.log('example tests passed');
