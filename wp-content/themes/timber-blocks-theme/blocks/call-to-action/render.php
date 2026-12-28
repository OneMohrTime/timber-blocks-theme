<?php
/**
 * The template for displaying the Call to Action block.
 *
 * @package WordPress
 * @subpackage Timber
 */

$context = Timber::context();

// Variables
$image = get_field( 'image' );
$image_id = is_array( $image ) ? absint( $image['ID'] ?? 0 ) : absint( $image );
$image_src = $image_id ? wp_get_attachment_image_src( $image_id, 'large' ) : false;
$image_srcset = $image_id ? wp_get_attachment_image_srcset( $image_id, 'medium' ) : false;
$image_mime_type = $image_id ? get_post_mime_type( $image_id ) : false;

// Block data
$context['ID'] = $post_id;
$context['block'] = $block;
$context['content'] = $content;
// $context['attributes'] = $attributes; // Use for debugging
// $context['fields'] = get_fields(); // Use for debugging

// Block fields
$context['eyebrow'] = get_field( 'eyebrow' );
$context['headline'] = get_field( 'headline' );
$context['text'] = get_field( 'text' );
$context['buttons'] = get_field( 'buttons' ) ?: [];
$context['image'] = $image_src ? [
    'src'    => $image_src[0],
    'width'  => $image_src[1],
    'height' => $image_src[2],
    'srcset' => $image_srcset ?: '',
    'sizes'  => wp_get_attachment_image_sizes( $image_id, 'medium' ) ?: '',
    'alt'    => get_post_meta( $image_id, '_wp_attachment_image_alt', true ),
    'webp'   => $image_mime_type === 'image/webp' ? ( $image_srcset ?: $image_src[0] ) : null,
] : null;

Timber::render( get_template_directory() . '/blocks/call-to-action/template.twig', $context );
