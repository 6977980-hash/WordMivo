<?php
/**
 * Virtual, server-rendered word-list and tool pages.
 *
 * A page is described by a "spec": type + length + letter(s). Specs map to
 * URLs, SQL filters, titles and counts. No WordPress posts are created.
 *
 * @package WordMivo
 */

namespace WordMivo;

defined( 'ABSPATH' ) || exit;

class Pages {

	const MIN_INDEXABLE = 5;
	const LIST_CAP      = 3000;
	const COMMON_RANK   = 20000;

	const SETS = array(
		'hubs'     => 'Finder hubs (3-8 letters)',
		'starts'   => 'Starting with A-Z (3-7 letters)',
		'ends'     => 'Ending in A-Z (3-7 letters)',
		'tools'    => 'Tool pages (Wordle solver, anagram, unscrambler, Scrabble, daily hints)',
		'contains' => 'Containing a letter (4-6 letters)',
		'position' => 'Letter in 2nd/3rd/4th position (5 letters)',
		'special'  => 'No vowels / double letters / three vowels (4-6 letters)',
		'bigram'   => 'Starting/ending with letter pairs (5 letters)',
		'words'    => 'Word pages (/word/crane/: meaning, Scrabble score, anagrams)',
	);

	const DEFAULT_SETS = array( 'hubs', 'starts', 'ends', 'tools', 'words' );

	const SPECIALS = array(
		'with-no-vowels'      => 'with No Vowels',
		'with-double-letters' => 'with Double Letters',
		'with-three-vowels'   => 'with Three Vowels',
	);

	const START_BIGRAMS = array( 'st', 'ch', 'sh', 'tr', 'br', 'cr', 'gr', 'pl', 'sl', 'sp' );
	const END_BIGRAMS   = array( 'er', 'ly', 'ch', 'sh', 'ed' );

	const TOOLS = array(
		'wordle-solver'        => 'Wordle Solver',
		'anagram-solver'       => 'Anagram Solver',
		'word-unscrambler'     => 'Word Unscrambler',
		'scrabble-word-finder' => 'Scrabble Word Finder',
		'wordle-analyzer'      => 'Wordle Game Analyzer',
		'spelling-bee-solver'  => 'Spelling Bee Solver',
		'letter-boxed-solver'  => 'Letter Boxed Solver',
		'quordle-solver'       => 'Quordle & Octordle Solver',
		'best-wordle-starting-words' => 'Best Wordle Starting Words',
		'crossword-solver'     => 'Crossword Clue Solver',
		'word-finder-widget'   => 'Free Word Finder Widget',
		'word-of-the-day'      => 'Word of the Day',
		'wordle-word-list-download' => 'Wordle Word List Download',
	);

	/** Questions people search for on each tool page: visible FAQ + FAQPage schema. */
	const TOOL_FAQ = array(
		'wordle-solver'        => array(
			array( 'How does the Wordle solver work?', 'Type each guess and tap its tiles to match the colours Wordle showed you: green, yellow or gray. The solver keeps only the words that would give exactly those colours and ranks the best next guess by how many answers it rules out.' ),
			array( 'How does it handle repeated letters?', 'The same way Wordle does. If you guess a word with two Es and only one turns yellow or green, the answer has exactly one E. Many simple word filters get this wrong.' ),
			array( 'Does the solver know today\'s answer?', 'No. It only uses the colours you enter, so it works for any day, past games and practice games, and it never spoils the answer.' ),
			array( 'What does the "Hard mode" box do?', 'Wordle\'s hard mode makes every guess use the green and yellow letters you have found. Tick "Hard mode" and the solver only suggests words that could still be the answer, so every suggestion is a legal hard-mode guess.' ),
		),
		'anagram-solver'       => array(
			array( 'What is an anagram?', 'An anagram is a word made by rearranging all the letters of another word, using each letter once. LISTEN and SILENT are anagrams, and so are EARTH and HEART.' ),
			array( 'What is the difference between the anagram solver and the word unscrambler?', 'The anagram solver only shows words that use every letter you type. The word unscrambler also shows shorter words that use some of the letters.' ),
			array( 'Which dictionary does the anagram solver use?', 'It uses the ENABLE word list, a public-domain list of about 173,000 words that many word games are based on, and shows common words first.' ),
		),
		'word-unscrambler'     => array(
			array( 'How do I unscramble letters?', 'Type your letters in any order and press the button. You get every dictionary word of three or more letters that can be made from them, grouped by length and sorted by score. Very long sets of letters can make thousands of words; then the first 1,000 are shown with the full number.' ),
			array( 'Can I use each letter more than once?', 'No. Each letter you type can be used once, the same as tiles in Scrabble. Type a letter twice if you have it twice.' ),
			array( 'Can I unscramble letters with a blank tile?', 'Yes. Use the Scrabble word finder and type ? for each blank tile, up to two.' ),
		),
		'crossword-solver'     => array(
			array( 'How do I solve a crossword clue with missing letters?', 'Type the clue, then type the answer as a pattern with ? for every letter you do not know, such as c???e. Only words that fit the pattern are shown. If you have no idea about the clue, leave it empty: the tool then lists up to 100 words that fit the pattern, common words first.' ),
			array( 'Can it solve cryptic crossword clues?', 'Not directly. The tool matches the meaning of a clue, and cryptic clues hide the meaning behind wordplay. The definition is usually at the start or the end of a cryptic clue, so try searching only that part, with the letters you have.' ),
			array( 'Why is the answer to my clue not listed?', 'The tool knows single dictionary words and their meanings. It does not cover names of people and places, film titles, abbreviations or answers of more than one word, and it has no archive of past puzzles. A plural or a past tense often has no meaning of its own either, so search the basic form of the word.' ),
			array( 'What is a reverse dictionary?', 'A normal dictionary goes from a word to its meaning; a reverse dictionary goes from a meaning to the word. Describe what you mean, give the number of letters, and pick from the words whose meanings match.' ),
		),
		'scrabble-word-finder' => array(
			array( 'How do I find the best Scrabble word from my rack?', 'Type your seven tiles, using ? for a blank. The finder checks every word you can make and puts the highest Scrabble scores at the top. If there are more than 1,000 words, it shows the first 1,000 and tells you the full number.' ),
			array( 'Are the points the same as in the game?', 'Each word shows its base tile value. Premium squares on the board, such as double or triple word, are not included, and blank tiles score zero.' ),
			array( 'Which dictionary is used?', 'The ENABLE word list. It is very close to the word lists used in Scrabble and Words With Friends, but tournament dictionaries add or drop a few words, so check a rare word if a game is close.' ),
		),
	);

