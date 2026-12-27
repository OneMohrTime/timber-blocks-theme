<?php
/**
 * The template for displaying the Split Content block.
 *
 * @package WordPress
 * @subpackage Timber
 */

$context = Timber::context();

// Variables
$process_image = function($image) {
    $image_id = is_array($image) ? absint($image['ID'] ?? 0) : absint($image);
    $image_src = $image_id ? wp_get_attachment_image_src($image_id, 'large') : false;
    $image_srcset = $image_id ? wp_get_attachment_image_srcset($image_id, 'large') : false;
    $image_mime_type = $image_id ? get_post_mime_type($image_id) : false;

    return $image_src ? [
        'src' => $image_src[0],
        'width' => $image_src[1],
        'height' => $image_src[2],
        'srcset' => $image_srcset ?: '',
        'sizes' => wp_get_attachment_image_sizes($image_id, 'large') ?: '',
        'alt' => get_post_meta($image_id, '_wp_attachment_image_alt', true),
        'caption' => wp_get_attachment_caption($image_id) ?: '',
        'webp' => $image_mime_type === 'image/webp' ? ($image_srcset ?: $image_src[0]) : null,
    ] : null;
};
$normalize_column = function($rows) use ($process_image) {
    if (!is_array($rows) || empty($rows)) {
        return null;
    }

    $layout = $rows[0];

    if (!is_array($layout)) {
        return null;
    }
    if (($layout['acf_fc_layout'] ?? '') === 'block_image') {
        $layout['image'] = $process_image($layout['image'] ?? null);
    }
    if (($layout['acf_fc_layout'] ?? '') === 'block_slideshow') {
        $slides = [];
        foreach ($layout['slides'] ?? [] as $slide) {
            $slides[] = [
                'image' => $process_image($slide),
            ];
        }
        $layout['slides'] = $slides;
    }

    return $layout;
};
$left_column = get_field('left_column');
$right_column = get_field('right_column');

// Block data
$context['ID'] = $post_id;
$context['block'] = $block;
$context['content'] = $content;
// $context['attributes'] = $attributes; // Use for debugging
// $context['fields'] = get_fields(); // Use for debugging

// Block fields
$context['columnSizing'] = get_field('column_sizing') ?: 'equal';
$context['verticalAlign'] = get_field('vertical_alignment') ?: 'middle';
$context['stickyScroll'] = get_field('sticky_scroll') ?: false;
$context['leftColumn'] = $normalize_column($left_column);
$context['rightColumn'] = $normalize_column($right_column);

Timber::render(get_template_directory() . '/blocks/split-content/template.twig', $context);
