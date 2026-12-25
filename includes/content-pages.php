<?php
/**
 * Standard site pages created once by the plugin (About, Methodology, Contact,
 * Privacy Policy, Terms). Editable afterwards in WP Admin > Pages.
 *
 * @package WordMivo
 */

namespace WordMivo;

defined( 'ABSPATH' ) || exit;

function standard_pages(): array {
	$updated = 'Last updated: October 3, 2026.';
	$email   = 'contact@wordmivo.com';
	$owner   = OWNER_NAME;
	$profile = OWNER_LINKEDIN;

	return array(
		'about'            => array(
			'title'   => 'About WordMivo',
			'content' => <<<HTML
<p>WordMivo is a free set of word tools for people who love word games. Whether you are stuck on today's Wordle, looking for a high-scoring Scrabble play, or just curious which five-letter words end in "y", WordMivo helps you find the right word in seconds.</p>
<h2>What you can do here</h2>
<ul>
<li><strong>Word finders</strong> for 3 to 8 letter words: enter the letters you know, the letters that must appear and the ones to leave out.</li>
<li><strong>Wordle solver</strong>: type your guesses and colours to see every answer that still fits, plus the best next guess.</li>
<li><strong>Wordle game analyzer</strong>: get a skill and luck score for every guess you played.</li>
<li><strong>Puzzle solvers</strong> for Spelling Bee, Letter Boxed, Quordle and Octordle.</li>
<li><strong>Anagram solver, word unscrambler and Scrabble word finder</strong>, including blank tiles.</li>
<li><strong>Crossword clue solver and Word of the Day</strong>, with word meanings from WordNet.</li>
<li><strong>Word lists</strong>: words that start with, end in or contain any letter, with the most common words shown first.</li>
</ul>
<h2>Why I built WordMivo</h2>
<p>Hi, I'm {$owner}. Like millions of people, I play Wordle and other word games most days. When I got stuck and looked for help, the word-finder sites I found were slow to load, packed with pop-ups, and listed thousands of obscure words in A to Z order, so the word I actually needed was buried somewhere on page twelve.</p>
<p>I built WordMivo to be the tool I wanted: pages that open instantly on a phone, common words first, honest about where the data comes from, and solvers that explain their suggestions instead of just spoiling the answer. Every tool on the site is free and needs no sign-up.</p>
<p>WordMivo is built and run by {$owner}. You can find me on <a href="{$profile}" rel="author noopener">LinkedIn</a>, or write to <a href="mailto:{$email}">{$email}</a>.</p>
<h2>How we are different</h2>
<p>Most word lists are sorted A to Z, so rare words crowd out the ones you actually need. WordMivo ranks words by how often they appear in real English text, so likely answers come first. Every list also shows Scrabble scores. You can read exactly where our words come from on our <a href="/methodology/">methodology page</a>.</p>
<h2>Free and fast</h2>
<p>WordMivo is free to use and needs no account. Pages are built to load quickly on any phone, and the tools work as you type.</p>
<p>Questions or ideas? <a href="/contact/">Get in touch</a>.</p>
<p><em>Wordle is a trademark of The New York Times Company. Scrabble is a trademark of Hasbro, Inc. in the US and Canada and of Mattel elsewhere. WordMivo is an independent site and is not affiliated with or endorsed by these companies.</em></p>
HTML,
		),
		'methodology'      => array(
			'title'   => 'How Our Word Lists Work',
			'content' => <<<HTML
<p><em>Maintained by <a href="{$profile}" rel="author noopener">{$owner}</a>.</em></p>
<p>This page explains where WordMivo's words come from and how we sort them, so you know what you are looking at.</p>
<h2>Word source</h2>
<p>Our word list is based on the open-source <a href="https://github.com/dwyl/english-words" rel="nofollow">dwyl/english-words</a> list (released under the Unlicense). It contains about 370,000 English words. We add the public-domain <a href="https://github.com/dolph/dictionary" rel="nofollow">ENABLE</a> word list, the dictionary behind many Scrabble-style games, and keep only words made of the letters a to z. Only words found in ENABLE are shown on our lists and in our finders and solvers, so names and made-up strings from the raw list never appear.</p>
<p>ENABLE is broad and includes some rare, old or specialised words. That is useful for word games, but not every word is accepted by every game: Wordle, Scrabble and other games each use their own dictionaries. We also leave out profanity, sexual slang and slurs, and remove them from definitions and synonyms, to keep the site suitable for classrooms and families. We check words one by one, so harmless words that only look similar stay in. If you see something we missed, please <a href="/contact/">tell us</a>.</p>
<h2>How "common words" are chosen</h2>
<p>We rank words using Peter Norvig's word frequency list (<a href="https://github.com/norvig/pytudes" rel="nofollow">count_1w.txt</a>, MIT licence), which counts how often words appear across a very large sample of English web text. A word is marked common if it is among the 20,000 most frequent words; on five-letter lists the common words are our likely Wordle answers (see below). On every list, common words are shown first; the full list follows in A to Z order.</p>
<h2>Likely Wordle answers</h2>
<p>Wordle answers are everyday words, and the game rarely uses plurals or past tenses as answers. So we mark a five-letter word as a likely answer when it is in the ENABLE dictionary, is among the 40,000 most frequent English words, and is not a simple plural (like "cats") or past tense (like "baked"). We also leave out about 120 words that are common mainly as names or nationalities (like "peter" or "welsh") or that a family game is unlikely to pick; they stay in our lists and tools. This gives about 2,000 words. It is our own estimate, not the official Wordle list, so treat it as a strong hint rather than a guarantee.</p>
<h2>Scrabble scores</h2>
<p>The number next to each word is its base Scrabble score using standard English tile values, before any board bonuses. In the Scrabble word finder, blank tiles score zero, as in the game.</p>
<h2>Wordle solver logic</h2>
<p>The Wordle solver checks every five-letter word against each guess and colour you enter, using the same rules as the game, including repeated letters. If you guess a letter twice and only one copy is coloured, the solver knows the answer has that letter exactly once.</p>
<h2>Word meanings</h2>
<p>The meanings in our crossword clue solver and Word of the Day come from <a href="https://wordnet.princeton.edu/" rel="nofollow">WordNet 3.0</a>, a lexical database of English created at Princeton University (WordNet 3.0 Copyright 2006 by Princeton University; used under its licence).</p>
<h2>Puzzle solvers and game analysis</h2>
<p>The Spelling Bee, Letter Boxed, Quordle and Wordle game analysis tools use the same ENABLE dictionary and frequency data. The analyzer rates each guess by how many possible answers it would leave on average compared with the best guess we can find, and rates luck by comparing the colours you got with the other possible answers.</p>
<h2>What we do not use</h2>
<p>We do not copy any game's official word or answer lists, and our tools are independent helpers, not copies of any game. Wordle, Scrabble and other game names are used only to describe what our tools help with.</p>
<h2>Corrections</h2>
<p>If you spot a word that should not be on a list, or one that is missing, please <a href="/contact/">tell us</a>.</p>
<p>Last updated: December 25, 2026.</p>
HTML,
		),
		'contact'          => array(
			'title'   => 'Contact',
			'content' => <<<HTML
<p>We would love to hear from you, whether you found a bug, want a word added or removed, or have an idea for a new tool.</p>
<p>Email: <a href="mailto:{$email}">{$email}</a></p>
<p>We read every message and usually reply within a few days.</p>
HTML,
		),
		'privacy-policy'   => array(
			'title'   => 'Privacy Policy',
			'content' => <<<HTML
<p>This policy explains what information WordMivo ("we") collects when you use wordmivo.com, and how it is used. We keep data collection to a minimum.</p>
<h2>No accounts</h2>
<p>You can use every tool without signing up. We do not ask for your name, email or any other personal details unless you choose to email us.</p>
<h2>What you type into the tools</h2>
<p>The word finders, Wordle solver, Quordle solver and Wordle analyzer do their work in your browser. The anagram solver, word unscrambler, Scrabble word finder, Spelling Bee solver, Letter Boxed solver and crossword solver send the letters or clue you enter to our server, because the word lookup happens there. We do not keep a separate record of these searches, but they pass through the server logs described below.</p>
<p>So that you can share or reload a search, the tools add what you entered to the page address, for example <code>?in=ee</code>. If you open, reload or share such a link, that address is sent to our server like any other page address, and anyone with the link can see what it contains.</p>
<h2>Server logs and abuse protection</h2>
<p>Like most websites, our hosting provider (Hostinger) keeps standard server logs, such as IP address, browser type and the full addresses requested (including tool lookups and shared links), for security and troubleshooting. To protect our tools from abuse, we count requests per visitor for one minute using a one-way hash of the IP address, which is then discarded.</p>
<h2>Browser storage</h2>
<p>We store two small settings in your browser's local storage: your light or dark mode choice (<code>wm_theme</code>) and your answer to our cookie notice (<code>wm_consent</code>). They never leave your device, and you can clear them at any time in your browser settings.</p>
<h2>Analytics cookies</h2>
<p>If we use Google Analytics, it only loads after you click "Accept" on our cookie notice. It helps us understand which pages are useful, using cookies set by Google. We send Google the page address without the part that holds your letters, guesses or clues. If you decline, no analytics cookies are set. You can read <a href="https://policies.google.com/privacy" rel="nofollow">Google's privacy policy</a> for details.</p>
<h2>Advertising</h2>
<p>We may show ads in the future to keep WordMivo free. If we do, we will update this policy before ads appear and ask for consent where the law requires it.</p>
<h2>Children</h2>
<p>WordMivo is suitable for all ages and does not knowingly collect personal information from children.</p>
<h2>Your rights</h2>
<p>Depending on where you live, you may have the right to ask what data we hold about you and to have it deleted. Email us at <a href="mailto:{$email}">{$email}</a>.</p>
<h2>Changes</h2>
<p>We will post any changes to this policy on this page and update the date below.</p>
<p>{$updated}</p>
HTML,
		),
		'terms-of-service' => array(
			'title'   => 'Terms of Service',
			'content' => <<<HTML
<p>By using wordmivo.com you agree to these terms. If you do not agree, please do not use the site.</p>
<h2>Use of the site</h2>
<p>WordMivo is free for personal use. Please do not use automated tools to scrape the site or send large volumes of requests to our tools, and do not try to disrupt or harm the service.</p>
<h2>No guarantee</h2>
<p>We work hard to keep our word lists accurate, but they are provided "as is". A word appearing on WordMivo does not guarantee it will be accepted by any particular game or dictionary, and we are not responsible for game results.</p>
<h2>Fair play</h2>
<p>Our tools are meant to help you learn words and get unstuck. How you use them, and whether that fits the rules of the game or competition you are playing, is up to you.</p>
<h2>Trademarks</h2>
<p>Wordle is a trademark of The New York Times Company. Scrabble is a trademark of Hasbro, Inc. in the US and Canada and of Mattel elsewhere. WordMivo is not affiliated with or endorsed by these companies.</p>
<h2>Links</h2>
<p>We may link to other websites. We are not responsible for their content or practices.</p>
<h2>Liability</h2>
<p>To the extent allowed by law, WordMivo is not liable for any loss or damage arising from your use of the site.</p>
<h2>Changes</h2>
<p>We may update these terms from time to time. The date below shows the latest version.</p>
<p>{$updated}</p>
<p>Contact: <a href="mailto:{$email}">{$email}</a></p>
HTML,
		),
	);
}

