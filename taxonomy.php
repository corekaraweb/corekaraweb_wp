<?php get_header(); ?>
<main>
  <div class="main-inner">
    <div class="main-fv" id="content">
      <div class="panel panel-works">
        <ul class="bread-navi">
          <li><a href="<?php echo home_url(); ?>/">Home</a></li>
          <li><a href="<?php echo home_url(); ?>/works/">制作実績</a></li>
          <li><?php single_term_title(); ?></li>
        </ul>
        <h2>制作実績 - <?php single_term_title(); ?></h2>
        <div class="works-list">
          <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
              <?php get_template_part('template/temp', 'works'); ?>
          <?php endwhile;
          endif; ?>
        </div>
      </div>
    </div>
    <a id="totop" href="#">▲トップ</a>
</main>
<?php get_footer(); ?>