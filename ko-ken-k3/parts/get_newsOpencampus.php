
<?php
  $paged = get_query_var('paged') ? get_query_var('paged') : 1;
  $args = array(
  'posts_per_page' => 1,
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
    'meta_query' => array(
      array(
            'key'=>'news-opencumpus',
            'value'=> true,
      ),
    ),
  );
  $wp_query = new WP_Query();
  $wp_query->query($args);
?>

<?php if($wp_query->have_posts()): ?>
  <ul class="news-list">
    <?php while($wp_query->have_posts()) : $wp_query->the_post();?>
      <li class="news-item">
        <a href="<?php echo get_permalink(); ?>">
          <div class="thumbnail">
            <?php if($acf_thumbnail = get_field('news-thumbnail')):?>
              <img src="<?php echo $acf_thumbnail;?>" alt="">
            <?php else:?>
              <img src="<?php echo site_url();?>/img/common/image-default.jpg" alt="">
            <?php endif;?>
          </div>
          <?php $term = get_the_terms($post->ID, 'news_category');?>
          <p class="news-category bold"><?php echo $term[0]->name;?></p>
          <h2 class="news-title bold"><?php the_title(); ?></h2>
        </a>
      </li>
    <?php endwhile;?>
  </ul>
<?php else:?>
<?php endif; ?>

<?php wp_reset_postdata();?>
