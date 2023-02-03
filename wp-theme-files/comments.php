<?php
if(post_password_required()){
  return;
}

$ecw_comments_count = get_comments_number();
?>

<div id="comments" class="comments-area <?php echo get_option('show_avatars') ? 'show-avatars' : ''; ?>">
  <?php if(have_comments()): ?>
    <h3 class="comments-title">
      <?php 
        if($ecw_comments_count === 1){
          printf(
            esc_html__('One Response to %s', 'ecw'),
            '<em>' . get_the_title() . '</em>'
          );
        }
        else{
          printf(
            _n('%1$s Response to %2$s', '%1$s Responses to %2$s', $ecw_comments_count, 'ecw'),
            number_format_i18n($ecw_comments_count),
            '<em>' . get_the_title() . '</em>'
          );
        }
      ?>
    </h3>

    <ol class="comment-list">
      <?php
        wp_list_comments(
          array(
            //'walker' => new ECW_Comment_Walker(),
            'avatar_size' => 40,
            'style' => 'ol',
            'short_ping' => true
          )
        );
      ?>
    </ol>

    <?php if($ecw_comments_count > 1 && get_option('page_comments')): ?>
      <div class="article-navigation mt-3 d-flex justify-content-between">
        <div class="nav-previous">
          <?php
            previous_comments_link(
              __('<svg class="icon-article-nav"><use xlink:href="#chevron-left" /></svg> Older Comments', 'ecw')
            );
          ?>
        </div>
        <div class="nav-next">
          <?php
            next_comments_link(
              __('Newer Comments <svg class="icon-article-nav"><use xlink:href="#chevron-right" /></svg>', 'ecw')
            );
          ?>
        </div>
      </div>
    <?php endif; ?>

    <?php if(!comments_open()): ?>
      <p class="no-comments"><?php echo esc_html__('Comments are closed.', 'ecw'); ?></p>
    <?php endif; ?>
  <?php endif; ?>

  <?php
    $comment_field = '<p class="comment-form-comment">
                        <label for="comment" class="visually-hidden">' . esc_html__('Comment', 'ecw') . '</label>
                        <textarea id="comment" 
                            name="comment" 
                            class="form-control"
                            rows="8" 
                            maxlength="65525" 
                            required="" 
                            aria-required="true"
                            placeholder="' . esc_html__('Enter your comment here...', 'ecw') . '"></textarea>
                      </p>';
    comment_form(
      array(
        'title_reply' => esc_html__('Please leave a comment and join the conversation!', 'ecw'),
        'title_reply_before' => '<h3 id="reply-title" class="comment-reply-title">',
        'title_reply_after' => '</h3>',
        'class_submit' => 'btn-main',
        'format' => 'html5',
        'comment_field' => $comment_field
      )
    );
  ?>
</div>