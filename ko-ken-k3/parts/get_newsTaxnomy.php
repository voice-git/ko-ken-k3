<?php
  $paged = get_query_var('paged') ? get_query_var('paged') : 1;
  $args = array(
  'posts_per_page' => 12,
  'post_type' => 'news',
  'post_status' => 'publish',
  'orderby' => 'date',
  'order'  => 'DESC',
  'paged' => $paged,
  'tax_query' => array(
    array(
      'taxonomy' => 'news_category',
      'field' => 'slug',
      'terms' => $term ,
      ),
    ),
  );
  $wp_query = new WP_Query();
  $wp_query->query($args);
?>

<?php if($wp_query->have_posts()): ?>
  <ul class="news-list news-flex">
    <?php while($wp_query->have_posts()) : $wp_query->the_post();?>
      <li class="news-item">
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
                  $terms2 = get_the_terms($post->ID, 'news_category');

                  // タームが存在し、エラーがないことを確認
                  if (!is_wp_error($terms2) && !empty($terms2)): ?>
                      <div class="news-categories">
                          <?php foreach ($terms2 as $terms): // 取得した各タームに対してループ処理 ?>
                              <p class="news-category bold news-category-<?php echo esc_attr($terms->slug); ?>">
                                  <?php echo esc_html($terms->name); ?>
                              </p>
                          <?php endforeach; ?>
                      </div>
                  <?php endif; ?>
                  <h3 class="news-title bold"><?php the_title(); ?></h3>
                </div>
                <p class="news-date bold"><span class="date"><?php echo get_the_date('Y.m.d'); ?></span></p>
              </div>
            </div>
          </a>
      </li>
    <?php endwhile;?>
  </ul>
<?php else:?>
  <p>現在、<?php single_term_title(); ?>の新着情報はございません。</p>
<?php endif; ?>
<?php 
  if(function_exists('wp_pagenavi')):
    wp_pagenavi(array('query'=>$wp_query));
  endif;
?>
<?php wp_reset_postdata();?>
