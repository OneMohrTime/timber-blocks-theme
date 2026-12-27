<?php
/**
 * The template for displaying the Google Map block.
 *
 * @package WordPress
 * @subpackage Timber
 */

$context = Timber::context();

// Variables
$map = get_field( 'map_embed' );
$map_embed_url = '';
$map_address = '';
$map_query = '';

if ( is_array( $map ) ) {
    $map_address = is_string( $map['address'] ?? null ) ? sanitize_text_field( $map['address'] ) : '';
    $latitude    = $map['lat'] ?? null;
    $longitude   = $map['lng'] ?? null;
    $zoom        = is_numeric( $map['zoom'] ?? null ) ? (int) $map['zoom'] : 14;

    if ( $zoom < 1 || $zoom > 21 ) {
        $zoom = 14;
    }

    if ( is_numeric( $latitude ) && is_numeric( $longitude ) ) {
        $latitude  = (float) $latitude;
        $longitude = (float) $longitude;

        if ( $latitude >= -90 && $latitude <= 90 && $longitude >= -180 && $longitude <= 180 ) {
            $map_query = $latitude . ',' . $longitude;
        }
    }

    if ( empty( $map_query ) && $map_address ) {
        $map_query = $map_address;
    }

    if ( ! empty( $map_query ) ) {
        $map_embed_url = add_query_arg(
            [
                'q'      => $map_query,
                'z'      => $zoom,
                'output' => 'embed',
            ],
            'https://maps.google.com/maps'
        );
    }
}

// Block data
$context['ID'] = $post_id;
$context['block'] = $block;
$context['content'] = $content;
// $context['attributes'] = $attributes; // Use for debugging
// $context['fields'] = get_fields(); // Use for debugging

// Block fields
$context['mapEmbedUrl']  = $map_embed_url ? esc_url_raw( $map_embed_url ) : '';
$context['mapAddress']   = $map_address;

Timber::render( get_template_directory() . '/blocks/google-map/template.twig', $context );
