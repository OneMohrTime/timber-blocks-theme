<?php
/**
 * The template for displaying the Video block.
 *
 * @package WordPress
 * @subpackage Timber
 */

$context = Timber::context();

// Variables
$video_file = get_field('video_file');
$video_id = is_array($video_file) ? absint($video_file['ID'] ?? 0) : absint($video_file);
if (!$video_file && $video_id) {
    $video_file = wp_prepare_attachment_for_js($video_id);
}

// Block data
$context['ID'] = $post_id;
$context['block'] = $block;
$context['content'] = $content;
// $context['attributes'] = $attributes; // Use for debugging
// $context['fields'] = get_fields(); // Use for debugging

// Block fields
$context['embedBg'] = get_field('embed_bg');
$context['aspectRatio'] = get_field('aspect_ratio') ?: '16:9';
$context['videoLink'] = get_field('video_link');
$context['videoFile'] = is_array($video_file) ? $video_file : null;
$context['watchLink'] = get_field('watch_link');

Timber::render(get_template_directory() . '/blocks/video/template.twig', $context);
