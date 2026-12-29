# Changelog

## 0.7.4
- New year: the page cache is purged once when the year changes (UTC), so the footer copyright shows the new year on every page. No page title or text names a year that needs changing.

## 0.7.3
- Wordle Solver, Word Unscrambler and Crossword Solver pages: worked examples with the tools' real results, how to read the results, and common mistakes or limits (templates/tool-*.php). The examples open in the tool.
- Crossword Solver has an FAQ (and FAQPage data), like the other main tools.
- tests/examples.test.js checks the numbers in the examples against the word lists.

## 0.7.2
- Homepage FAQ and Best Starting Words: likely answers leave out simple plurals and past tenses, not all of them (WOMEN and FOUND are kept on purpose), so the wording now says that.
- FAQ: the number of common words has a thousands separator (2,014, not 2014) on every page.
- Methodology page: last updated date is December 25, 2026, when its text last changed (PAGES_VERSION 9).
- Letter Boxed solver: says that solutions of four or more words are not searched.

## 0.7.1
- Finders: Wordle wording (colours, "likely Wordle answers", "Great for Wordle") only on five-letter pages. The how-to explains the "not in this spot" row. Reset also cancels a search that is still running, and a letter that is both wanted and excluded is pointed out.
- Wordle Solver: says when no word fits the colours and when a half-typed row is left out. Quordle/Octordle: the same per board, plus notes for short words and the guess limit; a shared 13-guess game opened as Quordle keeps 9 rows.
- Wordle Analyzer: stops at the solving guess and names words that are not five letters long or not in our word list (readGame).
- Tiles: every colour now has at least 4.5:1 contrast, and green has a line and yellow two dots, so colour is not the only sign. Screen readers hear the result count instead of the whole list.
- "Useful next": up to three links to fitting tools and guides on every list and tool page (Pages::next_steps).
- Date archives are noindex. The Wordle Guides category has a canonical, a description and a clean heading.

## 0.7.0
- Likely Wordle answers: 116 words that rank high mainly as names or nationalities, or that a family game is unlikely to pick, are left out (data/not-likely.txt), so 2,014 are left. They stay valid in every finder, list and solver. DATA_REV 4 re-marks the words in the background after deploy.
- data/build-dataset.js rebuilds the public dataset and the opener ranking from the source lists (it was not in the repo before). RAISE stays first; page texts read the counts from data/starting-words.json.
- Guides: all five recalculated for the new list and kept in data/guides. update_guides() writes them into the posts once, only where the wording is exactly the old one (revisions keep the old text). The strategy guide no longer promises a win every time, states its tie-break rule and suggests TERMS for _IGHT.
- Letter Boxed solver: three-word solutions when nothing shorter exists, the number of solutions found, and example letters that can be solved.
- Word of the Day always shows a meaning that has an example.
- Wordle, Quordle, Spelling Bee and Letter Boxed solvers say that they use our own dictionary, not the game's list.
- About, Methodology and Word of the Day no longer mention the retired word pages (PAGES_VERSION 8).

## 0.6.9
- Privacy policy: the live page was edited in WP Admin, so 0.6.8 left it alone. Its three outdated passages are now replaced once, keeping the other edits (update_privacy_passages).

## 0.6.8
- Family-friendly filter: data/blocklist.txt now lists every offensive form (203 more words, with a written standard at the top of the file). Definitions, examples and synonyms are cleaned too (data/clean_definitions.py), so slurs no longer appear in the crossword solver, the word API or Word of the Day. DATA_REV 3 removes the words and syncs the definition table in the background after deploy; no import needed.
- Dataset: 20 offensive five-letter words removed (8,582 left). The 2,130 likely answers and every opener's figures are unchanged; ranks are renumbered.
- Analytics: GA4 gets page addresses without the query string (campaign tags stay), so letters, guesses, answers and clues are not sent.
- Share links: "s" and "p" clashed with WordPress search and post IDs. Finders now use "sort", the analyzer "game" and the crossword solver "pat"; old links redirect (301).
- Scrabble word finder and unscrambler: the full number of words is shown when only the first 1,000 are listed, with a sort choice (highest score or longest first). FAQ corrected; REST gains "sort" and "total".
- Links to retired word pages inside guide posts are shown as plain text (Words::unlink_retired); the posts themselves are not edited.
- Privacy policy lists which tools use the server, and explains page addresses and logs (PAGES_VERSION 7).

## 0.6.5
- Word pages retired: every /word/x/ URL now answers **410 Gone** with a small noindex page linking to the word finder and solvers. Google crawled our lists, tools and guides on 8-10 Nov and left most of them "Crawled - currently not indexed" while ~12.7K noindexed word pages stayed indexed, so the thin pages are now removed outright (a GSC temporary removal for the /word/ prefix was filed on 23 Nov). Words::GONE brings them back.
- Nothing links to word pages any more: list pages, the best starting words table, Word of the Day and the crossword clue solver show plain words; the REST word lookup returns `url: null`.
- The page cache (LiteSpeed) is purged once after each plugin version change.

