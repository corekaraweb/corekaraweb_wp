<?php get_header(); ?>
<main>
  <div class="main-inner">
    <div class="main-fv" id="content">
      <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
          <?php the_content(); ?>
      <?php endwhile;
      endif; ?>
    </div>
  </div>
  <a id="totop" href="#">▲トップ</a>
</main>
<?php get_footer(); ?>