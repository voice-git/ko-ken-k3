<?php
  $wp_query = new WP_Query();
  $args = array(
  'posts_per_page' => 1,
  'post_type' => 'cpt_schedule',
  'post_status' => 'publish',
  'orderby' => 'date',
  );
  $wp_query->query($args);
?>
  <?php if($wp_query->have_posts()): ?>
  <?php while($wp_query->have_posts()) : $wp_query->the_post();?>
    <?php if($acf_image = get_field('schedule-image')):?>
      <img src="<?php echo $acf_image; ?>" alt="オープンキャンパス スケジュール">
    <?php endif;?>
  <?php endwhile;?>
<?php else:?>
<?php endif; ?>
<?php wp_reset_postdata();?>