	/** Old addresses and where they now live (301). */
	const RETIRED = array(
		'todays-wordle-hints' => 'wordle-solver', // Needed a daily manual answer; removed in 0.6.0.
	);

	/** @var array|null Spec for the current request. */
	private static $current = null;

	public static function init(): void {
		add_action( 'init', array( __CLASS__, 'add_rewrite_rules' ) );
		add_filter( 'query_vars', array( __CLASS__, 'query_vars' ) );
		add_action( 'template_redirect', array( __CLASS__, 'legacy_params' ), 0 );
		add_action( 'template_redirect', array( __CLASS__, 'template_redirect' ), 1 );
		add_action( 'template_redirect', array( __CLASS__, 'redirects' ), 2 );
		add_filter( 'template_include', array( __CLASS__, 'template_include' ), 99 );
	}

	public static function enabled_sets(): array {
		$sets = get_option( 'wordmivo_page_sets', self::DEFAULT_SETS );
		return is_array( $sets ) ? $sets : self::DEFAULT_SETS;
	}

	public static function add_rewrite_rules(): void {
		$n   = '([3-8])';
		$top = 'top';
		add_rewrite_rule( "^{$n}-letter-words/?$", 'index.php?wm_type=hub&wm_len=$matches[1]', $top );
		add_rewrite_rule( "^{$n}-letter-words-starting-with-([a-z]{1,2})/?$", 'index.php?wm_type=starts&wm_len=$matches[1]&wm_x=$matches[2]', $top );
		add_rewrite_rule( "^{$n}-letter-words-ending-in-([a-z]{1,2})/?$", 'index.php?wm_type=ends&wm_len=$matches[1]&wm_x=$matches[2]', $top );
		add_rewrite_rule( "^{$n}-letter-words-with-([a-z])-as-(second|third|fourth)-letter/?$", 'index.php?wm_type=position&wm_len=$matches[1]&wm_x=$matches[2]&wm_pos=$matches[3]', $top );
		add_rewrite_rule( "^{$n}-letter-words-(with-no-vowels|with-double-letters|with-three-vowels)/?$", 'index.php?wm_type=special&wm_len=$matches[1]&wm_x=$matches[2]', $top );
		add_rewrite_rule( "^{$n}-letter-words-with-([a-z])/?$", 'index.php?wm_type=contains&wm_len=$matches[1]&wm_x=$matches[2]', $top );
		add_rewrite_rule( '^(' . implode( '|', array_keys( self::TOOLS ) ) . ')/?$', 'index.php?wm_type=tool&wm_x=$matches[1]', $top );
	}

	public static function query_vars( array $vars ): array {
		return array_merge( $vars, array( 'wm_type', 'wm_len', 'wm_x', 'wm_pos' ) );
	}

	/**
	 * Every page the site can serve, regardless of enabled sets.
	 */
	public static function all_specs(): array {
		$specs   = array();
		$letters = range( 'a', 'z' );
		for ( $len = MIN_LEN; $len <= MAX_LEN; $len++ ) {
			$specs[] = array( 'type' => 'hub', 'len' => $len );
		}
		for ( $len = 3; $len <= 7; $len++ ) {
			foreach ( $letters as $x ) {
				$specs[] = array( 'type' => 'starts', 'len' => $len, 'x' => $x );
				$specs[] = array( 'type' => 'ends', 'len' => $len, 'x' => $x );
			}
		}
		for ( $len = 4; $len <= 6; $len++ ) {
			foreach ( $letters as $x ) {
				$specs[] = array( 'type' => 'contains', 'len' => $len, 'x' => $x );
			}
			foreach ( array_keys( self::SPECIALS ) as $x ) {
				$specs[] = array( 'type' => 'special', 'len' => $len, 'x' => $x );
			}
		}
		foreach ( $letters as $x ) {
			foreach ( array( 'second', 'third', 'fourth' ) as $pos ) {
				$specs[] = array( 'type' => 'position', 'len' => 5, 'x' => $x, 'pos' => $pos );
			}
		}
		foreach ( self::START_BIGRAMS as $x ) {
			$specs[] = array( 'type' => 'starts', 'len' => 5, 'x' => $x );
		}
		foreach ( self::END_BIGRAMS as $x ) {
			$specs[] = array( 'type' => 'ends', 'len' => 5, 'x' => $x );
		}
		foreach ( array_keys( self::TOOLS ) as $x ) {
			$specs[] = array( 'type' => 'tool', 'x' => $x );
		}
		return array_map( array( __CLASS__, 'normalize' ), $specs );
	}

	public static function normalize( array $spec ): array {
		return wp_parse_args(
			$spec,
			array(
				'type' => '',
				'len'  => 0,
				'x'    => '',
				'pos'  => '',
			)
		);
	}

	public static function key( array $spec ): string {
		return implode( ':', array( $spec['type'], $spec['len'], $spec['x'], $spec['pos'] ) );
	}

