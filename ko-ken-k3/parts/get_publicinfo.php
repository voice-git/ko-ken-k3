<?php
  $wp_query = new WP_Query();
  $args = array(
  'posts_per_page' => -1,
  'post_type' => 'cpt_public',
  'post_status' => 'publish',
  'orderby' => 'date',
  'order'  => 'DESC',
  'meta_key' => 'public-category',
  'meta_value' => $option,
  );
  $wp_query->query($args);
?>
<?php if($wp_query->have_posts()): ?>
  <ul class="pdf-list">
    <?php while($wp_query->have_posts()) : $wp_query->the_post();?>
      <?php
      // ACFで設定したカスタムフィールドの値を取得します
        $acf_title = get_field('public-title');
        $acf_pdf = get_field('public-pdf');
      ?>
      <li class="pdf-item bold"><a href="<?php echo $acf_pdf;?>" target="_blank"><?php echo $acf_title;?></a></li>
    <?php endwhile;?>
  </ul>
<?php else:?>
<?php endif; ?>
<?php wp_reset_postdata();?>
