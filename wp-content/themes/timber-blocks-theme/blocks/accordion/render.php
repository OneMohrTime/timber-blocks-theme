<?php
/**
 * The template for displaying the Accordion block.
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
$context['layout'] = get_field('layout');
$context['headline'] = get_field('headline');
$context['text'] = get_field('text');
$context['accordion'] = get_field('accordion') ?: [];
$context['stickyText'] = get_field('sticky_text');
$context['openMultiple'] = get_field('open_multiple');

Timber::render( get_template_directory() . '/blocks/accordion/template.twig', $context );