	/** Which admin page set a spec belongs to. */
	public static function set_of( array $spec ): string {
		switch ( $spec['type'] ) {
			case 'hub':
				return 'hubs';
			case 'word':
				return 'words';
			case 'tool':
				return 'tools';
			case 'starts':
			case 'ends':
				return strlen( $spec['x'] ) === 2 ? 'bigram' : $spec['type'];
			default:
				return $spec['type'];
		}
	}

	/** Known spec (part of all_specs) in an enabled set? */
	public static function is_served( array $spec ): bool {
		static $known = null;
		if ( 'word' === $spec['type'] ) {
			return in_array( 'words', self::enabled_sets(), true ) && Words::get( $spec['x'] );
		}
		if ( null === $known ) {
			$known = array_flip( array_map( array( __CLASS__, 'key' ), self::all_specs() ) );
		}
		return isset( $known[ self::key( $spec ) ] ) && in_array( self::set_of( $spec ), self::enabled_sets(), true );
	}

	public static function current(): ?array {
		return self::$current;
	}

	/**
	 * Permanent redirects for pages that should not exist on their own: retired tools,
	 * author archives (one-author site, thin) and upper-case word URLs.
	 */
	/**
	 * New query string for share links made before 0.6.8, or null. They used "s" and "p", which
	 * WordPress reads as "search" and "post ID", so they opened the wrong page.
	 */
	public static function legacy_query( string $path, array $q ): ?array {
		$q = array_filter( $q, 'is_string' );
		if ( isset( $q['s'] ) ) {
			$s = strtolower( $q['s'] );
			if ( in_array( $s, array( 'az', 'score' ), true ) && array_intersect_key( $q, array_flip( array( 'k', 'y', 'in', 'ex', 'l' ) ) ) ) {
				unset( $q['s'] );
				return $q + array( 'sort' => $s );
			}
			if ( 'wordle-analyzer' === trim( $path, '/' ) && preg_match( '/^[a-z]{5}(\.[a-z]{5}){0,5}-[a-z]{5}$/', $s ) ) {
				unset( $q['s'] );
				return $q + array( 'game' => $s );
			}
		}
		if ( isset( $q['p'] ) && 'crossword-solver' === trim( $path, '/' ) ) {
			$p = $q['p'];
			unset( $q['p'] );
			return $q + array( 'pat' => $p );
		}
		return null;
	}

