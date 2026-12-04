<?php
/** Selectable LP minisite blueprints: registry, persistence, render and prompt contract. */
declare(strict_types=1);
require_once __DIR__ . '/fixtures/lp-data.php';

use LPG\LpBlueprint;
use LPG\ContentRepository;
use LPG\LandingPage;
use LPG\Prompts;

lpg_assert_same( 5, count( LpBlueprint::all() ), 'ada lima blueprint minisite' );
lpg_assert_same( LpBlueprint::DEFAULT, LpBlueprint::clean( 'bogus' ), 'blueprint tidak dikenal jatuh ke default' );
lpg_assert_same( 'local_service', LpBlueprint::clean( 'LOCAL_SERVICE' ), 'blueprint dinormalisasi' );
lpg_assert_same( 5, count( LpBlueprint::for_select() ), 'semua blueprint tampil di select' );
lpg_assert_same( 5, count( LpBlueprint::previews() ), 'semua blueprint punya mini-preview' );
lpg_assert_true( in_array( 'lp_blueprint', ContentRepository::CAMPAIGN_KEYS, true ), 'lp_blueprint tersimpan sebagai campaign meta' );

foreach ( LpBlueprint::all() as $key => $blueprint ) {
 $fixture = lpg_lp_fixture( 'aida' );
 $fixture['campaign']['lp_type'] = 'service';
 $fixture['campaign']['lp_blueprint'] = $key;
 $html = LandingPage::render( $fixture['data'], $fixture['campaign'] );
 lpg_assert_true( false !== strpos( $html, 'data-lp-blueprint="' . $key . '"' ), $key . ': atribut blueprint tampil' );
 lpg_assert_true( false !== strpos( $html, $blueprint['shell'] ), $key . ': shell class tampil' );
 lpg_assert_same( 1, substr_count( $html, '<h1' ), $key . ': H1 tetap tunggal' );
}

$prompt_context = lpg_lp_fixture( 'aida' )['campaign'];
$prompt_context['lp_type'] = 'service';
$prompt_context['lp_blueprint'] = 'product_launch';
$prompt_context['lp_blueprint_focus'] = LpBlueprint::get( $prompt_context )['content_focus'];
$prompt = Prompts::build_lp( $prompt_context );
lpg_assert_true( false !== strpos( $prompt['user'], 'LP BLUEPRINT: "Product Launch"' ), 'prompt menyisipkan blueprint' );
lpg_assert_true( false !== strpos( $prompt['user'], '180–300 words' ), 'prompt meminta kedalaman konten baru' );
lpg_assert_same( 12000, $prompt['max_tokens'], 'token LP dinaikkan untuk konten lebih dalam' );