## 0.6.4
- All word pages (/word/x/) are now `noindex, follow`; the word sitemaps (wp-sitemap-wordmivowords-*.xml) and their IndexNow submissions are off. Pages still load and link as before. The index keeps lists, tools, standard pages, the home page and guide posts (about 269 URLs). Words::INDEX_PAGES turns word indexing back on.

## 0.6.3
- Guides on the home page: a "Wordle guides" section with the 3 latest posts (title + excerpt) and a link to all guides once there are more.
- "Guides" in the main menu (when the Wordle Guides category has posts) and a "Wordle guides" footer group with the 5 latest posts.
- Category and tag archives with fewer than 5 posts are `noindex, follow` and left out of the sitemap (Seo::MIN_TERM_POSTS).

## 0.6.2
- Internal links to the game pages: every word page now links to the 5 letter lists starting and ending with its first and last letter (plus its own length's lists for 3-7 letters), the 5 letter word finder, Wordle solver, word unscrambler and anagram solver. Long words used to link to no list at all.
- Word pages: "Unscramble WORD", Wordle solver (5 letters) and 5 letter word finder links right under the intro.
- Tool pages: A-Z grids of 5 letter words starting with and ending in each letter, like the home page.
- Word pages of 8 or more letters are `noindex, follow` and left out of the word sitemap and IndexNow, so Google spends its crawl on game pages. They still load and pass links. Words::INDEX_MAX_LEN (7) sets the limit.
- Word page titles lead with the game question: "Is CRANE a Scrabble Word? Points & Anagrams". Meta descriptions give the Scrabble (and likely Wordle answer) fact first, then a short meaning.

## 0.6.1
- Family-friendly: data/blocklist.txt (profanity, sexual slang, slurs) is skipped at import and, after this deploy, removed from the word and definition tables in the background (DATA_REV 2), then likely answers, finder files and counts are rebuilt. Affects lists, finders, solvers, word pages and the sitemap.
- Dataset regenerated: 8,602 five-letter words, 2,130 likely answers, starting words re-ranked (RAISE still #1). Methodology page explains the filter (PAGES_VERSION 6).

## 0.6.0
- Word quality: lists, page counts, the finder, Wordle/Quordle solvers, anagram solver, unscrambler and Scrabble finder now use ENABLE dictionary words only (no names or junk such as "david", "aaron", "topsl"). Finder files and counts rebuild once in the background after deploy (no import needed); LiteSpeed cache is purged after rebuilds and imports.
- Removed Today's Wordle Hints (needed a daily manual answer); /todays-wordle-hints/ redirects to /wordle-solver/. Admin field removed.
- WordPress leftovers: sample "Hello world!" post and "Sample Page" are trashed once if unedited; author archives redirect to /about/ and the users sitemap is off.
- Favicon: PNG icons (48, 192), apple-touch-icon and /favicon.ico now show the WordMivo icon instead of the WordPress logo; Organization logo is a square 512px PNG.
- FAQ sections with FAQPage schema on the Wordle solver, anagram solver, word unscrambler and Scrabble word finder.
- Meta descriptions for word pages and Word of the Day are built from whole sentences and stay under 160 characters.
- Upper-case word URLs (/word/Crane/) redirect to lower case.
- Finder: "Find words" scrolls the results into view on phones.
- Fix: Wordle solver suggested the same best guess twice.

## 0.5.1
- Dataset page links to the Kaggle copy of the dataset (also in the Dataset schema sameAs and the README).

## 0.5.0
- Word of the Day (/word-of-the-day/): picked automatically each day from defined words with an example, never repeated, stored in option wordmivo_wotd; title changes daily; page cache expires at midnight.
- Open dataset: assets/dataset/ (five-letter-words.csv, likely-wordle-answers.txt, wordle-starting-words-ranked.csv, README, CC BY 4.0) and /wordle-word-list-download/ with schema.org Dataset markup.
- AI/GPT: /openapi.json describing the word API; new REST modes filter (Wordle-style pattern/include/exclude/notat) and define (meanings, synonyms, anagrams, score, page URL); higher rate limit for ChatGPT actions.

## 0.4.2
- /BingSiteAuth.xml served from the Bing code (Bing's XML-file verification method).

## 0.4.1
- Bing Webmaster Tools verification meta (msvalidate.01), default code set, editable in Tools > WordMivo.

## 0.4.0
- Crossword clue solver / reverse dictionary (/crossword-solver/): FULLTEXT search over WordNet meanings and synonyms, filtered by length or pattern (c???e); pattern-only search lists common words. DB_VERSION 4 (fulltext index).
- definitions.tsv now carries WordNet synonyms ("s:" group); word pages show a Synonyms section. Needs one Start import.
- Wordle analyzer: "Share my result" (emoji summary, no letters) and "Save image" (1080x1080 report card); share links hide the answer (ROT13 ?s=).
- Embeddable widgets: /embed/finder/{3-8}/ and /embed/wordle/ (noindex, frameable anywhere) and a /word-finder-widget/ page with copy-paste code that includes a credit link.
- Rack modes now check the blank limit in the handler so clue patterns may use many ? characters.

## 0.3.2
- IndexNow: key served at /{key}.txt; new URLs are submitted to Bing/IndexNow in the background after each import and page-set change, and posts/pages on publish. WP-CLI: wp wordmivo indexnow. Skipped on localhost.
- E-E-A-T: About page "Why I built WordMivo" by Ali Ahmad with LinkedIn; Methodology byline; Organization/Person/AboutPage schema with founder and sameAs.
- Social profile links setting (Tools > WordMivo): shown in the footer and as Organization sameAs.
- New data page /best-wordle-starting-words/ (data/starting-words.json, computed offline from our likely-answer list).

## 0.3.1
- SEO titles: keyword-rich titles for all tool pages; standard pages use "Title | WordMivo" without repeating the brand.
- Hand-written meta descriptions for About, Methodology, Contact, Privacy Policy and Terms (a page excerpt still overrides).
- Site name and tagline are filled once if empty or still the WordPress default.

## 0.3.0
- Word pages at /word/{word}/: meaning (WordNet 3.0), Scrabble score, letter tiles, word facts, anagrams, words you can make, FAQ + DefinedTerm schema. Defined dictionary words are indexable; inflected forms and non-dictionary words are noindex. New sitemap (wp-sitemap-wordmivowords-N.xml), ~23k most common words. Common words on list pages link to their word page.
- New data file data/definitions.tsv (built from WordNet 3.0; licence in data/WORDNET-LICENSE.txt) and a "defs" import stage. Needs one Start import.
- Wordle Game Analyzer (/wordle-analyzer/): skill and luck per guess, best guess at each step, shareable link.
- Spelling Bee solver, Letter Boxed solver (with one/two-word solutions) and Quordle/Octordle solver.
- Word pages set is switched on once on upgrade.

## 0.2.2
- Legal: source licences recorded correctly (Norvig list is MIT via norvig/pytudes; ENABLE public domain).
- Methodology page states we do not copy any game's official word or answer lists.
- Footer disclaimer now names Scrabble (Hasbro / Mattel) as well as Wordle (NYT).
- When ads are on, the privacy policy automatically adds the Google AdSense cookie disclosure and opt-out links.

## 0.1.0 — 2026-10-03
- First build from Prompt v6: plugin + bundled theme, word tables, batched importer (admin + WP-CLI), JSON word lists, finder, Wordle solver, anagram/unscramble/rack REST, daily Wordle hints, programmatic list pages, schema, sitemap provider, robots.txt, security headers, consent-gated GA4.
- One-time cleanup of `docs/` and `.git/` left in `public_html` by the first deploy (only when they match this repo).

## 0.1.1 — 2026-10-03
- Creates About, Methodology, Contact, Privacy Policy and Terms of Service pages once (never overwrites published pages).

## 0.1.2 — 2026-10-03
- FAQ section + FAQPage schema on finder hubs and list pages (direct answers for search and AI assistants).
- Organization schema, OG image (1200x630), favicon, meta description fallback for normal pages.
- /llms.txt for AI assistants.
- Site-wide footer links: finders, tools, 5-letter A-Z lists.

## 0.2.0 — 2026-10-03
- ENABLE dictionary (public domain) flags dictionary words and adds ~21k missing valid words.
- "Likely Wordle answer" estimate (~2,100 five-letter words: dictionary + common + not plural/past tense), shown first and marked with a green bar; "Only likely answers" filter.
- Finder: yellow "not in this spot" letters per position.
- Wordle solver: best starting words, best next guesses by expected remaining answers, hard mode.
- Shareable links for finder, solver and rack tools (URL updates as you search) + Copy link button.
- Standard pages refresh automatically when unedited. Admin notice asks for one re-import after this update.

## 0.2.1 — 2026-10-03
- Search Console verification meta for wordmivo.com set by default.
- Ad slots (AdSense): invisible and zero-cost while ads are off; when on, reserved height (no layout shift), lazy-loaded script, unfilled slots collapse, automatic /ads.txt. Settings in Tools > WordMivo.
