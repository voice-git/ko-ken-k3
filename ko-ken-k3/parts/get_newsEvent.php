
<?php
  $args = array(
  'posts_per_page' => 3,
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
    'meta_query' => [
      'relation' => 'OR',
      [
        'key' => 'news-opencumpus',
        'value' => '0',
        'compare' => '='
      ],
      [
        'key' => 'news-opencumpus',
        'compare' => 'NOT EXISTS'
      ]
    ],
  );
  $wp_query = new WP_Query();
  $wp_query->query($args);
?>

<?php if($wp_query->have_posts()): ?>
  <ul class="news-list">
    <?php while($wp_query->have_posts()) : $wp_query->the_post();?>
      <li class="news-item">
        <a href="<?php echo get_permalink(); ?>">
          <p class="news-date bold"><span class="date"><?php echo get_the_date('Y.m.d'); ?></span></p>
          <p class="news-title lead bold"><?php the_title(); ?></h2>
        </a>
      </li>
    <?php endwhile;?>
  </ul>
<?php else:?>
  <p class="text">現在、最新のお知らせはありません。</p>
<?php endif; ?>
  <div class="link">
    <a class="link-news bold" href="/news/event" rel="noopener">一覧を見る</a>
  </div>

<?php wp_reset_postdata();?>
