<?php
/**
 * Tool pages: Wordle solver, anagram, unscrambler, Scrabble finder and the puzzle solvers.
 *
 * @package WordMivo
 */

namespace WordMivo;

defined( 'ABSPATH' ) || exit;

$spec = Pages::current();
$tool = $spec['x'];

$content = array(
	'wordle-solver'        => array(
		'tool'  => '[wordmivo_wordle]',
		'intro' => 'Enter each Wordle guess and set the colours you got. The solver lists every word that still fits, with the most common words first, and suggests the guess that rules out the most options.',
		'how'   => array(
			'Type your first guess into the top row.',
			'Tap each tile until it matches the colour Wordle showed: gray, yellow or green.',
			'Press "Show possible answers". Add your next guess and repeat.',
		),
		'more'  => 'Repeated letters are handled the way Wordle does it: if you guess a letter twice and only one is coloured, the word has that letter exactly once.',
	),
	'anagram-solver'       => array(
		'tool'  => '[wordmivo_anagram]',
		'intro' => 'Type a word or a set of letters to find every word that uses exactly the same letters, no more and no less.',
		'how'   => array( 'Type 2 to 15 letters.', 'Press "Find anagrams".', 'Common words are listed first.' ),
		'more'  => 'Need words that use only some of the letters? Use the word unscrambler.',
	),
	'word-unscrambler'     => array(
		'tool'  => '[wordmivo_unscramble]',
		'intro' => 'Unscramble any letters into every word you can make from them, from three letters up, grouped by length.',
		'how'   => array( 'Type up to 15 letters.', 'Press "Unscramble".', 'Longest and highest-scoring words come first.' ),
		'more'  => 'Each letter is used at most as many times as you typed it.',
	),
	'scrabble-word-finder' => array(
		'tool'  => '[wordmivo_scrabble]',
		'intro' => 'Enter your Scrabble rack to see every playable word with its score. Use ? for blank tiles (up to two).',
		'how'   => array( 'Type your tiles, using ? for a blank.', 'Press "Find words".', 'Blank tiles score zero, as in the game.' ),
		'more'  => 'Scores are base tile values, before board bonuses.',
	),
	'wordle-analyzer'      => array(
		'tool'  => '[wordmivo_analyzer]',
		'intro' => 'Find out how well you really played. Enter your Wordle guesses and the answer, and get a skill and luck score for every guess, plus the guess we would have played.',
		'how'   => array(
			'Type your guesses in the order you played them.',
			"Type the day's answer (or leave it empty if your last guess was right).",
			'Press "Analyze my game" to see how many answers each guess ruled out.',
		),
		'more'  => 'Skill is 99 when your guess was as good as the best one we found. Luck is high when the colours you got left fewer answers than most other answers would have. Wordle is a trademark of The New York Times Company; this analyzer is an independent tool.',
	),
	'spelling-bee-solver'  => array(
		'tool'  => '[wordmivo_bee]',
		'intro' => 'Stuck on the Spelling Bee? Enter the centre letter and the six outer letters to see every word, pangrams first, with points.',
		'how'   => array( 'Type the centre (yellow) letter.', 'Type the six outer letters.', 'Press "Find words". Pangrams use all seven letters and score 7 bonus points.' ),
		'more'  => 'Words are at least four letters long and always use the centre letter; letters can repeat. Spelling Bee is a trademark of The New York Times Company; this solver is an independent tool.',
	),
	'letter-boxed-solver'  => array(
		'tool'  => '[wordmivo_boxed]',
		'intro' => 'Enter the three letters on each side of the Letter Boxed square to find every playable word and the solutions that use all 12 letters in the fewest words.',
		'how'   => array( 'Type the three letters on each side.', 'Press "Solve".', 'Solutions chain words: each word starts with the last letter of the one before. We look for one- and two-word solutions first, and for three words only when there are none. We do not search for solutions of four or more words.' ),
		'more'  => 'Consecutive letters in a word never come from the same side. Letter Boxed is a trademark of The New York Times Company; this solver is an independent tool.',
	),
	'quordle-solver'       => array(
		'tool'  => '[wordmivo_multi]',
		'intro' => 'Solve Quordle and Octordle faster: add each guess once, set its colours on every board, and see the possible answers for each board and the best next guess for all of them.',
		'how'   => array( 'Choose Quordle (4 boards) or Octordle (8 boards).', 'Add your guess, then tap tiles on each board to match the colours.', 'Follow "Best next guess" or pick from each board\'s list.' ),
		'more'  => 'When a board has one answer left, we suggest finishing it first. Quordle is owned by Merriam-Webster; this solver is an independent tool.',
	),
	'wordle-word-list-download' => array(
		'tool'  => '[wordmivo_dataset]',
		'intro' => 'Building a Wordle bot, a word game, a class project or a data story? Download our five-letter word data for free: plain CSV and text files that open in Excel, Google Sheets, Python or R.',
		'how'   => array(
			'Click a file to download it.',
			'Open the CSV in a spreadsheet or load it in your code.',
			'Credit WordMivo with a link wherever you use it.',
		),
		'more'  => 'Words come from the public-domain ENABLE list and frequency ranks from Peter Norvig\'s MIT-licensed data. The likely-answers list is our own estimate, not the official Wordle answer list. Wordle is a trademark of The New York Times Company.',
	),
	'word-of-the-day'      => array(
		'tool'  => '[wordmivo_wotd]',
		'intro' => 'A new English word every day, with its meaning, an example sentence and its Scrabble score. Come back tomorrow for the next one.',
		'how'   => array(
			'Read today\'s word and its meaning.',
			'Try to use it once today, in a message or a word game.',
			'See the previous words of the day below.',
		),
		'more'  => 'Words are picked automatically from our dictionary each day and never repeat. Meanings come from WordNet 3.0, Princeton University.',
	),
	'word-finder-widget'   => array(
		'tool'  => '[wordmivo_embed_code]',
		'intro' => 'Run a word game blog, a classroom site or a puzzle page? Add our word finder or Wordle solver to your own site for free. Copy the code, paste it into your page, and your readers can use the tool without leaving your site.',
		'how'   => array(
			'Pick a widget below and copy its code.',
			'In WordPress, add a "Custom HTML" block and paste the code. Other site builders have a similar "embed" or "HTML" option.',
			'Publish. The widget loads only when readers scroll to it, so it will not slow your page down.',
		),
		'more'  => 'The widget is free, has no ads and needs no sign-up. Please keep the small credit link under it. Questions? Write to contact@wordmivo.com.',
	),
	'crossword-solver'     => array(
		'tool'  => '[wordmivo_clue]',
		'intro' => 'Stuck on a crossword clue, or know what a word means but cannot think of it? Type the clue or meaning and the answer length or the letters you have, and we list the words that fit, best match first.',
		'how'   => array(
			'Type the clue or a description, e.g. "large wading bird" or "feeling of great happiness".',
			'Type the answer length (5) or a pattern with ? for missing letters (c???e).',
			'Press "Find answers". Each result shows its meaning so you can check it fits.',
		),
		'more'  => 'Answers come from word meanings and synonyms in WordNet 3.0 (Princeton University) and our ENABLE word list. With no clue, the tool lists up to 100 words that fit the pattern, common words first, which helps when you already have most letters.',
	),
	'best-wordle-starting-words' => array(
		'tool'  => '[wordmivo_openers]',
		'intro' => 'Which word should you start Wordle with? Instead of opinions, we ran the numbers: every five-letter word was tested as a first guess against every likely answer.',
		'how'   => array(
			'"Answers left (avg)" is how many likely answers remain, on average, after the colours you get from that first guess. Lower is better.',
			'"Worst case" is the largest number of answers that could remain.',
			'"Green chance" is how often the word gets at least one green tile.',
		),
		'more'  => 'Results use our own list of likely answers (everyday dictionary words, leaving out simple plurals like BOOKS, simple past tenses like BAKED, and words used mainly as names), not the official answer list, and the same colour rules as the Wordle solver. Vowel-heavy words like ADIEU and AUDIO find vowels but leave far more answers than words with common consonants like R, S, T and L. Wordle is a trademark of The New York Times Company.',
	),
);
$c = $content[ $tool ];