const PAGES_VERSION = '9';

/**
 * Create missing pages, and refresh pages we created earlier as long as nobody has
 * edited them since (tracked by a content hash). Published pages edited by a person
 * are never touched. WordPress's own unpublished privacy-policy draft is replaced.
 */
function create_standard_pages(): array {
	$log = array();
	foreach ( standard_pages() as $slug => $page ) {
		$existing = get_page_by_path( $slug, OBJECT, 'page' );
		$data     = array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_name'    => $slug,
			'post_title'   => $page['title'],
			'post_content' => $page['content'],
		);
		if ( $existing ) {
			$ours      = get_post_meta( $existing->ID, '_wordmivo_hash', true );
			// Pages from v0.1.1 have no hash; treat them as ours if never edited since creation.
			$legacy    = ! $ours && 'publish' === $existing->post_status && $existing->post_modified_gmt === $existing->post_date_gmt;
			$unchanged = ( $ours && md5( $existing->post_content ) === $ours ) || $legacy;
			$wp_draft  = 'privacy-policy' === $slug && 'publish' !== $existing->post_status && ! $ours;
			if ( ! $unchanged && ! $wp_draft ) {
				$log[] = "kept {$slug}";
				continue;
			}
			if ( $existing->post_content === $page['content'] ) {
				update_post_meta( $existing->ID, '_wordmivo_hash', md5( $existing->post_content ) );
				$log[] = "up to date {$slug}";
				continue;
			}
			$data['ID'] = $existing->ID;
			$id         = wp_update_post( $data );
			$log[]      = "updated {$slug}";
		} else {
			$id    = wp_insert_post( $data );
			$log[] = "created {$slug}";
		}
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_wordmivo_hash', md5( get_post( $id )->post_content ) );
			if ( 'privacy-policy' === $slug ) {
				update_option( 'wp_page_for_privacy_policy', $id );
			}
		}
	}
	update_option( 'wordmivo_pages_created', PAGES_VERSION, false );
	return $log;
}

