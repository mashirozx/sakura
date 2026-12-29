<?php
/**
 * Shared comment item template.
 *
 * Variables expected from sakura_render_comment_item():
 * $comment, $args, $depth, $is_ajax
 */
$args = isset($args) && is_array($args) ? $args : array();
$depth = isset($depth) ? $depth : 0;
$max_depth = isset($args['max_depth']) ? $args['max_depth'] : 0;
$is_ajax = !empty($is_ajax);

$loader_svg = function_exists('sakura_cdn_url')
    ? sakura_cdn_url('img/svg/loader/trans.ajax-spinner-preloader.svg', '3.0.2')
    : 'https://cdn.jsdelivr.net/gh/moezx/cdn@3.0.2/img/svg/loader/trans.ajax-spinner-preloader.svg';
?>
<li <?php comment_class(); ?> id="comment-<?php echo esc_attr(comment_ID()); ?>">
    <div class="contents">
        <div class="comment-arrow">
            <div class="main shadow">
                <div class="profile">
                    <a href="<?php comment_author_url(); ?>"<?php if (!$is_ajax): ?> target="_blank" rel="nofollow"<?php endif; ?>>
                        <?php
                        if ($is_ajax) {
                            echo get_avatar($comment->comment_author_email, '80', '', get_comment_author());
                        } else {
                            echo str_replace(
                                'src=',
                                'src="' . $loader_svg . '" onerror="imgError(this,1)" data-src=',
                                get_avatar(
                                    $comment->comment_author_email,
                                    '80',
                                    '',
                                    get_comment_author(),
                                    array('class' => array('lazyload'))
                                )
                            );
                        }
                        ?>
                    </a>
                </div>
                <div class="commentinfo">
                    <section class="commeta">
                        <div class="left">
                            <h4 class="author">
                                <a href="<?php comment_author_url(); ?>"<?php if (!$is_ajax): ?> target="_blank" rel="nofollow"<?php endif; ?>>
                                    <?php if ($is_ajax): ?>
                                        <?php echo get_avatar($comment->comment_author_email, '80', '', get_comment_author()); ?><?php comment_author(); ?> <span class="isauthor" title="<?php esc_attr_e('Author', 'sakura'); ?>"></span>
                                    <?php else: ?>
                                        <?php echo get_avatar($comment->comment_author_email, '24', '', get_comment_author()); ?><span class="bb-comment isauthor" title="<?php _e('Author', 'sakura');?>"><?php _e('Blogger', 'sakura'); /*博主*/?></span> <?php comment_author(); ?> <?php
                                        if (function_exists('sakura_get_author_level_html')) {
                                            echo sakura_get_author_level_html($comment->comment_author_email);
                                        } else {
                                            echo get_author_class($comment->comment_author_email, $comment->user_id);
                                        }
                                        ?>
                                    <?php endif; ?>
                                </a>
                            </h4>
                        </div>
                        <?php if (!$is_ajax): ?>
                            <?php comment_reply_link(array_merge($args, array('depth' => $depth, 'max_depth' => $max_depth)));?>
                        <?php endif; ?>
                        <div class="right">
                            <div class="info">
                                <time datetime="<?php comment_date('Y-m-d');?>"><?php
                                if ($is_ajax) {
                                    echo poi_time_since(strtotime($comment->comment_date), true);
                                } else {
                                    echo poi_time_since(strtotime($comment->comment_date_gmt), true);
                                }
                                ?></time>
                                <?php if (!$is_ajax): ?>
                                    <?php echo siren_get_useragent($comment->comment_agent); ?><?php echo mobile_get_useragent_icon($comment->comment_agent); ?>&nbsp;<?php if(akina_option('open_location')){ _e('Location', 'sakura'); /*来自*/?>: <?php echo convertip(get_comment_author_ip());} ?>
                                    <?php if (current_user_can('manage_options') and (wp_is_mobile() == false)) { sakura_render_admin_comment_controls($comment); } ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </section>
                </div>
                <div class="body">
                    <?php comment_text();?>
                </div>
            </div>
            <div class="arrow-left"></div>
        </div>
    </div>
    <?php if ($is_ajax): ?></li><?php else: ?><hr><?php endif; ?>
