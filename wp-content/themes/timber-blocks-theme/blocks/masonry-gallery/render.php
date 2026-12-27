<?php
/**
 * The template for displaying the Grid Gallery block.
 *
 * @package WordPress
 * @subpackage Timber
 */

$context = Timber::context();

// Variables
$gallery = get_field('gallery');
$columns = absint(get_field('columns'));
$images = [];

if ( is_array( $gallery ) ) {
    foreach ( $gallery as $image ) {
        if ( ! is_array( $image ) ) {
            continue;
        }

        $image_id = absint( $image['ID'] ?? $image['id'] ?? 0 );
        if ( ! $image_id ) {
            continue;
        }

        $image_src = wp_get_attachment_image_src( $image_id, 'large' );
        if ( ! $image_src ) {
            continue;
        }

        $image_srcset    = wp_get_attachment_image_srcset( $image_id, 'medium' );
        $image_mime_type = get_post_mime_type( $image_id );

        $images[] = [
            'src'     => $image_src[0],
            'width'   => $image_src[1],
            'height'  => $image_src[2],
            'srcset'  => $image_srcset ?: '',
            'sizes'   => wp_get_attachment_image_sizes( $image_id, 'medium' ) ?: '',
            'alt'     => get_post_meta( $image_id, '_wp_attachment_image_alt', true ),
            'caption' => wp_get_attachment_caption( $image_id ) ?: '',
            'webp'    => $image_mime_type === 'image/webp' ? ( $image_srcset ?: $image_src[0] ) : null,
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
$context['gallery'] = $images;
$context['columns'] = $columns > 0 ? $columns : 3;
$context['aspectRatio'] = get_field('aspect_ratio') ?: 'none';

Timber::render( get_template_directory() . '/blocks/grid-gallery/template.twig', $context );