	public static function legacy_params(): void {
		if ( ! isset( $_GET['s'] ) && ! isset( $_GET['p'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			return;
		}
		$path  = (string) wp_parse_url( (string) ( $_SERVER['REQUEST_URI'] ?? '' ), PHP_URL_PATH ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		$query = self::legacy_query( $path, wp_unslash( $_GET ) ); // phpcs:ignore WordPress.Security.NonceVerification,WordPress.Security.ValidatedSanitizedInput
		if ( null !== $query ) {
			wp_safe_redirect( home_url( '/' . ltrim( $path, '/' ) ) . '?' . http_build_query( $query, '', '&', PHP_QUERY_RFC3986 ), 301 );
			exit;
		}
	}

	public static function redirects(): void {
		if ( is_author() ) {
			wp_safe_redirect( home_url( '/about/' ), 301 );
			exit;
		}
		if ( ! is_404() ) {
			return;
		}
		$path = trim( (string) wp_parse_url( (string) ( $_SERVER['REQUEST_URI'] ?? '' ), PHP_URL_PATH ), '/' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		if ( isset( self::RETIRED[ $path ] ) ) {
			wp_safe_redirect( home_url( '/' . self::RETIRED[ $path ] . '/' ), 301 );
			exit;
		}
		if ( Words::GONE && preg_match( '#^word(/|$)#', $path ) ) {
			self::gone();
		}
		if ( preg_match( '#^word/([A-Za-z]{2,15})$#', $path, $m ) && strtolower( $m[1] ) !== $m[1] ) {
			wp_safe_redirect( Words::url( strtolower( $m[1] ) ), 301 );
			exit;
		}
	}

	/** 410 Gone for retired word pages: a tiny noindex page that points people to the tools. */
	public static function gone(): void {
		status_header( 410 );
		nocache_headers();
		header( 'X-Robots-Tag: noindex, follow' );
		header( 'Content-Type: text/html; charset=utf-8' );
		$links = array(
			home_url( '/' )                  => '5 Letter Word Finder',
			home_url( '/wordle-solver/' )    => 'Wordle Solver',
			home_url( '/anagram-solver/' )   => 'Anagram Solver',
			home_url( '/word-unscrambler/' ) => 'Word Unscrambler',
		);
		echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex, follow"><title>Page removed | WordMivo</title></head>'
			. '<body style="font-family:system-ui,sans-serif;max-width:40rem;margin:3rem auto;padding:0 1rem;line-height:1.6"><h1>This word page has been removed</h1><p>Look the word up with one of our tools instead:</p><ul>';
		foreach ( $links as $url => $label ) {
			echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
		}
		echo '</ul></body></html>';
		exit;
	}

	public static function template_redirect(): void {
		$type = get_query_var( 'wm_type' );

		if ( ! $type && is_front_page() && get_option( 'wordmivo_home_finder', 1 ) && ! is_paged() ) {
			self::$current = self::normalize( array( 'type' => 'hub', 'len' => 5, 'home' => true ) );
			self::$current['home'] = true;
			return;
		}
		if ( ! $type ) {
			return;
		}
		$spec = self::normalize(
			array(
				'type' => sanitize_key( $type ),
				'len'  => (int) get_query_var( 'wm_len' ),
				'x'    => sanitize_key( get_query_var( 'wm_x' ) ),
				'pos'  => sanitize_key( get_query_var( 'wm_pos' ) ),
			)
		);

		// The 5-letter hub is the home page.
		if ( 'hub' === $spec['type'] && 5 === $spec['len'] && get_option( 'wordmivo_home_finder', 1 ) ) {
			wp_safe_redirect( home_url( '/' ), 301 );
			exit;
		}
		if ( 'word' === $spec['type'] && Words::GONE ) {
			self::gone();
		}
		if ( ! self::is_served( $spec ) || ( ! in_array( $spec['type'], array( 'tool', 'hub', 'word' ), true ) && 0 === self::count( $spec ) ) ) {
			global $wp_query;
			$wp_query->set_404();
			status_header( 404 );
			return;
		}
		self::$current = $spec;
		if ( 'tool' === $spec['type'] && 'word-of-the-day' === $spec['x'] ) {
			// Changes at local midnight.
			do_action( 'litespeed_control_set_ttl', max( 300, strtotime( 'tomorrow', current_time( 'timestamp' ) ) - current_time( 'timestamp' ) ) );
		}
		global $wp_query;
		$wp_query->is_404  = false;
		$wp_query->is_home = false;
		status_header( 200 );
	}

	public static function template_include( string $template ): string {
		if ( ! self::$current ) {
			return $template;
		}
		$templates = array(
			'tool' => 'page-tool.php',
			'word' => 'page-word.php',
		);
		return WORDMIVO_DIR . 'templates/' . ( $templates[ self::$current['type'] ] ?? 'page-list.php' );
	}

	public static function url( array $spec ): string {
		$spec = self::normalize( $spec );
		if ( 'word' === $spec['type'] ) {
			return Words::url( $spec['x'] );
		}
		$n    = $spec['len'];
		switch ( $spec['type'] ) {
			case 'hub':
				$path = 5 === $n && get_option( 'wordmivo_home_finder', 1 ) ? '' : "{$n}-letter-words/";
				break;
			case 'starts':
				$path = "{$n}-letter-words-starting-with-{$spec['x']}/";
				break;
			case 'ends':
				$path = "{$n}-letter-words-ending-in-{$spec['x']}/";
				break;
			case 'contains':
				$path = "{$n}-letter-words-with-{$spec['x']}/";
				break;
			case 'position':
				$path = "{$n}-letter-words-with-{$spec['x']}-as-{$spec['pos']}-letter/";
				break;
			case 'special':
				$path = "{$n}-letter-words-{$spec['x']}/";
				break;
			case 'tool':
				$path = "{$spec['x']}/";
				break;
			default:
				$path = '';
		}
		return home_url( '/' . $path );
	}

	/**
	 * SQL WHERE clause (already prepared) for a list spec.
	 */
	public static function where( array $spec ): string {
		global $wpdb;
		$len   = (int) $spec['len'];
		$x     = $spec['x'];
		$where = $wpdb->prepare( 'len = %d', $len ) . ( self::has_dictionary() ? ' AND is_valid = 1' : '' );
		switch ( $spec['type'] ) {
			case 'starts':
				$where .= strlen( $x ) === 1
					? $wpdb->prepare( ' AND first_letter = %s', $x )
					: $wpdb->prepare( ' AND word LIKE %s', $wpdb->esc_like( $x ) . '%' );
				break;
			case 'ends':
				$where .= strlen( $x ) === 1
					? $wpdb->prepare( ' AND last_letter = %s', $x )
					: $wpdb->prepare( ' AND word LIKE %s', '%' . $wpdb->esc_like( $x ) );
				break;
			case 'contains':
				$where .= $wpdb->prepare( ' AND (letter_mask & %d) <> 0', letter_bit( $x ) );
				break;
			case 'position':
				$where .= $wpdb->prepare( ' AND SUBSTRING(word, %d, 1) = %s', ordinal_positions()[ $spec['pos'] ] ?? 1, $x );
				break;
			case 'special':
				if ( 'with-no-vowels' === $x ) {
					$where .= $wpdb->prepare( ' AND (letter_mask & %d) = 0', vowel_mask() );
				} elseif ( 'with-double-letters' === $x ) {
					$where .= ' AND has_double = 1';
				} elseif ( 'with-three-vowels' === $x ) {
					$where .= ' AND vowels = 3';
				}
				break;
		}
		return $where;
	}

	public static function count( array $spec ): int {
		$counts = get_option( 'wordmivo_page_counts', array() );
		$key    = self::key( $spec );
		if ( isset( $counts[ $key ] ) ) {
			return (int) $counts[ $key ];
		}
		return self::count_live( $spec );
	}

	private static function count_live( array $spec ): int {
		global $wpdb;
		if ( 'tool' === $spec['type'] ) {
			return 0;
		}
		$table = words_table();
		return (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table} WHERE " . self::where( $spec ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	}

	public static function rebuild_counts(): array {
		$counts = array();
		foreach ( self::all_specs() as $spec ) {
			if ( 'tool' !== $spec['type'] ) {
				$counts[ self::key( $spec ) ] = self::count_live( $spec );
			}
		}
		update_option( 'wordmivo_page_counts', $counts, false );
		return $counts;
	}

	/**
	 * Starts/ends lists for 3, 4, 6 and 7 letters that stay indexable (the ones Google showed
	 * in 21-31 Oct 2026). Other lengths' starts/ends lists are noindex and out of the sitemap,
	 * so the index holds fewer, stronger pages. 5-letter lists are always indexable.
	 */
	const INDEX_OTHER_LENGTHS = array(
		'ends:3:a', 'ends:3:g', 'ends:3:l', 'ends:3:r', 'ends:3:t', 'ends:3:v',
		'ends:3:w', 'starts:3:s', 'starts:3:w', 'ends:4:a', 'ends:4:c', 'ends:4:g',
		'ends:4:n', 'ends:4:r', 'ends:4:t', 'starts:4:a', 'starts:4:f', 'starts:4:k',
		'starts:4:l', 'starts:4:m', 'starts:4:p', 'starts:4:w', 'ends:6:b', 'ends:6:d',
		'ends:6:l', 'ends:6:s', 'ends:6:t', 'starts:6:a', 'starts:6:f', 'starts:6:h',
		'starts:6:i', 'starts:6:k', 'starts:6:l', 'starts:6:o', 'ends:7:a', 'ends:7:e',
		'ends:7:m', 'ends:7:t', 'starts:7:b', 'starts:7:c', 'starts:7:s',
	);

	public static function is_indexable( array $spec ): bool {
		if ( 'word' === $spec['type'] ) {
			$w = Words::get( $spec['x'] );
			return $w && Words::is_indexable( $w );
		}
		if ( 'tool' === $spec['type'] || 'hub' === $spec['type'] ) {
			return true;
		}
		if ( in_array( $spec['type'], array( 'starts', 'ends' ), true ) && 1 === strlen( $spec['x'] ) && 5 !== (int) $spec['len']
			&& ! in_array( $spec['type'] . ':' . (int) $spec['len'] . ':' . $spec['x'], self::INDEX_OTHER_LENGTHS, true ) ) {
			return false;
		}
		return self::count( $spec ) >= self::MIN_INDEXABLE;
	}

	/**
	 * Words for a spec: [ 'common' => rows by rank, 'all' => rows A-Z (capped) ].
	 */
	public static function words( array $spec ): array {
		global $wpdb;
		$table   = words_table();
		$where   = self::where( $spec );
		$common  = self::common_sql( $spec );
		$top     = $wpdb->get_results( "SELECT word, scrabble_score AS score, is_likely FROM {$table} WHERE {$where} AND {$common} ORDER BY freq_rank LIMIT 60" ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$all     = 'hub' === $spec['type'] ? array() : $wpdb->get_results( $wpdb->prepare( "SELECT word, scrabble_score AS score, is_likely FROM {$table} WHERE {$where} ORDER BY word LIMIT %d", self::LIST_CAP ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$total   = 'hub' === $spec['type'] ? self::count_live( $spec ) : self::count( $spec );
		$ncommon = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table} WHERE {$where} AND {$common}" ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		return array(
			'common'   => $top,
			'all'      => $all,
			'total'    => $total,
			'n_common' => $ncommon,
			'likely'   => 5 === (int) $spec['len'],
		);
	}

	/**
	 * Whether the ENABLE dictionary flags are imported. Lists, counts and the finders then
	 * use dictionary words only, so names and junk from the raw word list never show.
	 */
	public static function has_dictionary(): bool {
		global $wpdb;
		static $has = null;
		if ( null === $has ) {
			$has = (bool) $wpdb->get_var( 'SELECT 1 FROM ' . words_table() . ' WHERE is_valid = 1 LIMIT 1' ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
		}
		return $has;
	}

	/**
	 * "Common" means likely Wordle answers for 5 letters, otherwise frequent dictionary words.
	 * Falls back to frequency alone when the dictionary has not been imported.
	 */
	private static function common_sql( array $spec ): string {
		global $wpdb;
		if ( ! self::has_dictionary() ) {
			return $wpdb->prepare( 'freq_rank <= %d', self::COMMON_RANK );
		}
		return 5 === (int) $spec['len'] ? 'is_likely = 1' : $wpdb->prepare( 'is_valid = 1 AND freq_rank <= %d', self::COMMON_RANK );
	}

	/** Most frequent letter at a 1-based position among the spec's words. */
	public static function top_letter_at( array $spec, int $pos ): string {
		global $wpdb;
		$table = words_table();
		return (string) $wpdb->get_var( $wpdb->prepare( "SELECT SUBSTRING(word, %d, 1) l FROM {$table} WHERE " . self::where( $spec ) . ' GROUP BY l ORDER BY COUNT(*) DESC LIMIT 1', $pos ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	}

	public static function number_word( int $n ): string {
		$words = array( 3 => 'three', 4 => 'four', 5 => 'five', 6 => 'six', 7 => 'seven', 8 => 'eight' );
		return $words[ $n ] ?? (string) $n;
	}

	/** Short, human title used for the H1. */
	public static function heading( array $spec ): string {
		$n = $spec['len'];
		$x = strtoupper( $spec['x'] );
		switch ( $spec['type'] ) {
			case 'hub':
				return "{$n} Letter Word Finder";
			case 'starts':
				return "{$n} Letter Words Starting with {$x}";
			case 'ends':
				return "{$n} Letter Words Ending in {$x}";
			case 'contains':
				return "{$n} Letter Words with {$x}";
			case 'position':
				return "{$n} Letter Words with {$x} as the " . ucfirst( $spec['pos'] ) . ' Letter';
			case 'special':
				return "{$n} Letter Words " . self::SPECIALS[ $spec['x'] ];
			case 'tool':
				return self::TOOLS[ $spec['x'] ];
			case 'word':
				return ucfirst( $spec['x'] );
		}
		return '';
	}

	/** Heading as a lowercase phrase, keeping the letters uppercase: "5 letter words starting with A". */
	public static function phrase( array $spec ): string {
		$text = strtolower( self::heading( $spec ) );
		if ( $spec['x'] && 'special' !== $spec['type'] && 'tool' !== $spec['type'] ) {
			$text = preg_replace( '/\b' . preg_quote( $spec['x'], '/' ) . '\b/', strtoupper( $spec['x'] ), $text, 1 );
		}
		return $text;
	}

	public static function title( array $spec ): string {
		if ( 'word' === $spec['type'] ) {
			return Words::title( Words::get( $spec['x'] ) );
		}
		if ( 'tool' === $spec['type'] ) {
			$titles = array(
				'wordle-solver'        => 'Wordle Solver: Possible Answers & Best Next Guess',
				'anagram-solver'       => 'Anagram Solver: Find Words from Letters',
				'word-unscrambler'     => 'Word Unscrambler: Unscramble Letters into Words',
				'scrabble-word-finder' => 'Scrabble Word Finder with Blank Tiles & Scores',
				'wordle-analyzer'      => 'Wordle Analyzer: Skill & Luck Score for Your Game',
				'spelling-bee-solver'  => 'Spelling Bee Solver: All Words & Pangrams',
				'letter-boxed-solver'  => 'Letter Boxed Solver: Words & Two-Word Solutions',
				'quordle-solver'       => 'Quordle & Octordle Solver: Best Next Guess',
				'best-wordle-starting-words' => 'Best Wordle Starting Words, Ranked by Data',
				'crossword-solver'     => 'Crossword Clue Solver & Reverse Dictionary (Free)',
				'word-finder-widget'   => 'Free Word Finder & Wordle Solver Widget for Your Website',
				'word-of-the-day'      => self::wotd_title(),
				'wordle-word-list-download' => 'Wordle Word List Download: Free CSV Dataset',
			);
			return ( $titles[ $spec['x'] ] ?? self::heading( $spec ) ) . ' | WordMivo';
		}
		if ( 'hub' === $spec['type'] ) {
			return "{$spec['len']} Letter Words: Finder & Full List | WordMivo";
		}
		return self::heading( $spec ) . ' (' . number_format_i18n( self::count( $spec ) ) . ' Words) | WordMivo';
	}

	public static function description( array $spec ): string {
		$n = self::number_word( (int) $spec['len'] );
		switch ( $spec['type'] ) {
			case 'word':
				return Words::description( Words::get( $spec['x'] ) );
			case 'hub':
				return "Find {$n}-letter words fast. Filter by known letters, positions and excluded letters, with common words first. Great for " . ( 5 === (int) $spec['len'] ? 'Wordle, Scrabble and crosswords.' : 'Scrabble, crosswords and other word games.' );
			case 'tool':
				return self::tool_description( $spec['x'] );
		}
		$count = number_format_i18n( self::count( $spec ) );
		return "All {$count} " . self::phrase( $spec ) . ', common words first, with Scrabble scores. Filter the list by letter and position for ' . ( 5 === (int) $spec['len'] ? 'Wordle and word games.' : 'crosswords and word games.' );
	}

	public static function tool_description( string $tool ): string {
		$map = array(
			'wordle-solver'        => 'Enter your guesses and colours to see every possible answer and the best next guess. Free Wordle solver with correct handling of repeated letters.',
			'anagram-solver'       => 'Type any letters to find every word that uses exactly those letters. Fast anagram solver with Scrabble scores.',
			'word-unscrambler'     => 'Unscramble letters into every word you can make, grouped by length and sorted by score.',
			'scrabble-word-finder' => 'Find the best Scrabble words from your rack, including up to two blank tiles, with scores.',
			'wordle-analyzer'      => 'Free Wordle game analysis: enter your guesses and the answer to get a skill and luck score for every guess, and the best guess you could have played.',
			'spelling-bee-solver'  => 'Enter the seven Spelling Bee letters to see every word, pangrams first, with points for each word.',
			'letter-boxed-solver'  => 'Enter the 12 Letter Boxed letters side by side to find every playable word and the solutions with the fewest words.',
			'word-of-the-day'      => self::wotd_description(),
			'wordle-word-list-download' => 'Download free Wordle word lists: all ' . number_format_i18n( Shortcodes::opener_data()['guesses'] ?? 0 ) . ' five-letter words, ' . number_format_i18n( Shortcodes::opener_data()['answers'] ?? 0 ) . ' likely answers and every starting word ranked, as CSV. Free under CC BY 4.0.',
			'word-finder-widget'   => 'Add a free word finder or Wordle solver to your website or blog: copy one line of code. Fast, ad-free widget that works on phones.',
			'crossword-solver'     => 'Free crossword clue solver and reverse dictionary: type a clue or a meaning plus the length or known letters (c???e) to find the answer word.',
			'best-wordle-starting-words' => 'The best Wordle starting words ranked by data: how many answers each opener leaves on average, its worst case, and where CRANE, SLATE and ADIEU rank.',
			'quordle-solver'       => 'Solve Quordle and Octordle: enter your guesses and colours for each board to see the possible answers and the best next guess for all boards.',
		);
		return $map[ $tool ] ?? '';
	}

	private static function wotd_title(): string {
		$days = Words::word_of_the_day();
		$word = reset( $days );
		return $word ? sprintf( 'Word of the Day: %s (%s)', ucfirst( $word ), wp_date( 'F j, Y', strtotime( (string) key( $days ) ) ) ) : 'Word of the Day';
	}

	private static function wotd_description(): string {
		$days = Words::word_of_the_day();
		$word = reset( $days );
		$w    = $word ? Words::get( $word ) : null;
		return $w ? fit_description( array( sprintf( "Today's word is %s: %s.", ucfirst( $word ), Words::featured_meaning( $w )[1] ), 'Learn a new English word every day with its meaning, an example and its Scrabble score.' ) ) : 'Learn a new English word every day with its meaning, an example and its Scrabble score.';
	}

	/**
	 * Short question/answer pairs for the page: visible FAQ + FAQPage schema.
	 * Answers lead with the fact so search and AI answers can quote them.
	 */
	public static function faq( array $spec ): array {
		if ( 'word' === $spec['type'] ) {
			return Words::faq( Words::get( $spec['x'] ) );
		}
		if ( 'tool' === $spec['type'] ) {
			return self::TOOL_FAQ[ $spec['x'] ] ?? array();
		}
		$n      = (int) $spec['len'];
		$words  = self::words( $spec );
		$total  = number_format_i18n( $words['total'] );
		$common = number_format_i18n( $words['n_common'] );
		$ex     = implode( ', ', array_slice( wp_list_pluck( $words['common'], 'word' ), 0, 5 ) );
		$faq    = array();
		if ( 'hub' === $spec['type'] ) {
			$faq[] = array( "How many {$n} letter words are there?", "WordMivo's list has {$total} {$n}-letter English words. {$common} of them are " . ( 5 === $n ? 'likely Wordle answers (everyday dictionary words, leaving out simple plurals like BOOKS, simple past tenses like BAKED, and words used mainly as names).' : 'common everyday words.' ) );
			if ( $ex ) {
				$faq[] = array( "What are the most common {$n} letter words?", "The most common {$n}-letter words in English include {$ex}." );
			}
			if ( 5 === $n ) {
				$faq[] = array( 'What is a good 5 letter word to start Wordle?', 'Start with a common word that uses five different, frequent letters, such as CRANE, SLATE, TRACE or CRATE. They test the vowels A and E plus the most common consonants R, S, T, L and N.' );
			}
			$faq[] = array( "How do I find {$n} letter words with certain letters?", 'Type the letters you know into their boxes, add letters that must appear anywhere in "Must contain", and letters to skip in "Exclude". The list updates as you type, with common words first.' );
			$faq[] = array( 5 === $n ? 'Are all these words valid in Wordle and Scrabble?' : 'Are all these words valid in Scrabble and other word games?', 'Every word here is in the ENABLE dictionary, which most word games are based on. Each game has its own list, so a rare word may still be refused; the common words shown first are the safest picks.' );
		} elseif ( 'tool' !== $spec['type'] ) {
			$phrase = self::phrase( $spec );
			$faq[]  = array( 'How many ' . $phrase . ' are there?', "There are {$total} {$phrase} in WordMivo's list, of which {$common} are " . ( 5 === $n ? 'likely Wordle answers.' : 'common words.' ) );
			if ( $ex ) {
				$faq[] = array( 'What are common ' . $phrase . '?', "Common {$phrase} include {$ex}." );
			}
		}
		return $faq;
	}

	/** What each "Useful next" target offers: slug => [ link text, why ]. Guides are the post slugs. */
	const NEXT = array(
		'wordle-solver'              => array( 'Wordle Solver', 'enter your guesses and colours to see every answer that still fits.' ),
		'best-wordle-starting-words' => array( 'Best Wordle Starting Words', 'every opener ranked by how many answers it leaves.' ),
		'wordle-analyzer'            => array( 'Wordle Game Analyzer', 'see how good each of your guesses was.' ),
		'anagram-solver'             => array( 'Anagram Solver', 'words that use all of your letters.' ),
		'word-unscrambler'           => array( 'Word Unscrambler', 'every word you can make from a set of letters.' ),
		'scrabble-word-finder'       => array( 'Scrabble Word Finder', 'the best plays from your rack, blanks included.' ),
		'spelling-bee-solver'        => array( 'Spelling Bee Solver', 'all words and pangrams from seven letters.' ),
		'letter-boxed-solver'        => array( 'Letter Boxed Solver', 'solutions that use all 12 letters.' ),
		'crossword-solver'           => array( 'Crossword Clue Solver', 'find a word by its meaning and pattern.' ),
		'wordle-word-list-download'  => array( 'Wordle Word List Download', 'the full five-letter data as free CSV files.' ),
		'wordle-strategy'            => array( 'Wordle strategy guide', 'what worked when we played every likely answer.' ),
		'best-second-word-wordle'    => array( 'Best second word guide', 'what to play after SLATE, CRANE, RAISE and other openers.' ),
		'wordle-double-letters'      => array( 'Double letters guide', 'how Wordle colours repeated letters and which ones repeat most.' ),
		'most-common-letters-in-5-letter-words' => array( 'Most common letters guide', 'letter frequency in five-letter words, position by position.' ),
		'5-letter-words-with-most-vowels' => array( 'Words with the most vowels', 'the full list, and why vowel-heavy openers fall behind.' ),
	);

	/** Up to three next steps for a page: [ url => [ link text, why ] ]. Unpublished guides are skipped. */
	public static function next_steps( ?array $spec ): array {
		$tools = array(
			'wordle-solver'              => array( 'wordle-strategy', 'best-wordle-starting-words', 'wordle-analyzer' ),
			'anagram-solver'             => array( 'word-unscrambler', 'scrabble-word-finder' ),
			'word-unscrambler'           => array( 'scrabble-word-finder', 'anagram-solver' ),
			'scrabble-word-finder'       => array( 'word-unscrambler', 'anagram-solver' ),
			'wordle-analyzer'            => array( 'wordle-strategy', 'wordle-solver', 'best-second-word-wordle' ),
			'spelling-bee-solver'        => array( 'letter-boxed-solver', 'word-unscrambler' ),
			'letter-boxed-solver'        => array( 'spelling-bee-solver', 'word-unscrambler' ),
			'quordle-solver'             => array( 'wordle-solver', 'best-second-word-wordle', 'wordle-double-letters' ),
			'best-wordle-starting-words' => array( 'best-second-word-wordle', 'wordle-solver', 'wordle-word-list-download' ),
			'crossword-solver'           => array( 'anagram-solver', 'word-unscrambler' ),
			'word-of-the-day'            => array( 'crossword-solver', 'word-unscrambler' ),
			'wordle-word-list-download'  => array( 'best-wordle-starting-words', 'most-common-letters-in-5-letter-words' ),
			'word-finder-widget'         => array( 'wordle-solver', 'wordle-word-list-download' ),
		);
		if ( ! $spec || 'word' === $spec['type'] ) {
			return array();
		}
		if ( 'tool' === $spec['type'] ) {
			$slugs = $tools[ $spec['x'] ] ?? array();
		} elseif ( 5 !== (int) $spec['len'] ) {
			$slugs = array( 'word-unscrambler', 'scrabble-word-finder', 'crossword-solver' );
		} else {
			$guide = 'most-common-letters-in-5-letter-words';
			if ( 'special' === $spec['type'] ) {
				$guide = 'with-double-letters' === $spec['x'] ? 'wordle-double-letters' : '5-letter-words-with-most-vowels';
			}
			$slugs = 'hub' === $spec['type'] ? array( 'wordle-solver', 'best-wordle-starting-words', $guide ) : array( 'wordle-solver', $guide );
		}
		$out = array();
		foreach ( $slugs as $slug ) {
			if ( isset( self::TOOLS[ $slug ] ) ) {
				$out[ self::url( array( 'type' => 'tool', 'x' => $slug ) ) ] = self::NEXT[ $slug ];
				continue;
			}
			$post = get_page_by_path( $slug, OBJECT, 'post' );
			if ( $post && 'publish' === $post->post_status ) {
				$out[ (string) get_permalink( $post ) ] = self::NEXT[ $slug ];
			}
		}
		return $out;
	}

	/**
	 * Related pages for internal linking.
	 */
	public static function related( array $spec ): array {
		$groups = array();
		$len    = (int) $spec['len'];
		$x      = $spec['x'];
		$one    = 1 === strlen( $x ) && 'special' !== $spec['type'];

		if ( in_array( $spec['type'], array( 'starts', 'ends', 'contains' ), true ) && $one ) {
			$links = array();
			foreach ( range( 'a', 'z' ) as $l ) {
				$s = self::normalize( array( 'type' => $spec['type'], 'len' => $len, 'x' => $l ) );
				if ( $l !== $x && self::is_served( $s ) && self::count( $s ) > 0 ) {
					$links[ strtoupper( $l ) ] = self::url( $s );
				}
			}
			$groups[ 'Other letters' ] = $links;
		}
		if ( $one ) {
			$links = array();
			foreach ( array( 'starts' => 'Starting with', 'ends' => 'Ending in', 'contains' => 'With' ) as $type => $label ) {
				$s = self::normalize( array( 'type' => $type, 'len' => $len, 'x' => $x ) );
				if ( $type !== $spec['type'] && self::is_served( $s ) && self::count( $s ) > 0 ) {
					$links[ "{$label} " . strtoupper( $x ) ] = self::url( $s );
				}
			}
			for ( $n = 3; $n <= 7; $n++ ) {
				$s = self::normalize( array( 'type' => $spec['type'], 'len' => $n, 'x' => $x, 'pos' => $spec['pos'] ) );
				if ( $n !== $len && self::is_served( $s ) && self::count( $s ) > 0 ) {
					$links[ "{$n} letters" ] = self::url( $s );
				}
			}
			if ( $links ) {
				$groups[ 'Related lists' ] = $links;
			}
		}
		// A-Z grids: the hub's own length, and 5 letters on tool pages (the lists people search most).
		if ( 'hub' === $spec['type'] || 'tool' === $spec['type'] ) {
			$n = 'tool' === $spec['type'] ? 5 : $len;
			foreach ( array( 'starts' => 'Starting with', 'ends' => 'Ending in' ) as $type => $label ) {
				$links = array();
				foreach ( range( 'a', 'z' ) as $l ) {
					$s = self::normalize( array( 'type' => $type, 'len' => $n, 'x' => $l ) );
					if ( self::is_served( $s ) && self::count( $s ) > 0 ) {
						$links[ strtoupper( $l ) ] = self::url( $s );
					}
				}
				if ( $links ) {
					$groups[ "{$n} letter words {$label}" ] = $links;
				}
			}
		}
		// Home page: long-tail lists already close to page 1 in Search Console.
		if ( ! empty( $spec['home'] ) ) {
			$links = array();
			foreach ( array( array( 'ends', 6, 's' ), array( 'starts', 7, 'b' ), array( 'starts', 4, 'm' ), array( 'ends', 6, 't' ), array( 'starts', 6, 'l' ), array( 'starts', 6, 'f' ) ) as $p ) {
				$s = self::normalize( array( 'type' => $p[0], 'len' => $p[1], 'x' => $p[2] ) );
				if ( self::is_served( $s ) ) {
					$links[ self::heading( $s ) ] = self::url( $s );
				}
			}
			$groups['Popular word lists'] = $links;
		}
		$hubs = array();
		for ( $n = MIN_LEN; $n <= MAX_LEN; $n++ ) {
			$s = self::normalize( array( 'type' => 'hub', 'len' => $n ) );
			if ( self::is_served( $s ) && ! ( 'hub' === $spec['type'] && $n === $len ) ) {
				$hubs[ "{$n} letter words" ] = self::url( $s );
			}
		}
		$groups['Word finders'] = $hubs;
		return array_filter( $groups );
	}

	/**
	 * Values to pre-fill the finder with: [ known => [pos => letter], include => '' ].
	 */
	public static function prefill( array $spec ): array {
		$known   = array();
		$include = '';
		$x       = $spec['x'];
		switch ( $spec['type'] ) {
			case 'starts':
				foreach ( str_split( $x ) as $i => $l ) {
					$known[ $i ] = $l;
				}
				break;
			case 'ends':
				$start = $spec['len'] - strlen( $x );
				foreach ( str_split( $x ) as $i => $l ) {
					$known[ $start + $i ] = $l;
				}
				break;
			case 'position':
				$known[ ( ordinal_positions()[ $spec['pos'] ] ?? 1 ) - 1 ] = $x;
				break;
			case 'contains':
				$include = $x;
				break;
		}
		return array(
			'known'   => $known,
			'include' => $include,
		);
	}
}
