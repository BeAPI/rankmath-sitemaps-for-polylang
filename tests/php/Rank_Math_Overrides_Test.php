<?php
/**
 * Rank_Math_Overrides tests.
 *
 * @package RankMathSitemapsPolylang
 */

declare(strict_types=1);

namespace RankMathSitemapsPolylang\Tests;

use PHPUnit\Framework\TestCase;
use RankMathSitemapsPolylang\Rank_Math_Overrides;
use RankMathSitemapsPolylang\Url_Helper;

/**
 * @covers \RankMathSitemapsPolylang\Rank_Math_Overrides
 */
final class Rank_Math_Overrides_Test extends TestCase {

	private Rank_Math_Overrides $overrides;

	protected function setUp(): void {
		parent::setUp();
		rmsp_test_reset_state();
		$this->overrides = new Rank_Math_Overrides( new Url_Helper() );
	}

	/**
	 * Resolving the target language queries the `language` taxonomy through get_terms():
	 * those queries must pass through untouched, or the filter re-enters itself forever.
	 *
	 * @dataProvider polylang_taxonomy_args
	 *
	 * @param array<string, mixed> $args get_terms() arguments.
	 */
	public function test_update_term_query_args_skips_polylang_taxonomies( array $args ): void {
		$GLOBALS['rmsp_test_query_vars']['sitemap'] = 'product';
		$_SERVER['REQUEST_URI']                     = '/es/product-sitemap.xml';

		$this->assertSame( $args, $this->overrides->update_term_query_args( $args ) );
	}

	/**
	 * @return array<string, array{0: array<string, mixed>}>
	 */
	public static function polylang_taxonomy_args(): array {
		return [
			'language as string'      => [ [ 'taxonomy' => 'language' ] ],
			'language in array'       => [ [ 'taxonomy' => [ 'language' ] ] ],
			'term_language as string' => [ [ 'taxonomy' => 'term_language' ] ],
		];
	}

	public function test_update_term_query_args_ignores_non_sitemap_requests(): void {
		$args = [ 'taxonomy' => 'category' ];

		$this->assertSame( $args, $this->overrides->update_term_query_args( $args ) );
	}

	public function test_update_term_query_args_ignores_index_requests(): void {
		$GLOBALS['rmsp_test_query_vars']['sitemap'] = '1';
		$args                                       = [ 'taxonomy' => 'category' ];

		$this->assertSame( $args, $this->overrides->update_term_query_args( $args ) );
	}
}
