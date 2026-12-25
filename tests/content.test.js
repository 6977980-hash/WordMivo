// Run: node tests/content.test.js
// No blocked word in the definitions or the public dataset, and harmless look-alikes are kept.
const assert = require('assert');
const fs = require('fs');
const path = require('path');
const read = (f) => fs.readFileSync(path.join(__dirname, '..', f), 'utf8').split(/\r?\n/).filter(Boolean);

const blocked = new Set(read('data/blocklist.txt').filter((l) => l[0] !== '#'));
const allowedIn = (f, re) => fs.readFileSync(path.join(__dirname, '..', f), 'utf8').match(re)[1].match(/'[a-z]+'/g).map((s) => s.slice(1, -1));
const allowed = allowedIn('includes/helpers.php', /TEXT_ALLOWED = array\(([^)]*)\)/);
assert.deepStrictEqual(allowed, allowedIn('data/clean_definitions.py', /TEXT_ALLOWED = \{([^}]*)\}/));

['snigger', 'niggardly', 'mishit', 'pussycat', 'grasshopper', 'spade', 'cock', 'queer', 'rape', 'gypsy'].forEach((w) => assert(!blocked.has(w), w));

const inText = (t) => t.toLowerCase().split(/[^a-z]+/).some((w) => blocked.has(w) && !allowed.includes(w));
read('data/definitions.tsv').forEach((line) => {
	const [word, ...groups] = line.split('\t');
	assert(!blocked.has(word), word);
	groups.forEach((g) => {
		assert(!inText(g.slice(g[0] === '=' ? 1 : 2)) && !/ethnic slur/.test(g), word);
		if (g.startsWith('s:')) { g.slice(2).split('|').forEach((s) => assert(!blocked.has(s), word)); }
	});
});

const words = read('assets/dataset/five-letter-words.csv').slice(1).map((l) => l.split(',')[0]);
const ranked = read('assets/dataset/wordle-starting-words-ranked.csv').slice(1).map((l) => l.split(','));
const likely = read('assets/dataset/likely-wordle-answers.txt');
const stats = JSON.parse(fs.readFileSync(path.join(__dirname, '../data/starting-words.json'), 'utf8'));
assert.strictEqual(words.length, stats.guesses);
assert.strictEqual(ranked.length, stats.guesses);
assert.strictEqual(likely.length, stats.answers);
words.concat(likely).forEach((w) => assert(!blocked.has(w), w));
ranked.forEach((r, i) => assert.strictEqual(+r[0], i + 1));
stats.popular.forEach((p) => assert.strictEqual(ranked[p.rank - 1][1], p.w));

// Names stay valid words but are never likely answers; pages and guides quote the current counts.
const notLikely = read('data/not-likely.txt').filter((l) => l[0] !== '#');
notLikely.forEach((w) => assert(words.includes(w) && !likely.includes(w), w));
const n = (x) => x.toLocaleString('en-US');
const readme = read('assets/dataset/README.md').join('\n');
assert(readme.includes(`| \`likely-wordle-answers.txt\` | ${n(stats.answers)} |`) && readme.includes(`all ${n(stats.answers)} likely answers`));
fs.readdirSync(path.join(__dirname, '../data/guides')).forEach((f) => {
	const text = read(`data/guides/${f}`).join('\n');
	assert(text.includes(n(stats.answers)) && text.includes(n(stats.guesses)) && !/8,602|2,130/.test(text), f);
	[...text.matchAll(/([\d,]+) likely (?:Wordle )?answers/g)].forEach((m) => assert(+m[1].replace(/,/g, '') <= stats.answers, m[0]));
});
console.log('content tests passed');
