<?php
$card_args = array();
$image = get_field('image_card_image');
$link = get_field('image_card_link');
$title = get_field('image_card_title');
$content = get_field('image_card_content');

if(!$image){
  $image = get_field('default_image_card_image', 'option');
}

$card_args['image_url'] = $image['sizes']['card-thumbnail'];
$card_args['image_alt'] = $image['alt'];
$card_args['link'] = $link['url'];
$card_args['title'] = $title;
$card_args['content'] = $content;
$card_args['author'] = '';
$card_args['date'] = '';
$card_args['comment_count'] = 0;
$card_args['onclick'] = $is_preview ? ' onclick="return false;"' : '';

get_template_part('partials/content', 'image_card', $card_args);