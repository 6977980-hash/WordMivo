<?php
/**
 * Word Unscrambler: worked example, reading the results, tips.
 * The numbers are the tool's real output; tests/examples.test.js checks them.
 *
 * @package WordMivo
 */

namespace WordMivo;

defined( 'ABSPATH' ) || exit;

$examples = array( // Letters, words that use all of them, number of words of three or more letters.
	array( 'rtaew', 'WATER, TAWER', 31 ),
	array( 'ynpap', 'NAPPY', 9 ),
	array( 'garden', 'DANGER, GANDER, GARDEN, RANGED', 62 ),
	array( 'listen', 'ELINTS, ENLIST, INLETS, LISTEN, SILENT, TINSEL', 79 ),
	array( 'kitchen', 'KITCHEN, THICKEN', 67 ),
	array( 'eeplntah', 'ELEPHANT', 147 ),
);
?>
<section class="wm-section wm-prose wm-example">
	<h2>A real example: unscramble GARDEN</h2>
	<p>Type the letters of GARDEN and you get <strong>62 words</strong>. This is how they are grouped:</p>
	<ul>
		<li><strong>6 letters (4 words):</strong> DANGER, GANDER, GARDEN and RANGED use every letter.</li>
		<li><strong>5 letters (7 words):</strong> GRADE, GRAND and RAGED score 7 points; ANGER, RANGE, REDAN and REGNA score 6.</li>
		<li><strong>4 letters (26 words):</strong> among them DRAG, GEAR, READ and NEAR.</li>
		<li><strong>3 letters (25 words):</strong> among them AGE, RED, EAR and RAN.</li>
	</ul>
	<p>If your puzzle wants one word from all the letters, as Jumble does, you only need the first group.</p>
	<h3>More scrambled letters, solved</h3>
	<div class="wm-table-wrap"><table class="wm-facts">
		<thead><tr><th scope="col">Letters</th><th scope="col">Words that use them all</th><th scope="col">All words found</th></tr></thead>
		<tbody>
		<?php foreach ( $examples as $e ) : ?>
			<tr><td><a href="<?php echo esc_url( home_url( '/word-unscrambler/?letters=' . $e[0] ) ); ?>" rel="nofollow"><?php echo esc_html( strtoupper( $e[0] ) ); ?></a></td><td><?php echo esc_html( $e[1] ); ?></td><td><?php echo esc_html( $e[2] ); ?></td></tr>
		<?php endforeach; ?>
		</tbody>
	</table></div>
</section>
<section class="wm-section wm-prose">
	<h2>How to read the results</h2>
	<ul>
		<li><strong>The small number</strong> beside each word is its Scrabble score from the letters alone, before any board bonus.</li>
		<li><strong>Longest first</strong> suits puzzles with one full-length answer. Switch "Sort by" to <strong>Highest score</strong> when points matter more than length.</li>
		<li><strong>Rare words are mixed in.</strong> Inside each group the order is points, then A to Z, not how common a word is. TAWER comes before WATER for that reason. To see everyday words first, use the <a href="<?php echo esc_url( home_url( '/anagram-solver/' ) ); ?>">anagram solver</a>, which lists only the words that use all your letters.</li>
	</ul>
</section>
<section class="wm-section wm-prose">
	<h2>How to unscramble letters by hand</h2>
	<p>Want to try before you look? Set aside a common ending or beginning and rearrange what is left. We counted the 66,596 words of six to eight letters in our dictionary to see which ones are worth trying first:</p>
	<div class="wm-table-wrap"><table class="wm-facts">
		<thead><tr><th scope="col">Look for</th><th scope="col">Share of words</th></tr></thead>
		<tbody>
			<tr><td>ends in -S</td><td>32.1%</td></tr>
			<tr><td>ends in -ED</td><td>9.2%</td></tr>
			<tr><td>ends in -ER</td><td>7.0%</td></tr>
			<tr><td>ends in -ING</td><td>5.9%</td></tr>
			<tr><td>starts with RE-</td><td>3.4%</td></tr>
			<tr><td>ends in -LY</td><td>2.4%</td></tr>
		</tbody>
	</table></div>
	<p>With GARDEN, setting ER aside leaves G, A, D and N, and DANG + ER gives DANGER. Setting ED aside leaves G, A, R and N, and RANG + ED gives RANGED.</p>
</section>
<section class="wm-section wm-prose">
	<h2>Why a word may be missing</h2>
	<ul>
		<li><strong>It has two letters.</strong> This tool starts at three. The <a href="<?php echo esc_url( home_url( '/scrabble-word-finder/' ) ); ?>">Scrabble word finder</a> includes two-letter words.</li>
		<li><strong>It needs a letter twice.</strong> Type a letter as many times as you have it: one E can never make AGREE.</li>
		<li><strong>It is a name, an abbreviation or a phrase.</strong> The dictionary holds single, ordinary words only.</li>
		<li><strong>Your game uses another dictionary.</strong> Each game has its own list, so it may refuse a rare word shown here or accept one we do not have.</li>
	</ul>
</section>
