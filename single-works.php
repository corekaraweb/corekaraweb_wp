<?php get_header(); ?>
<main>
  <div class="main-inner">
    <div class="main-fv" id="content">
      <div class="panel panel-single panel-single-works">
        <ul class="bread-navi">
          <li><a href="<?php echo home_url(); ?>/">Home</a></li>
          <li><a href="<?php echo home_url(); ?>/works/">制作実績</a></li>
          <li><?php the_title(); ?></li>
        </ul>
        <?php if (!post_password_required($post->ID)) :  ?>
          <h2><?php the_title(); ?></h2>
          <div class="post">
            <?php if (has_post_thumbnail()) : ?>
              <div class="post-thumbnail">
                <?php if (get_field('url')) : ?>
                  <a href="<?php echo get_field('url'); ?>" target="_blank" rel="noopener noreferrer">
                    <?php the_post_thumbnail('full', array('class' => 'post-thumbnail-img')); ?>
                  </a>
                <?php else: ?>
                  <?php the_post_thumbnail('full', array('class' => 'post-thumbnail-img')); ?>
                <?php endif; ?>
              </div>
            <?php endif; ?>
            <div class="txt-box">
              <?php if (get_field('url')) : ?>
                <div class="work-url">
                  <a href="<?php echo get_field('url'); ?>" target="_blank" rel="noopener noreferrer">
                    <i class="fa-solid fa-link"></i> サイトを見る
                  </a>
                </div>
              <?php endif; ?>
              <div class="txt-box">
                <h3>制作分野</h3>
                <?php
                $work_type = get_the_terms(get_the_ID(), 'work-type');
                echo '<ul class="tags">';
                if ($work_type && !is_wp_error($work_type)) {
                  foreach ($work_type as $work_type) {
                    echo '<li class="work-type tag ' . $work_type->slug . '"><i class="fa-solid fa-square-check"></i> '  . $work_type->name . '</li>';
                  }
                }
                ?>
                </ul>
                <h3>担当範囲</h3>
                <ul class="tags">
                  <?php
                  $work_job = get_the_terms(get_the_ID(), 'work-job');
                  if ($work_job && !is_wp_error($work_job)) {
                    foreach ($work_job as $work_job) {
                      echo '<li class="work-job tag ' . $work_job->slug . '"><i class="fa-solid fa-gear"></i> '  . $work_job->name . '</li>';
                    }
                  }
                  ?>
                </ul>
                <h3>制作概要</h3>
                <p><?php echo get_field('outline'); ?></p>
                <h3>工夫したところ</h3>
                <p><?php echo get_field('kuhuu'); ?></p>
                <h3>制作期間</h3>
                <p><?php echo get_field('period'); ?></p>
                <h3>使用技術</h3>
                <ul class="tags">
                  <?php
                  $work_skills = get_the_terms(get_the_ID(), 'work-skills');
                  if ($work_skills && !is_wp_error($work_skills)) {
                    foreach ($work_skills as $work_skill) {
                      echo '<li class="work-skill tag ' . $work_skill->slug . '"><i class="fa-solid fa-hashtag"></i> '  . $work_skill->name . '</li>';
                    }
                  }
                  ?>
                </ul>
              </div>
            </div>
          </div>
          <div class="news-item-meta">
            <span class="news-item-date"><i class="fa-regular fa-calendar"></i> <?php echo get_the_date('Y/m/d'); ?></span>
          </div>
        <?php else:  ?>
          <?php echo get_the_password_form(); ?>
        <?php endif;  ?>
      </div>
    </div>
  </div>
  <a id="totop" href="#">▲トップ</a>
</main>
<?php get_footer(); ?>