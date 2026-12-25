<?php
/**
 * Crossword Clue Solver: worked examples, writing the clue, limits.
 * The results are the tool's real output (checked on 2026-12-25); the word counts are
 * checked by tests/examples.test.js.
 *
 * @package WordMivo
 */

namespace WordMivo;

defined( 'ABSPATH' ) || exit;

$examples = array( // Clue, pattern as typed, pattern for the link, what comes up.
	array( 'large wading bird', '5', '?????', 'CRANE, HERON, STILT and STORK are the first four' ),
	array( 'large wading bird', 'c???e', 'c???e', 'CRANE is the only result' ),
	array( 'fear of heights', '10', '??????????', 'ACROPHOBIA is first' ),
	array( 'makes barrels', '6', '??????', 'COOPER is first' ),
	array( 'greek letter', '5', '?????', 'GAMMA, DELTA, ALPHA, SIGMA, OMEGA, THETA and KAPPA are the first seven' ),
	array( 'frozen dessert', '7', '???????', 'SHERBET is first' ),
);
?>
<section class="wm-section wm-prose wm-example">
	<h2>Real clues, solved</h2>
	<p>These are results from this tool. Select a clue to run it yourself.</p>
	<div class="wm-table-wrap"><table class="wm-facts">
		<thead><tr><th scope="col">Clue</th><th scope="col">Length or pattern</th><th scope="col">What you get</th></tr></thead>
		<tbody>
		<?php foreach ( $examples as $e ) : ?>
			<tr><td><a href="<?php echo esc_url( home_url( '/crossword-solver/?' . http_build_query( array( 'clue' => $e[0], 'pat' => $e[2] ) ) ) ); ?>" rel="nofollow"><?php echo esc_html( $e[0] ); ?></a></td><td><?php echo esc_html( $e[1] ); ?></td><td><?php echo esc_html( $e[3] ); ?></td></tr>
		<?php endforeach; ?>
		</tbody>
	</table></div>
	<p>The first two rows show the usual way to work: the clue alone gives four good birds, and two crossing letters settle it.</p>
</section>
<section class="wm-section wm-prose">
	<h2>Why crossing letters matter so much</h2>
	<p>Our dictionary has 8,582 five-letter words. This is how quickly known letters cut them down, before you even use the clue:</p>
	<div class="wm-table-wrap"><table class="wm-facts">
		<thead><tr><th scope="col">What you know</th><th scope="col">Words that fit</th></tr></thead>
		<tbody>
			<tr><td>????? (length only)</td><td>8,582</td></tr>
			<tr><td>c????</td><td>661</td></tr>
			<tr><td>c???e</td><td>75</td></tr>
			<tr><td>cr??e</td><td>15</td></tr>
		</tbody>
	</table></div>
	<p>So if a clue gives you nothing useful, solve one or two words that cross it and come back with the letters.</p>
</section>
<section class="wm-section wm-prose">
	<h2>How to read the results</h2>
	<ul>
		<li><strong>The order is how well a word's meaning matches your clue.</strong> The top few are the ones to check. Further down, words may share just one word with the clue.</li>
		<li><strong>The text beside each word is its meaning</strong>, so you can see at once why it is listed.</li>
		<li><strong>The best answer is not always first.</strong> For "small stream" with 5 letters, CREEK is second and BROOK is fifth. With the pattern b???k, BROOK is the only result.</li>
	</ul>
</section>
<section class="wm-section wm-prose">
	<h2>How to get better matches</h2>
	<ul>
		<li><strong>Describe the meaning, as a dictionary would.</strong> For LAMB, "young sheep" works better than "baby sheep", because the dictionary says "young sheep".</li>
		<li><strong>Turn a plural clue into a singular one.</strong> For "large wading birds" with 6 letters, search "large wading bird" with 5 letters, then add the S to get CRANES or HERONS.</li>
		<li><strong>Do the same with verbs.</strong> Search the basic form of the verb and add -S, -ED or -ING yourself.</li>
		<li><strong>No match?</strong> Use fewer words, try a synonym, or leave the clue empty and search the pattern alone.</li>
	</ul>
</section>
