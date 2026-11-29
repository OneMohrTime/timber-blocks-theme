<?php
/**
 * The template for displaying the Slideshow block.
 *
 * @package WordPress
 * @subpackage Timber
 */

$context = Timber::context();

// Variables
$slides = get_field('slides');
$processed_slides = [];
if (is_array($slides)) {
    foreach ($slides as $slide) {
        $image_id = is_array($slide) ? absint($slide['ID'] ?? 0) : absint($slide);
        $image_src = $image_id ? wp_get_attachment_image_src($image_id, 'large') : false;
        $image_srcset = $image_id ? wp_get_attachment_image_srcset($image_id, 'medium') : false;
        $image_mime_type = $image_id ? get_post_mime_type($image_id) : false;

        $processed_slides[] = [
            'image' => $image_src ? [
                'src' => $image_src[0],
                'width' => $image_src[1],
                'height' => $image_src[2],
                'srcset' => $image_srcset ?: '',
                'sizes' => wp_get_attachment_image_sizes($image_id, 'medium') ?: '',
                'alt' => get_post_meta($image_id, '_wp_attachment_image_alt', true),
                'caption' => wp_get_attachment_caption($image_id) ?: '',
                'webp' => $image_mime_type === 'image/webp' ? ($image_srcset ?: $image_src[0]) : null,
            ] : null,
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
$context['slides'] = $processed_slides;

Timber::render(get_template_directory() . '/blocks/slideshow/template.twig', $context);
