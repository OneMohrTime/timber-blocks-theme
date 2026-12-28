<?php
/**
 * The template for displaying the Card Grid block.
 *
 * @package WordPress
 * @subpackage Timber
 */

$context = Timber::context();

// Variables
$card_rows = get_field( 'cards' );
$cards = [];

if ( is_array( $card_rows ) ) {
    foreach ( $card_rows as $card ) {
        if ( ! is_array( $card ) ) {
            continue;
        }

        $cards[] = [
            'image'    => $card['image'] ?? null,
            'headline' => $card['headline'] ?? '',
            'text'     => $card['text'] ?? '',
            'button'   => is_array( $card['link_url'] ?? null ) ? $card['link_url'] : null,
        ];
    }
}

// Block data
$context['ID'] = $post_id;
$context['block'] = $block;
$context['content'] = $content;
// $context['attributes'] = $attributes; // Use for debugging
// $context['fields'] = get_fields(); // Use for debugging

// Block fields
$context['cards'] = $cards;

Timber::render( get_template_directory() . '/blocks/card-grid/template.twig', $context );