/**
 * A privacy policy edited in WP Admin is never replaced by create_standard_pages(). This swaps
 * only the three outdated passages (0.6.9) and keeps every other edit. Runs once.
 */
function privacy_passages( string $html ): string {
	$gap = str_contains( $html, '<!-- wp:paragraph' ) ? "</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>" : "</p>\n<p>";
	return str_replace(
		array(
			'The word finder and Wordle solver run in your browser; the letters you type are not sent to us. The anagram solver, word unscrambler and Scrabble word finder send the letters you enter to our server to look up matching words. We do not store these searches with anything that identifies you.',
			'browser type and the pages requested, for security',
			'using cookies set by Google. If you decline,',
			'Last updated: October 3, 2026.',
		),
		array(
			'The word finders, Wordle solver, Quordle solver and Wordle analyzer do their work in your browser. The anagram solver, word unscrambler, Scrabble word finder, Spelling Bee solver, Letter Boxed solver and crossword solver send the letters or clue you enter to our server, because the word lookup happens there. We do not keep a separate record of these searches, but they pass through the server logs described below.'
				. $gap . 'So that you can share or reload a search, the tools add what you entered to the page address, for example <code>?in=ee</code>. If you open, reload or share such a link, that address is sent to our server like any other page address, and anyone with the link can see what it contains.',
			'browser type and the full addresses requested (including tool lookups and shared links), for security',
			'using cookies set by Google. We send Google the page address without the part that holds your letters, guesses or clues. If you decline,',
			'Last updated: December 25, 2026.',
		),
		$html
	);
}

