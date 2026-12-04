<?php
/** Selectable LP minisite blueprints: structure + content focus, compiled by renderers. @package LPG */
declare(strict_types=1);
namespace LPG;
defined( 'ABSPATH' ) || exit;

/**
 * A blueprint is NOT a copywriting framework (AIDA/PAS/...) and NOT a visual
 * model (editorial/split/...). It is the minisite recipe: which blocks are
 * emphasised, how content should be deepened, and which shell class is used.
 */
final class LpBlueprint {
 public const DEFAULT = 'saas_minisite';

 public const ALL = array(
  'saas_minisite' => array(
   'label' => 'SaaS Mini-site',
   'tagline' => 'Hero gelap · value grid · comparison · pricing 3 kartu',
   'shell' => 'lpg-lpb--saas',
   'content_focus' => 'Explain the workflow, quantify the value with comparisons, and answer objections before price.',
   'sections' => array( 'hero', 'value_grid', 'comparison', 'pricing', 'faq' ),
   'depth' => 'Per section: 2–3 paragraphs, one concrete workflow example, one comparison, one objection answered.',
   'cta' => array( 'hero', 'pricing', 'sticky' ),
  ),
  'local_service' => array(
   'label' => 'Local Service',
   'tagline' => 'Hero kota · trust rail · 2 kolom · area coverage · contact band',
   'shell' => 'lpg-lpb--local',
   'content_focus' => 'Tie every claim to the served area, show process and contact clarity, avoid generic national promises.',
   'sections' => array( 'hero', 'trust_rail', 'two_column_sections', 'area_coverage', 'proof', 'contact' ),
   'depth' => 'Per section: 2–3 paragraphs, one local situation, one process step, one next-action instruction.',
   'cta' => array( 'hero', 'contact', 'sticky' ),
  ),
  'product_launch' => array(
   'label' => 'Product Launch',
   'tagline' => 'Hero + gambar · benefit cards · spec table · offer stack · garansi',
   'shell' => 'lpg-lpb--launch',
   'content_focus' => 'Lead with the product outcome, then specs, then the offer stack. Distinguish facts from interpretation.',
   'sections' => array( 'hero_media', 'benefit_cards', 'spec_table', 'offer_stack', 'guarantee', 'faq' ),
   'depth' => 'Per section: 2 paragraphs, one use case, one specification or bundle item, one clarification.',
   'cta' => array( 'hero', 'offer', 'sticky' ),
  ),
  'affiliate_review' => array(
   'label' => 'Affiliate Review',
   'tagline' => 'Disclosure dulu · verdict cards · pro/kontra · comparison · CTA netral',
   'shell' => 'lpg-lpb--review',
   'content_focus' => 'Be brutally balanced: who it is for, who it is not for, trade-offs, and no invented price or experience.',
   'sections' => array( 'disclosure', 'verdict_cards', 'pros_cons', 'comparison', 'analysis', 'faq' ),
   'depth' => 'Per section: 2 paragraphs, one concrete trade-off, one "who it is not for" statement, one source-based note.',
   'cta' => array( 'hero', 'final', 'sticky' ),
  ),
  'direct_response' => array(
   'label' => 'Direct Response',
   'tagline' => 'Satu kolom sempit · CTA berulang · proof ringkas · FAQ',
   'shell' => 'lpg-lpb--direct',
   'content_focus' => 'One promise, short paragraphs, repeated single action, and proof placed immediately after claims.',
   'sections' => array( 'hero', 'problem', 'solution', 'proof', 'faq', 'final_cta' ),
   'depth' => 'Per section: 2 short paragraphs, one plain-language restatement, one proof point, one action cue.',
   'cta' => array( 'hero', 'section', 'final', 'sticky' ),
  ),
 );

 public static function all(): array { return self::ALL; }

 public static function clean( $value ): string {
  $key = sanitize_key( (string) $value );
  return isset( self::ALL[ $key ] ) ? $key : self::DEFAULT;
 }

 public static function get( array $campaign ): array {
  $key = self::clean( $campaign['lp_blueprint'] ?? '' );
  return array_merge( array( 'key' => $key ), self::ALL[ $key ] );
 }

 public static function shell_class( array $campaign ): string {
  return (string) self::get( $campaign )['shell'];
 }

 public static function for_select(): array {
  $out = array();
  foreach ( self::ALL as $key => $blueprint ) {
   $out[ $key ] = $blueprint['label'];
  }
  return $out;
 }

 /** Compact preview data for the campaign settings cards. */
 public static function previews(): array {
  $out = array();
  foreach ( self::ALL as $key => $blueprint ) {
   $out[] = array(
    'key' => $key,
    'label' => $blueprint['label'],
    'tagline' => $blueprint['tagline'],
    'sections' => $blueprint['sections'],
    'cta' => $blueprint['cta'],
   );
  }
  return $out;
 }
}
