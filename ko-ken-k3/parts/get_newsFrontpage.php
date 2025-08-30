<ul class="tab">
  <li><a href="#all-content">ALL</a></li>
  <li><a href="#info-content">お知らせ</a></li>
  <li><a href="#event-content">イベント</a></li>
  <li><a href="#media-content">メディア情報</a></li>
  <li><a href="#admission-content">入試情報</a></li>
  <li><a href="#study-content">研究</a></li>
  <li><a href="#regional-content">地域連携</a></li>
</ul>

<div class="tabs">
  <div class="area" id="all-content">
  <?php
    $args = array(
    'posts_per_page' => 4,
    'post_type' => 'news',
    'post_status' => 'publish',
    'orderby' => 'date',
    'order'  => 'DESC',
    );
    $wp_query = new WP_Query();
    $wp_query->query($args);
    ?>

    <?php if($wp_query->have_posts()): ?>
    <ul class="news-list news-slider">
      <?php while($wp_query->have_posts()) : $wp_query->the_post();?>
        <li>
          <a href="<?php echo get_permalink(); ?>">
            <div class="news-item">
              <div class="news-top">
                <div class="thumbnail">
                  <?php if($acf_thumbnail = get_field('news-thumbnail')):?>
                    <img src="<?php echo $acf_thumbnail;?>" alt="">
                  <?php else:?>
                    <img src="<?php echo site_url();?>/img/common/image-default.jpg" alt="">
                  <?php endif;?>
                </div>
              </div>
              <div class="news-bottom">
                <div class="news-info">
                  <?php 
                  // 現在の投稿に割り当てられた 'news_category' の全てのタームを取得
                  $terms = get_the_terms($post->ID, 'news_category');

                  // タームが存在し、エラーがないことを確認
                  if (!is_wp_error($terms) && !empty($terms)): ?>
                      <div class="news-categories">
                          <?php foreach ($terms as $term): // 取得した各タームに対してループ処理 ?>
                              <p class="news-category bold news-category-<?php echo esc_attr($term->slug); ?>">
                                  <?php echo esc_html($term->name); ?>
                              </p>
                          <?php endforeach; ?>
                      </div>
                  <?php endif; ?>
                  <h3 class="news-title"><?php the_title(); ?></h3>
                </div>
                <p class="news-date bold"><span class="date"><?php echo get_the_date('Y.m.d'); ?></span></p>
              </div>
            </div>
          </a>
        </li>
      <?php endwhile;?>
    </ul>
    <?php else:?>
    <?php endif; ?>
    <?php wp_reset_postdata();?>
    <div class="link">
      <a class="link-news" href="/news">全ての一覧を見る</a>
    </div>
  </div>

  <div class="area" id="info-content">
  <?php
    $args = array(
    'posts_per_page' => 4,
    'post_type' => 'news',
    'post_status' => 'publish',
    'orderby' => 'date',
    'order'  => 'DESC',
    'tax_query' => array(
      array(
        'taxonomy' => 'news_category',
        'field' => 'slug',
        'terms' => 'info' ,
        ),
      ),
    );
    $wp_query = new WP_Query();
    $wp_query->query($args);
    ?>

    <?php if($wp_query->have_posts()): ?>
    <ul class="news-list news-slider">
      <?php while($wp_query->have_posts()) : $wp_query->the_post();?>
        <li>
          <a href="<?php echo get_permalink(); ?>">
            <div class="news-item">
              <div class="news-top">
                <div class="thumbnail">
                  <?php if($acf_thumbnail = get_field('news-thumbnail')):?>
                    <img src="<?php echo $acf_thumbnail;?>" alt="">
                  <?php else:?>
                    <img src="<?php echo site_url();?>/img/common/image-default.jpg" alt="">
                  <?php endif;?>
                </div>
              </div>
              <div class="news-bottom">
                <div class="news-info">
                <?php 
                  // 現在の投稿に割り当てられた 'news_category' の全てのタームを取得
                  $terms = get_the_terms($post->ID, 'news_category');

                  // タームが存在し、エラーがないことを確認
                  if (!is_wp_error($terms) && !empty($terms)): ?>
                      <div class="news-categories">
                          <?php foreach ($terms as $term): // 取得した各タームに対してループ処理 ?>
                              <p class="news-category bold news-category-<?php echo esc_attr($term->slug); ?>">
                                  <?php echo esc_html($term->name); ?>
                              </p>
                          <?php endforeach; ?>
                      </div>
                  <?php endif; ?>
                  <h3 class="news-title"><?php the_title(); ?></h3>
                </div>
                <p class="news-date bold"><span class="date"><?php echo get_the_date('Y.m.d'); ?></span></p>
              </div>
            </div>
          </a>
        </li>
      <?php endwhile;?>
    </ul>
    <?php else:?>
    <?php endif; ?>
    <?php wp_reset_postdata();?>
    <div class="link">
      <a class="link-news" href="/news/info">お知らせの一覧を見る</a>
    </div>
  </div>

  <div class="area" id="event-content">
  <?php
    $args = array(
    'posts_per_page' => 4,
    'post_type' => 'news',
    'post_status' => 'publish',
    'orderby' => 'date',
    'order'  => 'DESC',
    'tax_query' => array(
      array(
        'taxonomy' => 'news_category',
        'field' => 'slug',
        'terms' => 'event' ,
        ),
      ),
    );
    $wp_query = new WP_Query();
    $wp_query->query($args);
    ?>

    <?php if($wp_query->have_posts()): ?>
    <ul class="news-list news-slider">
      <?php while($wp_query->have_posts()) : $wp_query->the_post();?>
        <li>
          <a href="<?php echo get_permalink(); ?>">
            <div class="news-item">
              <div class="news-top">
                <div class="thumbnail">
                  <?php if($acf_thumbnail = get_field('news-thumbnail')):?>
                    <img src="<?php echo $acf_thumbnail;?>" alt="">
                  <?php else:?>
                    <img src="<?php echo site_url();?>/img/common/image-default.jpg" alt="">
                  <?php endif;?>
                </div>
              </div>
              <div class="news-bottom">
                <div class="news-info">
                <?php 
                  // 現在の投稿に割り当てられた 'news_category' の全てのタームを取得
                  $terms = get_the_terms($post->ID, 'news_category');

                  // タームが存在し、エラーがないことを確認
                  if (!is_wp_error($terms) && !empty($terms)): ?>
                      <div class="news-categories">
                          <?php foreach ($terms as $term): // 取得した各タームに対してループ処理 ?>
                              <p class="news-category bold news-category-<?php echo esc_attr($term->slug); ?>">
                                  <?php echo esc_html($term->name); ?>
                              </p>
                          <?php endforeach; ?>
                      </div>
                  <?php endif; ?>
                  <h3 class="news-title"><?php the_title(); ?></h3>
                </div>
                <p class="news-date bold"><span class="date"><?php echo get_the_date('Y.m.d'); ?></span></p>
              </div>
            </div>
          </a>
        </li>
      <?php endwhile;?>
    </ul>
    <?php else:?>
    <?php endif; ?>
    <?php wp_reset_postdata();?>
    <div class="link">
      <a class="link-news" href="/news/event">イベントの一覧を見る</a>
    </div>
  </div>

  <div class="area" id="media-content">
  <?php
    $args = array(
    'posts_per_page' => 4,
    'post_type' => 'news',
    'post_status' => 'publish',
    'orderby' => 'date',
    'order'  => 'DESC',
    'tax_query' => array(
      array(
        'taxonomy' => 'news_category',
        'field' => 'slug',
        'terms' => 'media' ,
        ),
      ),
    );
    $wp_query = new WP_Query();
    $wp_query->query($args);
    ?>

    <?php if($wp_query->have_posts()): ?>
    <ul class="news-list news-slider">
      <?php while($wp_query->have_posts()) : $wp_query->the_post();?>
        <li>
          <a href="<?php echo get_permalink(); ?>">
            <div class="news-item">
              <div class="news-top">
                <div class="thumbnail">
                  <?php if($acf_thumbnail = get_field('news-thumbnail')):?>
                    <img src="<?php echo $acf_thumbnail;?>" alt="">
                  <?php else:?>
                    <img src="<?php echo site_url();?>/img/common/image-default.jpg" alt="">
                  <?php endif;?>
                </div>
              </div>
              <div class="news-bottom">
                <div class="news-info">
                  <?php 
                  // 現在の投稿に割り当てられた 'news_category' の全てのタームを取得
                  $terms = get_the_terms($post->ID, 'news_category');

                  // タームが存在し、エラーがないことを確認
                  if (!is_wp_error($terms) && !empty($terms)): ?>
                      <div class="news-categories">
                          <?php foreach ($terms as $term): // 取得した各タームに対してループ処理 ?>
                              <p class="news-category bold news-category-<?php echo esc_attr($term->slug); ?>">
                                  <?php echo esc_html($term->name); ?>
                              </p>
                          <?php endforeach; ?>
                      </div>
                  <?php endif; ?>
                  <h3 class="news-title"><?php the_title(); ?></h3>
                </div>
                <p class="news-date bold"><span class="date"><?php echo get_the_date('Y.m.d'); ?></span></p>
              </div>
            </div>
          </a>
        </li>
      <?php endwhile;?>
    </ul>
    <?php else:?>
    <?php endif; ?>
    <?php wp_reset_postdata();?>
    <div class="link">
      <a class="link-news" href="/news/media">メディア情報の一覧を見る</a>
    </div>
  </div>
  
  <div class="area" id="admission-content">
  <?php
    $args = array(
    'posts_per_page' => 4,
    'post_type' => 'news',
    'post_status' => 'publish',
    'orderby' => 'date',
    'order'  => 'DESC',
    'tax_query' => array(
      array(
        'taxonomy' => 'news_category',
        'field' => 'slug',
        'terms' => 'admission' ,
        ),
      ),
    );
    $wp_query = new WP_Query();
    $wp_query->query($args);
    ?>

    <?php if($wp_query->have_posts()): ?>
    <ul class="news-list news-slider">
      <?php while($wp_query->have_posts()) : $wp_query->the_post();?>
        <li>
          <a href="<?php echo get_permalink(); ?>">
            <div class="news-item">
              <div class="news-top">
                <div class="thumbnail">
                  <?php if($acf_thumbnail = get_field('news-thumbnail')):?>
                    <img src="<?php echo $acf_thumbnail;?>" alt="">
                  <?php else:?>
                    <img src="<?php echo site_url();?>/img/common/image-default.jpg" alt="">
                  <?php endif;?>
                </div>
              </div>
              <div class="news-bottom">
                <div class="news-info">
                <?php 
                  // 現在の投稿に割り当てられた 'news_category' の全てのタームを取得
                  $terms = get_the_terms($post->ID, 'news_category');

                  // タームが存在し、エラーがないことを確認
                  if (!is_wp_error($terms) && !empty($terms)): ?>
                      <div class="news-categories">
                          <?php foreach ($terms as $term): // 取得した各タームに対してループ処理 ?>
                              <p class="news-category bold news-category-<?php echo esc_attr($term->slug); ?>">
                                  <?php echo esc_html($term->name); ?>
                              </p>
                          <?php endforeach; ?>
                      </div>
                  <?php endif; ?>
                  <h3 class="news-title"><?php the_title(); ?></h3>
                </div>
                <p class="news-date bold"><span class="date"><?php echo get_the_date('Y.m.d'); ?></span></p>
              </div>
            </div>
          </a>
        </li>
      <?php endwhile;?>
    </ul>
    <?php else:?>
    <?php endif; ?>
    <?php wp_reset_postdata();?>
    <div class="link">
      <a class="link-news" href="/news/admission">入試情報の一覧を見る</a>
    </div>
  </div>


  <div class="area" id="study-content">
  <?php
    $args = array(
    'posts_per_page' => 4,
    'post_type' => 'news',
    'post_status' => 'publish',
    'orderby' => 'date',
    'order'  => 'DESC',
    'tax_query' => array(
      array(
        'taxonomy' => 'news_category',
        'field' => 'slug',
        'terms' => 'study' ,
        ),
      ),
    );
    $wp_query = new WP_Query();
    $wp_query->query($args);
    ?>

    <?php if($wp_query->have_posts()): ?>
    <ul class="news-list news-slider">
      <?php while($wp_query->have_posts()) : $wp_query->the_post();?>
        <li>
          <a href="<?php echo get_permalink(); ?>">
            <div class="news-item">
              <div class="news-top">
                <div class="thumbnail">
                  <?php if($acf_thumbnail = get_field('news-thumbnail')):?>
                    <img src="<?php echo $acf_thumbnail;?>" alt="">
                  <?php else:?>
                    <img src="<?php echo site_url();?>/img/common/image-default.jpg" alt="">
                  <?php endif;?>
                </div>
              </div>
              <div class="news-bottom">
                <div class="news-info">
                <?php 
                  // 現在の投稿に割り当てられた 'news_category' の全てのタームを取得
                  $terms = get_the_terms($post->ID, 'news_category');

                  // タームが存在し、エラーがないことを確認
                  if (!is_wp_error($terms) && !empty($terms)): ?>
                      <div class="news-categories">
                          <?php foreach ($terms as $term): // 取得した各タームに対してループ処理 ?>
                              <p class="news-category bold news-category-<?php echo esc_attr($term->slug); ?>">
                                  <?php echo esc_html($term->name); ?>
                              </p>
                          <?php endforeach; ?>
                      </div>
                  <?php endif; ?>
                  <h3 class="news-title"><?php the_title(); ?></h3>
                </div>
                <p class="news-date bold"><span class="date"><?php echo get_the_date('Y.m.d'); ?></span></p>
              </div>
            </div>
          </a>
        </li>
      <?php endwhile;?>
    </ul>
    <?php else:?>
    <?php endif; ?>
    <?php wp_reset_postdata();?>
    <div class="link">
      <a class="link-news" href="/news/study">研究の一覧を見る</a>
    </div>
  </div>


  <div class="area" id="regional-content">
  <?php
    $args = array(
    'posts_per_page' => 4,
    'post_type' => 'news',
    'post_status' => 'publish',
    'orderby' => 'date',
    'order'  => 'DESC',
    'tax_query' => array(
      array(
        'taxonomy' => 'news_category',
        'field' => 'slug',
        'terms' => 'regional' ,
        ),
      ),
    );
    $wp_query = new WP_Query();
    $wp_query->query($args);
    ?>

    <?php if($wp_query->have_posts()): ?>
    <ul class="news-list news-slider">
      <?php while($wp_query->have_posts()) : $wp_query->the_post();?>
        <li>
          <a href="<?php echo get_permalink(); ?>">
            <div class="news-item">
              <div class="news-top">
                <div class="thumbnail">
                  <?php if($acf_thumbnail = get_field('news-thumbnail')):?>
                    <img src="<?php echo $acf_thumbnail;?>" alt="">
                  <?php else:?>
                    <img src="<?php echo site_url();?>/img/common/image-default.jpg" alt="">
                  <?php endif;?>
                </div>
              </div>
              <div class="news-bottom">
                <div class="news-info">
                <?php 
                  // 現在の投稿に割り当てられた 'news_category' の全てのタームを取得
                  $terms = get_the_terms($post->ID, 'news_category');

                  // タームが存在し、エラーがないことを確認
                  if (!is_wp_error($terms) && !empty($terms)): ?>
                      <div class="news-categories">
                          <?php foreach ($terms as $term): // 取得した各タームに対してループ処理 ?>
                              <p class="news-category bold news-category-<?php echo esc_attr($term->slug); ?>">
                                  <?php echo esc_html($term->name); ?>
                              </p>
                          <?php endforeach; ?>
                      </div>
                  <?php endif; ?>
                  <h3 class="news-title"><?php the_title(); ?></h3>
                </div>
                <p class="news-date bold"><span class="date"><?php echo get_the_date('Y.m.d'); ?></span></p>
              </div>
            </div>
          </a>
        </li>
      <?php endwhile;?>
    </ul>
    <?php else:?>
    <?php endif; ?>
    <?php wp_reset_postdata();?>
    <div class="link">
      <a class="link-news" href="/news/regional">地域連携の一覧を見る</a>
    </div>
  </div>
</div>