function update_privacy_passages(): void {
	$page = get_page_by_path( 'privacy-policy', OBJECT, 'page' );
	if ( $page ) {
		$html = privacy_passages( $page->post_content );
		if ( $html !== $page->post_content ) {
			wp_update_post( wp_slash( array( 'ID' => $page->ID, 'post_content' => $html ) ) );
		}
	}
	update_option( 'wordmivo_privacy_passages', 1 );
}

const GUIDES_VERSION = '1';

/**
 * Titles and excerpts to change with the guide text: [ hash of the text it replaces, old title, new title, old excerpt, new excerpt ].
 * Empty strings mean no change. The new text of each guide is data/guides/{slug}.html.
 */
const GUIDES = array(
	'5-letter-words-with-most-vowels'      => array( 'b8dd5b54fd42a2c3cba3397c13e558b4', '', '', '', '' ),
	'most-common-letters-in-5-letter-words' => array( '6bf88f5571be2ec13f7aae72cf84cd2b', '', '', 'from 8,602 words', 'from 8,582 words' ),
	'wordle-double-letters'                => array( '63111f9dfed88ac94599173bf081c75d', '', '', '', '' ),
	'best-second-word-wordle'              => array( '783b85305633875e401d1858fee1cd12', '', '', 'tested on 2,130 answers', 'tested on 2,014 likely answers' ),
	'wordle-strategy'                      => array( '7e9c8467285853b777b6d1a538af83cb', 'Wordle Strategy: How to Win Every Time (Tested on 2,130 Answers)', 'Wordle Strategy: What Works, Tested on 2,014 Likely Answers', 'Our solver won all 2,130 likely Wordle answers in 6 guesses or fewer. Here is the strategy', 'Our solver solved all 2,014 words on our list in 6 guesses or fewer. Here is the strategy' ),
);

/** Text of a guide without tags, spaces and quote styles, so the same words always give the same hash. */
function guide_hash( string $html ): string {
	$text = html_entity_decode( wp_strip_all_tags( $html ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	return md5( preg_replace( '/[\\s\\x{00a0}"\'\x{2018}\x{2019}\x{201c}\x{201d}]+/u', '', $text ) );
}

/**
 * Put recalculated guide texts (data/guides) into the guide posts. A post is changed only while its
 * words are exactly the ones the update was written for; anything edited since is left alone.
 * WordPress keeps the old text as a revision.
 */
function update_guides(): void {
	$log = array();
	foreach ( GUIDES as $slug => $g ) {
		$post = get_page_by_path( $slug, OBJECT, 'post' );
		$file = WORDMIVO_DIR . "data/guides/{$slug}.html";
		if ( ! $post || ! is_readable( $file ) ) {
			$log[ $slug ] = 'missing';
			continue;
		}
		if ( guide_hash( $post->post_content ) !== $g[0] ) {
			$log[ $slug ] = 'kept (edited)';
			continue;
		}
		$data = array(
			'ID'           => $post->ID,
			'post_content' => trim( (string) file_get_contents( $file ) ), // phpcs:ignore WordPress.WP.AlternativeFunctions
			'post_title'   => $g[1] && $g[1] === $post->post_title ? $g[2] : $post->post_title,
			'post_excerpt' => $g[3] ? str_replace( $g[3], $g[4], $post->post_excerpt ) : $post->post_excerpt,
		);
		$done         = wp_update_post( wp_slash( $data ), true );
		$log[ $slug ] = is_wp_error( $done ) ? 'error' : 'updated';
	}
	update_option( 'wordmivo_guides_version', GUIDES_VERSION );
	update_option( 'wordmivo_guides_log', $log, false );
}
