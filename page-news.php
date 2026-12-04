<?php get_header(); ?>
<main>
  <div class="main-inner">
    <div class="main-fv" id="content">
      <div class="panel panel-news">
        <ul class="bread-navi">
          <li><a href="/">Home</a></li>
          <li>お知らせ</li>
        </ul>
        <h2>お知らせ</h2>
        <div class="news-box">
          <?php
          $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
          $args = array(
            'post_type' => 'post',
            'posts_per_page' => 10,
            'paged' => $paged,
          );
          $query = new WP_Query($args);
          if ($query->have_posts()) : while ($query->have_posts()) : $query->the_post(); ?>
              <div class="news-item">
                <div class="news-item-img">
                  <?php if (has_post_thumbnail()) : ?>
                    <?php the_post_thumbnail('full', array('class' => 'news-item-img-img')); ?>
                  <?php else : ?>
                    <img src="<?php echo get_template_directory_uri(); ?>/img/ogp.jpg" alt="OGP画像" />
                  <?php endif; ?>
                </div>
                <div class="news-item-txt">
                  <h3 class="news-item-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                  <div class="news-item-meta">
                    <span class="news-item-date"><i class="fa-regular fa-calendar"></i> <?php echo get_the_date('Y/m/d'); ?></span>
                    <span class="news-item-category">
                      <?php
                      $categories = get_the_category();
                      if ($categories) {
                        echo '<ul class="post-categories">';
                        foreach ($categories as $category) {
                          echo '<li><a href="' . get_category_link($category->term_id) . '" rel="category tag"><i class="fa-solid fa-folder"></i> ' . $category->name . '</a></li>';
                        }
                        echo '</ul>';
                      }
                      ?>
                    </span>
                    <span class="news-item-tag">

                      <?php
                      $posttags = get_the_tags();
                      if ($posttags) {
                        echo '<ul class="post-tags">';
                        foreach ($posttags as $tag) {
                          echo '<li><a href="' . get_tag_link($tag->term_id) . '" rel="tag"><i class="fa-solid fa-tag"></i> ' . $tag->name . '</a></li>';
                        }
                        echo '</ul>';
                      }
                      ?></span>
                  </div>
                  <div class="txt-box">
                    <p class="news-item-content"><?php the_excerpt(); ?></p>
                    <p class="news-item-next"><a href="<?php the_permalink(); ?>">》続きを読む</a></p>
                  </div>
                </div>
              </div>
          <?php endwhile;
          endif; ?>
          <?php if (function_exists('wp_pagenavi')) : ?>
            <div class="pagination">
              <?php wp_pagenavi(array('query' => $query)); ?>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
  <a id="totop" href="#">▲トップ</a>
</main>
<?php get_footer(); ?>