<?php
// Share URLs need the plain title. get_the_title() runs the_title filters, so it
// carries markup (the SAPIR small-caps <span>) and texturized entities (&#8217;),
// which showed up as raw code in shared emails, texts and posts.
$share_post_id = is_singular() ? get_queried_object_id() : get_the_ID();
$share_title   = html_entity_decode( wp_strip_all_tags( get_the_title( $share_post_id ) ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
$share_url     = get_permalink( $share_post_id );

// rawurlencode, not urlencode: mail and SMS apps show urlencode's "+" as a literal plus.
$share_email_subject = rawurlencode( 'Check out this article from SAPIR Journal' );
$share_text          = rawurlencode( $share_title . "\r\n\r\n" . $share_url );
$share_title_enc     = rawurlencode( $share_title );
$share_url_enc       = rawurlencode( $share_url );
?>
<div class="share-links">
     <div class="share-link">
        <a href="mailto:?subject=<?php echo $share_email_subject; ?>&amp;body=<?php echo $share_text; ?>" class="share-link__item">
            <span class="share-link__item-icon">
                <?php get_template_part('svg/icon-email'); ?>
            </span>
            <span class="share-link__item-text">Email</span>
        </a>
    </div>

    <div class="share-link">
        <a href="#" class="share-link__item share-link__copy">
            <span class="share-link__item-icon">
                <?php get_template_part('svg/icon-link'); ?>
            </span>
            <span class="share-link__item-text">Copy link</span>
            <span class="share-link__copy-notification">Copied to clipboard</span>
        </a>
    </div>

    <div class="share-link share-link__sms">
        <a href="sms:?&amp;body=<?php echo $share_text; ?>" class="share-link__item" target="_blank">
            <span class="share-link__item-icon">
                <?php get_template_part('svg/icon-sms'); ?>
            </span>
            <span class="share-link__item-text">SMS</span>
        </a>
    </div>

    <div class="share-link">
        <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo $share_url_enc; ?>" class="share-link__item" target="_blank">
            <span class="share-link__item-icon">
                <?php get_template_part('svg/icon-linkedin'); ?>
            </span>
            <span class="share-link__item-text">LinkedIn</span>
        </a>
    </div>

    <div class="share-link">
        <a href="https://twitter.com/intent/tweet?text=<?php echo $share_title_enc; ?>&amp;url=<?php echo $share_url_enc; ?>" class="share-link__item" target="_blank">
            <span class="share-link__item-icon">
                <?php get_template_part('svg/icon-x'); ?>
            </span>
            <span class="share-link__item-text">X</span>
        </a>
    </div>

    <div class="share-link">
        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $share_url_enc; ?>" class="share-link__item" target="_blank">
            <span class="share-link__item-icon">
                <?php get_template_part('svg/icon-fb'); ?>
            </span>
            <span class="share-link__item-text">Facebook</span>
        </a>
    </div>
</div>