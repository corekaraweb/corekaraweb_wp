<?php

// カスタム投稿「works」のアーカイブページのメタディスクリプションを設定
add_filter('ssp_output_description', 'my_custom_meta_description');
function my_custom_meta_description($description)
{
  if (is_post_type_archive('works')) {
    $description = 'WordPress・SEOの専門家「コレカラウェブ」の制作実績ページです。WordPressのテーマ制作やカスタマイズ、Webライティングなどの実績をご紹介します。';
  }
  return $description;
}

// アイキャッチ画像を利用できるようにする
add_theme_support('post-thumbnails');

// カスタムHTMLブロックでショートコード実行
add_filter('widget_text', 'do_shortcode');

// body タグの class 属性に自ページと親ページのスラッグを追加
// https://webdesign.gluttons.cloud/body%E3%82%BF%E3%82%B0%E3%81%AB%E8%87%AA%E3%83%9A%E3%83%BC%E3%82%B8%E3%81%A8%E8%A6%AA%E3%83%9A%E3%83%BC%E3%82%B8%E3%81%AE%E3%82%B9%E3%83%A9%E3%83%83%E3%82%B0%E3%82%92%E8%BF%BD%E5%8A%A0%E3%81%97/
function pagename_class($classes = '')
{
  if (is_page()) {
    $page = get_post(get_the_ID());
    $classes[] = 'page-' . $page->post_name;
    if ($page->post_parent) {
      $classes[] = get_page_uri($page->post_parent) . '-child';
    }
  }
  return $classes;
}
add_filter('body_class', 'pagename_class');

// トップページURLを取得するショートコード
// https://analyzegear.co.jp/blog/1567
function sc_home_url($atts)
{
  return home_url();
}
add_shortcode('home_url', 'sc_home_url');

// テンプレートディレクトリURLを取得するショートコード
function sc_temp_url()
{
  return get_template_directory_uri();
}
add_shortcode('temp_url', 'sc_temp_url');

// CSS・JSファイル読み込み ========================================================================================================
function add_link_files()
{
  wp_enqueue_style('reset-style', get_stylesheet_directory_uri() . '/css/reset.css', array(), filemtime(get_template_directory() . '/css/reset.css'));
  wp_enqueue_style('my-style', get_stylesheet_directory_uri() . '/sass/style.css', array(), filemtime(get_template_directory() . '/sass/style.css'));
  // wp_enqueue_style('my-style-wp', get_stylesheet_directory_uri() . '/css/style-wp.css', array(), filemtime(get_template_directory() . '/css/style-wp.css'));
  // wp_enqueue_script('js-yuubinbangou', 'https://yubinbango.github.io/yubinbango/yubinbango.js', array(), '1.0.0', true);
  wp_enqueue_script('my-script', get_template_directory_uri() . '/js/script.js', array(), filemtime(get_template_directory() . '/js/script.js'), true);
  if (is_user_logged_in()) {
    // wp_enqueue_style('css-login', get_stylesheet_directory_uri() . '/css/login.css', array(), filemtime(get_template_directory() . '/css/login.css'));
  }
}
add_action('wp_enqueue_scripts', 'add_link_files');

// WordPress管理画面のカスタム投稿タイプ一覧：●●●のテーブルヘッダーに新しい列を追加 =========================================
// https://irodori-design-web.com/blog/blog-711/
function add_featured_image_column_to_custom_posts($columns)
{
  $columns['featured_image'] = __('アイキャッチ画像');
  return $columns;
}
add_filter('manage_works_posts_columns', 'add_featured_image_column_to_custom_posts');

// 各投稿記事にアイキャッチ画像を表示する
// https://irodori-design-web.com/blog/blog-711/
function show_featured_image_column_in_custom_posts($column_name, $post_id)
{
  if ('featured_image' === $column_name) {
    $post_featured_image = get_the_post_thumbnail($post_id, 'medium');
    if ($post_featured_image) {
      echo $post_featured_image;
    }
  }
}
add_action('manage_works_posts_custom_column', 'show_featured_image_column_in_custom_posts', 10, 2);
add_filter('gallery_rewrite_rules', '__return_empty_array');

/**
 * LD+JSON形式の構造化データを<head>内に出力する
 */
function add_structured_data()
{
  // サイト運営者の情報
  // ★要修正: ご自身のサイト運営組織名、または個人名に変更してください。
  $publisher_data = [
    '@type' => 'Organization',
    'name' => 'コレカラウェブ',
    'logo' => [
      '@type' => 'ImageObject',
      // ★要修正: サイトのロゴ画像のURLを指定してください。
      'url' => 'https://corekara-web.net/apple-touch-icon.png',
    ],
  ];

  if (is_front_page() || is_home() || is_category() || is_post_type_archive()) {
    // トップページ・カテゴリ・カスタム投稿タイプアーカイブページの構造化データ (WebSite)
    $json = [
      '@context' => 'https://schema.org',
      '@type' => 'WebSite',
      'url' => home_url('/'),
      'name' => get_bloginfo('name'),
      'description' => get_bloginfo('description'),
      'publisher' => $publisher_data,
      'sameAs' => [
        'https://x.com/corekaraweb',
        'https://www.facebook.com/corekaraweb'
      ]
    ];
  } elseif (is_singular()) {
    // 投稿ページ・固定ページの構造化データ (Article)
    global $post;
    $post_content = $post->post_content;
    $excerpt = get_the_excerpt();
    if (empty($excerpt)) {
      $excerpt = wp_strip_all_tags(strip_shortcodes($post_content));
      $excerpt = wp_trim_words($excerpt, 110, '...');
    }

    $json = [
      '@context' => 'https://schema.org',
      '@type' => 'Article',
      'mainEntityOfPage' => [
        '@type' => 'WebPage',
        '@id' => get_permalink(),
      ],
      'headline' => get_the_title(),
      'image' => [
        '@type' => 'ImageObject',
        // アイキャッチ画像があればそのURLを、なければロゴ画像を指定
        'url' => has_post_thumbnail() ? get_the_post_thumbnail_url($post->ID, 'full') : $publisher_data['logo']['url'],
      ],
      'datePublished' => get_the_date('c'),
      'dateModified' => get_the_modified_date('c'),
      'author' => [
        '@type' => 'Person',
        // ★要修正: 記事の著者名に変更してください。
        'name' => get_the_author(),
      ],
      'publisher' => $publisher_data,
      'description' => $excerpt,
    ];
  } else {
    // その他のページでは出力しない
    return;
  }

  // 構造化データをJSON-LD形式で出力
  echo '<script type="application/ld+json">' . json_encode($json, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . '</script>' . "\n";
}
add_action('wp_head', 'add_structured_data', 10);
