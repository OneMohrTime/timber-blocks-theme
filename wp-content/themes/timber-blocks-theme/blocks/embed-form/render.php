<?php
/**
 * The template for displaying the Embed Form block.
 *
 * @package WordPress
 * @subpackage Timber
 */

$context = Timber::context();

// Variables
$form = get_field( 'form_embed' );

// Block data
$context['ID'] = $post_id;
$context['block'] = $block;
$context['content'] = $content;
// $context['attributes'] = $attributes; // Use for debugging
// $context['fields'] = get_fields(); // Use for debugging

// Block fields
$context['formId'] = $form instanceof WP_Post && 'wpforms' === $form->post_type
    ? absint( $form->ID )
    : 0;

Timber::render( get_template_directory() . '/blocks/embed-form/template.twig', $context );
