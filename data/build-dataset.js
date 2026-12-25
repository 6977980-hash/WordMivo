#!/usr/bin/env node
/**
 * Rebuilds the five-letter dataset and the opener ranking from the source lists:
 *
 *     node data/build-dataset.js
 *
 * Writes assets/dataset/*.csv, likely-wordle-answers.txt and data/starting-words.json.
 * The likely-answer rule must match Importer::mark_likely() in includes/class-importer.php.
 * README.md in assets/dataset holds the row counts and is updated by hand.
 */
const fs = require('fs');
const path = require('path');
const { checkGuess } = require('../assets/js/wordmivo.js');

const LIKELY_MAX_RANK = 40000;
const file = (f) => path.join(__dirname, f);
const lines = (f) => fs.readFileSync(file(f), 'utf8').split(/\r?\n/).map((l) => l.trim()).filter((l) => l && l[0] !== '#');

const blocked = new Set(lines('blocklist.txt'));
const notLikely = new Set(lines('not-likely.txt'));
const dict = new Set(lines('enable1.txt').map((w) => w.toLowerCase()).filter((w) => !blocked.has(w)));
const rank = new Map();
lines('count_1w.txt').forEach((l, i) => {
	const w = l.split(/[\t ]/)[0].toLowerCase();
	if (!rank.has(w)) { rank.set(w, i + 1); }
});

const SCORES = { aeilnorstu: 1, dg: 2, bcmp: 3, fhvwy: 4, k: 5, jx: 8, qz: 10 };
const tile = {};
Object.entries(SCORES).forEach(([ls, n]) => ls.split('').forEach((l) => { tile[l] = n; }));
const score = (w) => w.split('').reduce((t, l) => t + tile[l], 0);

const words = [...dict].filter((w) => /^[a-z]{5}$/.test(w)).sort();
const isLikely = (w) => {
	const plural = /[^s]s$/.test(w) && (dict.has(w.slice(0, -1)) || (w.endsWith('es') && dict.has(w.slice(0, -2))));
	const past = w.endsWith('ed') && (dict.has(w.slice(0, -2)) || dict.has(w.slice(0, -1)));
	return (rank.get(w) || Infinity) <= LIKELY_MAX_RANK && !plural && !past && !notLikely.has(w);
};
const likely = words.filter(isLikely);
const likelySet = new Set(likely);

// Colour pattern as a base-3 number; same rules as checkGuess, without the arrays.
const codes = (w) => [...w].map((c) => c.charCodeAt(0) - 97);
const left = new Int8Array(26);
function pattern(g, a) {
	let p = 0;
	for (let i = 0; i < 5; i++) { if (g[i] !== a[i]) { left[a[i]]++; } }
	for (let i = 0; i < 5; i++) {
		p *= 3;
		if (g[i] === a[i]) { p += 2; } else if (left[g[i]] > 0) { left[g[i]]--; p += 1; }
	}
	for (let i = 0; i < 5; i++) { left[a[i]] = 0; }
	return p;
}
const value = { gray: 0, yellow: 1, green: 2 };
for (let i = 0; i < 20000; i++) {
	const g = words[(i * 7919) % words.length];
	const a = likely[(i * 104729) % likely.length];
	if (checkGuess(g, a).reduce((t, c) => t * 3 + value[c], 0) !== pattern(codes(g), codes(a))) { throw new Error(`pattern mismatch: ${g} ${a}`); }
}

const answers = likely.map(codes);
const ranked = words.map((w) => {
	const g = codes(w);
	const buckets = new Int32Array(243);
	let green = 0;
	answers.forEach((a) => {
		buckets[pattern(g, a)]++;
		if (g.some((c, i) => c === a[i])) { green++; }
	});
	return {
		w,
		sum: buckets.reduce((t, n) => t + n * n, 0),
		worst: Math.max(...buckets),
		patterns: buckets.filter((n) => n).length,
		green: Math.round((100 * green) / answers.length),
		answer: likelySet.has(w) ? 1 : 0
	};
});
// Ties (same average) go to the smaller worst case, then A to Z.
ranked.sort((a, b) => a.sum - b.sum || a.worst - b.worst || (a.w < b.w ? -1 : 1));
ranked.forEach((r, i) => { r.rank = i + 1; r.e = Math.round((10 * r.sum) / answers.length) / 10; });

const EOL = process.env.WM_EOL || '\n';
const write = (f, rows) => fs.writeFileSync(file(`../assets/dataset/${f}`), rows.join(EOL) + EOL);
write('five-letter-words.csv', ['word,scrabble_score,frequency_rank,is_likely_wordle_answer'].concat(
	words.slice().sort((a, b) => likelySet.has(b) - likelySet.has(a) || (rank.get(a) || Infinity) - (rank.get(b) || Infinity) || (a < b ? -1 : 1))
		.map((w) => [w, score(w), rank.get(w) || '', likelySet.has(w) ? 1 : 0].join(','))));
write('likely-wordle-answers.txt', likely);
write('wordle-starting-words-ranked.csv', ['rank,word,avg_answers_left,worst_case,feedback_patterns,green_chance_pct,is_likely_answer'].concat(
	ranked.map((r) => [r.rank, r.w, r.e, r.worst, r.patterns, r.green, r.answer].join(','))));

const POPULAR = process.env.WM_POPULAR ? process.env.WM_POPULAR.split(',') : JSON.parse(fs.readFileSync(file('starting-words.json'), 'utf8')).popular.map((p) => p.w);
const pick = (r, withRank) => Object.assign({ w: r.w, e: r.e, worst: r.worst, patterns: r.patterns, green: r.green, answer: r.answer }, withRank ? { rank: r.rank } : {});
fs.writeFileSync(file('starting-words.json'), JSON.stringify({
	answers: likely.length,
	guesses: words.length,
	top: ranked.slice(0, 25).map((r) => pick(r)),
	top_answers: ranked.filter((r) => r.answer).slice(0, 25).map((r) => pick(r)),
	popular: ranked.filter((r) => POPULAR.includes(r.w)).map((r) => pick(r, true)),
	worst: ranked.slice(-5).reverse().map((r) => pick(r))
}));
console.log(`${words.length} words, ${likely.length} likely answers, best opener ${ranked[0].w} (${ranked[0].e})`);
