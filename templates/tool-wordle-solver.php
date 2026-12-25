<?php
/**
 * Wordle Solver: worked example, reading the results, common mistakes.
 * The numbers are the solver's real output; tests/examples.test.js checks them.
 *
 * @package WordMivo
 */

namespace WordMivo;

defined( 'ABSPATH' ) || exit;
?>
<section class="wm-section wm-prose wm-example">
	<h2>A real example: from 562 words to one</h2>
	<p>Say the answer is POUND and you open with SLATE. These are the three guesses the solver leads you through.</p>
	<?php echo tile_row( 'slate', '00000' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in tile_row(). ?>
	<p><strong>Guess 1, SLATE: all gray.</strong> It looks like a bad start, but it rules out S, L, A, T and E at once. The solver shows <strong>562 possible words, 181 likely answers</strong>, and MOURN is its top suggestion.</p>
	<?php echo tile_row( 'mourn', '02201' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in tile_row(). ?>
	<p><strong>Guess 2, MOURN: two greens and a yellow.</strong> Six words are left: FOUND, YOUNG, BOUND, POUND, WOUND and HOUND. Trying them one by one could use up all four guesses you have left and still miss.</p>
	<?php echo tile_row( 'phony', '20120' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in tile_row(). ?>
	<p><strong>Guess 3, PHONY: a word that cannot be the answer.</strong> The solver suggests it because it tests P, H and Y together. The green P leaves only <strong>POUND</strong>, solved on guess 4. Had P stayed gray, at most three words would have been left, with three guesses to try them.</p>
	<p><a href="<?php echo esc_url( home_url( '/wordle-solver/?g=slate00000.mourn02201' ) ); ?>" rel="nofollow">Open this game in the solver</a> after the second guess.</p>
</section>
<section class="wm-section wm-prose">
	<h2>How to read the results</h2>
	<ul>
		<li><strong>Possible words</strong> is every word in our dictionary that fits your colours. <strong>Likely answers</strong> counts the everyday words among them. Wordle answers are nearly always everyday words, so watch the second number.</li>
		<li><strong>Best next guesses</strong> are the words that leave the fewest likely answers on average. Some of them cannot be the answer themselves, like PHONY above. They are there to give you information.</li>
		<li><strong>The word list</strong> puts likely answers first and marks them with a green edge. The small number beside each word is its Scrabble score and plays no part in Wordle.</li>
		<li><strong>One or two likely answers left?</strong> Stop testing letters and play one of them.</li>
	</ul>
</section>
<section class="wm-section wm-prose">
	<h2>Common mistakes</h2>
	<ul>
		<li><strong>Leaving a tile gray by accident.</strong> Every letter you type starts gray. In the example, forgetting to turn the N in MOURN yellow gives you COUCH, POUCH, COUGH, DOUGH and BOUGH, and POUND is gone from the list.</li>
		<li><strong>Marking both copies of a letter the same.</strong> When you guess a word with a double letter, one copy can be coloured and the other gray. Copy each tile exactly as Wordle shows it. Our <a href="<?php echo esc_url( home_url( '/wordle-double-letters/' ) ); ?>">double letters guide</a> explains why.</li>
		<li><strong>Always playing a word that could be the answer.</strong> It feels natural, but it is how streaks end on groups like FOUND, BOUND, POUND and WOUND. In hard mode you have no choice, so try to avoid those groups early. The <a href="<?php echo esc_url( home_url( '/wordle-strategy/' ) ); ?>">strategy guide</a> lists the biggest ones.</li>
		<li><strong>"No word in our list fits these colours".</strong> Usually one tile has the wrong colour, so check them row by row. If they are all right, the answer may be a word that our dictionary does not have.</li>
	</ul>
</section>