get_header();
?>
<main id="main" class="wm-page">
	<nav class="wm-crumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></nav>
	<h1><?php echo esc_html( Pages::heading( $spec ) ); ?></h1>
	<p class="wm-lead"><?php echo esc_html( $c['intro'] ); ?></p>
	<?php echo do_shortcode( $c['tool'] ); // phpcs:ignore WordPress.Security.EscapeOutput -- shortcode output is escaped. ?>
	<?php echo Ads::slot( 'top' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in Ads::slot(). ?>
	<section class="wm-section wm-prose">
		<h2>How it works</h2>
		<ol>
			<?php foreach ( $c['how'] as $step ) : ?>
				<li><?php echo esc_html( $step ); ?></li>
			<?php endforeach; ?>
		</ol>
		<p><?php echo esc_html( $c['more'] ); ?></p>
		<?php if ( in_array( $tool, array( 'wordle-solver', 'quordle-solver', 'spelling-bee-solver', 'letter-boxed-solver' ), true ) ) : ?>
			<p>This solver uses our own dictionary, the public-domain ENABLE list, not the game's official word list. A few words it shows may be refused by the game, and a few accepted words may be missing. <a href="<?php echo esc_url( home_url( '/methodology/' ) ); ?>">How our word lists work</a></p>
		<?php endif; ?>
	</section>
	<?php
	$guide = __DIR__ . '/tool-' . $tool . '.php'; // Examples and tips, for the tools that have them.
	if ( is_file( $guide ) ) {
		require $guide;
	}
	?>
	<?php require __DIR__ . '/part-next.php'; ?>
	<?php echo Ads::slot( 'bottom' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in Ads::slot(). ?>
	<?php $faq = Pages::faq( $spec ); ?>
	<?php if ( $faq ) : ?>
	<section class="wm-section wm-prose wm-faq" aria-labelledby="wm-faq">
		<h2 id="wm-faq">Frequently asked questions</h2>
		<?php foreach ( $faq as $qa ) : ?>
			<h3><?php echo esc_html( $qa[0] ); ?></h3>
			<p><?php echo esc_html( $qa[1] ); ?></p>
		<?php endforeach; ?>
	</section>
	<?php endif; ?>
	<?php foreach ( Pages::related( $spec ) as $label => $links ) : ?>
	<nav class="wm-section wm-related" aria-label="<?php echo esc_attr( $label ); ?>">
		<h2><?php echo esc_html( $label ); ?></h2>
		<ul>
			<?php foreach ( $links as $text => $url ) : ?>
				<li><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $text ); ?></a></li>
			<?php endforeach; ?>
		</ul>
	</nav>
	<?php endforeach; ?>
</main>
<?php
get_footer();
