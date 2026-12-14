<?php get_header(); ?>
<main>
  <div class="main-inner">
    <div class="main-fv">
      <div class="panel panel-fv">
        <?php
        $info_query = new WP_Query(array(
          'post_type'           => 'post',
          'posts_per_page'      => 1,
          'ignore_sticky_posts' => true,
          'no_found_rows'       => true,
        ));
        if ($info_query->have_posts()) :
        ?>
          <div class="infobar">
            <div class="infobar-inner">
              <?php while ($info_query->have_posts()) : $info_query->the_post(); ?>
                <p>【最新情報】<a href="<?php the_permalink(); ?>"><?php the_title(); ?>（<?php echo esc_html(get_the_date('Y年n月j日')); ?>）</a></p>
              <?php endwhile; ?>
            </div>
          </div>
        <?php
        endif;
        wp_reset_postdata();
        ?>
        <div class="fade-img-list">
          <div><img src="<?php echo get_template_directory_uri(); ?>/img/fv-pc01.webp" alt="コレカラウェブ" /></div>
          <div><img src="<?php echo get_template_directory_uri(); ?>/img/fv-pc02.webp" alt="コレカラウェブ" /></div>
          <div><img src="<?php echo get_template_directory_uri(); ?>/img/fv-pc03.webp" alt="コレカラウェブ" /></div>
        </div>
        <div class="panel-fv-txt">
          <p class="copy">Boost Your</p>
          <p class="copy">Business with</p>
          <p class="copy">Corekara Web</p>
        </div>
        <div class="fade-progress"><span></span></div>
      </div>
    </div>
  </div>
</main>
<?php get_footer(); ?>