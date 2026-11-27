<?php
/**
 * The template for displaying the Text block
 *
 * @package WordPress
 * @subpackage Timber
 */

$context = Timber::context();

// Variables

// Block data
$context['ID'] = $post_id;
$context['block'] = $block;
$context['content'] = $content;
// $context['attributes'] = $attributes; // Use for debugging
// $context['fields'] = get_fields(); // Use for debugging

// Block fields
$context['eyebrow'] = get_field('eyebrow');
$context['headline'] = get_field('headline');
$context['headlineSize'] = get_field('headline_size');
$context['subheadline'] = get_field('subheadline');
$context['text'] = get_field('text');
$context['buttons'] = get_field('buttons');
$context['textAlign'] = get_field('text_alignment');

Timber::render(get_template_directory() . '/blocks/text/template.twig', $context);
