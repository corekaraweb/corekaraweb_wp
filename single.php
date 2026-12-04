<?php get_header(); ?>
<main>
  <div class="main-inner">
    <div class="main-fv" id="content">
      <div class="panel panel-single">
        <ul class="bread-navi">
          <li><a href="<?php echo home_url(); ?>/">Home</a></li>
          <li><a href="<?php echo home_url(); ?>/news/">News</a></li>
          <li><?php the_title(); ?></li>
        </ul>
        <h2><?php the_title(); ?></h2>
        <div class="post">
          <div class="txt-box">
            <?php the_content(); ?>
          </div>
        </div>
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
                echo '<li><a href="' . get_tag_link($tag->term_id) . '" rel="tag"><i class="fa-solid fa-tag"></i>' . $tag->name . '</a></li>';
              }
              echo '</ul>';
            }
            ?>
          </span>
        </div>
      </div>
    </div>
  </div>
  <a id="totop" href="#">▲トップ</a>
</main>
<?php get_footer(); ?>