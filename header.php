<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
    integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
    crossorigin="anonymous"
    referrerpolicy="no-referrer" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Alfa+Slab+One&family=M+PLUS+Code+Latin:wght@100..700&family=Noto+Sans+JP:wght@100..900&family=Zen+Kaku+Gothic+New&family=Zen+Maru+Gothic&display=swap"
    rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Racing+Sans+One&display=swap" rel="stylesheet">
  <?php wp_head(); ?>
  <script async src="/cgi-bin/lunalys3/analyzer/tracker.js" id="lunalys" data-site="1"></script>
</head>

<body <?php body_class(); ?>>
  <p class="sp-navi-button">
    <span></span>
    <span></span>
    <span></span>
  </p>
  <div class="sp-navi">
    <div class="sp-navi-inner">
      <ul class="sp-navi-list">
        <li><a id="about" href="<?php echo home_url(); ?>/about/">About</a></li>
        <li><a id="service" href="<?php echo home_url(); ?>/service/">Service</a></li>
        <li><a id="works" href="<?php echo home_url(); ?>/works/">Works</a></li>
        <li><a id="contact" href="<?php echo home_url(); ?>/contact/">Contact</a></li>
        <li><a id="news" href="<?php echo home_url(); ?>/news/">News</a></li>
      </ul>
      <div class="social-navi">
        <ul class="social-navi-list">
          <li> <a href="https://x.com/corekaraweb" target="_blank"><i class="fa-brands fa-x-twitter"></i></a>
          </li>
          <li>
            <a href="https://www.instagram.com/corekaraweb/" target="_blank"><i class="fa-brands fa-instagram"></i></a>
          </li>
          <li>
            <a href="https://www.facebook.com/hideki.d.murakami" target="_blank"><i class="fa-brands fa-facebook"></i></a>
          </li>
          <li>
            <a href="https://github.com/corekaraweb" target="_blank"><i class="fa-brands fa-github"></i></a>
          </li>
          <li>
            <a href="https://zenn.dev/corekaraweb" target="_blank"><img src="<?php echo get_template_directory_uri(); ?>/img/logo-only.svg"></a>
          </li>
          <li>
            <a href="https://qiita.com/corekaraweb" target="_blank"><img src="<?php echo get_template_directory_uri(); ?>/img/qiita-white-icon.png"></a>
          </li>
        </ul>
      </div>
    </div>
  </div>
  <div class="container">
    <header>
      <div class="header-logo">
        <a class="header-logo-link" href="<?php echo esc_url(home_url()); ?>">
          <h1 class="header-logo-text">コレカラウェブ</h1>
        </a>
      </div>
      <p class="copy">&copy; らぐち</p>
    </header>