<?php get_header(); ?>
<main>
  <div class="main-inner">
    <div class="main-fv" id="content">
      <div class="panel panel-works">
        <ul class="bread-navi">
          <li><a href="<?php echo home_url(); ?>/">Home</a></li>
          <li>制作実績</li>
        </ul>
        <h2>制作実績</h2>
        <div class="works-list">
          <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
              <a href="<?php the_permalink(); ?>" class="work">
                <div class="work-inner">
                  <div class="work-img">
                    <?php if (has_post_thumbnail()) : ?>
                      <?php the_post_thumbnail('full', array('class' => 'work-img-img')); ?>
                    <?php else : ?>
                      <img src="<?php echo get_template_directory_uri(); ?>/img/ogp.jpg" alt="OGP画像" />
                    <?php endif; ?>
                  </div>
                  <div class="work-txt">
                    <h3><?php the_title(); ?></h3>
                    <div class="outline">
                      <?php echo get_field('outline'); ?>
                    </div>
                    <div class="work-info-detail">
                      <div class="inner">
                        <h4>【制作分野】</h4>
                        <ul>
                          <?php
                          $work_type = get_the_terms(get_the_ID(), 'work-type');
                          echo '<ul class="work-info-tags">';
                          if ($work_type && !is_wp_error($work_type)) {
                            foreach ($work_type as $work_type) {
                              echo '<li class="work-type tag ' . $work_type->slug . '"><i class="fa-solid fa-square-check"></i> '  . $work_type->name . '</li>';
                            }
                          }
                          ?>
                      </div>
                      <div class="inner">
                        <h4>【担当範囲】</h4>
                        <ul>
                          <?php
                          $work_job = get_the_terms(get_the_ID(), 'work-job');
                          if ($work_job && !is_wp_error($work_job)) {
                            foreach ($work_job as $work_job) {
                              echo '<li class="work-job tag ' . $work_job->slug . '"><i class="fa-solid fa-gear"></i> '  . $work_job->name . '</li>';
                            }
                          }
                          ?>
                      </div>
                      <div class="inner">
                        <h4>【使用技術】</h4>
                        <ul>
                          <?php
                          $work_skills = get_the_terms(get_the_ID(), 'work-skills');
                          if ($work_skills && !is_wp_error($work_skills)) {
                            foreach ($work_skills as $work_skill) {
                              echo '<li class="work-skill tag ' . $work_skill->slug . '"><i class="fa-solid fa-hashtag"></i> '  . $work_skill->name . '</li>';
                            }
                          }
                          echo '</ul>';
                          ?>
                      </div>
                    </div>
                  </div>
                </div>
              </a>



              <a href="<?php the_permalink(); ?>" class="work">
                <div class="work-inner">
                  <div class="work-img">
                    <?php if (has_post_thumbnail()) : ?>
                      <?php the_post_thumbnail('full', array('class' => 'work-img-img')); ?>
                    <?php else : ?>
                      <img src="<?php echo get_template_directory_uri(); ?>/img/ogp.jpg" alt="OGP画像" />
                    <?php endif; ?>
                  </div>
                  <div class="work-txt">
                    <h3><?php the_title(); ?></h3>
                    <div class="outline">
                      <?php echo get_field('outline'); ?>
                    </div>
                    <div class="work-info-detail">
                      <div class="inner">
                        <h4>【制作分野】</h4>
                        <ul>
                          <?php
                          $work_type = get_the_terms(get_the_ID(), 'work-type');
                          echo '<ul class="work-info-tags">';
                          if ($work_type && !is_wp_error($work_type)) {
                            foreach ($work_type as $work_type) {
                              echo '<li class="work-type tag ' . $work_type->slug . '"><i class="fa-solid fa-square-check"></i> '  . $work_type->name . '</li>';
                            }
                          }
                          ?>
                      </div>
                      <div class="inner">
                        <h4>【担当範囲】</h4>
                        <ul>
                          <?php
                          $work_job = get_the_terms(get_the_ID(), 'work-job');
                          if ($work_job && !is_wp_error($work_job)) {
                            foreach ($work_job as $work_job) {
                              echo '<li class="work-job tag ' . $work_job->slug . '"><i class="fa-solid fa-gear"></i> '  . $work_job->name . '</li>';
                            }
                          }
                          ?>
                      </div>
                      <div class="inner">
                        <h4>【使用技術】</h4>
                        <ul>
                          <?php
                          $work_skills = get_the_terms(get_the_ID(), 'work-skills');
                          if ($work_skills && !is_wp_error($work_skills)) {
                            foreach ($work_skills as $work_skill) {
                              echo '<li class="work-skill tag ' . $work_skill->slug . '"><i class="fa-solid fa-hashtag"></i> '  . $work_skill->name . '</li>';
                            }
                          }
                          echo '</ul>';
                          ?>
                      </div>
                    </div>
                  </div>
                </div>
              </a>



              <a href="<?php the_permalink(); ?>" class="work">
                <div class="work-inner">
                  <div class="work-img">
                    <?php if (has_post_thumbnail()) : ?>
                      <?php the_post_thumbnail('full', array('class' => 'work-img-img')); ?>
                    <?php else : ?>
                      <img src="<?php echo get_template_directory_uri(); ?>/img/ogp.jpg" alt="OGP画像" />
                    <?php endif; ?>
                  </div>
                  <div class="work-txt">
                    <h3><?php the_title(); ?></h3>
                    <div class="outline">
                      <?php echo get_field('outline'); ?>
                    </div>
                    <div class="work-info-detail">
                      <div class="inner">
                        <h4>【制作分野】</h4>
                        <ul>
                          <?php
                          $work_type = get_the_terms(get_the_ID(), 'work-type');
                          echo '<ul class="work-info-tags">';
                          if ($work_type && !is_wp_error($work_type)) {
                            foreach ($work_type as $work_type) {
                              echo '<li class="work-type tag ' . $work_type->slug . '"><i class="fa-solid fa-square-check"></i> '  . $work_type->name . '</li>';
                            }
                          }
                          ?>
                      </div>
                      <div class="inner">
                        <h4>【担当範囲】</h4>
                        <ul>
                          <?php
                          $work_job = get_the_terms(get_the_ID(), 'work-job');
                          if ($work_job && !is_wp_error($work_job)) {
                            foreach ($work_job as $work_job) {
                              echo '<li class="work-job tag ' . $work_job->slug . '"><i class="fa-solid fa-gear"></i> '  . $work_job->name . '</li>';
                            }
                          }
                          ?>
                      </div>
                      <div class="inner">
                        <h4>【使用技術】</h4>
                        <ul>
                          <?php
                          $work_skills = get_the_terms(get_the_ID(), 'work-skills');
                          if ($work_skills && !is_wp_error($work_skills)) {
                            foreach ($work_skills as $work_skill) {
                              echo '<li class="work-skill tag ' . $work_skill->slug . '"><i class="fa-solid fa-hashtag"></i> '  . $work_skill->name . '</li>';
                            }
                          }
                          echo '</ul>';
                          ?>
                      </div>
                    </div>
                  </div>
                </div>
              </a>
          <?php endwhile;
          endif; ?>
        </div>
      </div>
    </div>
    <a id="totop" href="#">▲トップ</a>
</main>
<?php get_footer(); ?>