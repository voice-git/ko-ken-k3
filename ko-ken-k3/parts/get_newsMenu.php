<?php
  $args = array(
    'orderby'       => 'id', 
    'order'         => 'ASC',
    'hide_empty'    => false, 
  );
  $taxonomy_terms = get_terms('news_category', $args); 
  if(!empty($taxonomy_terms)&&!is_wp_error($taxonomy_terms)):
?>
  <?php foreach($taxonomy_terms as $taxonomy_term): // foreach ループの開始?>
    <li class="cat-item bold"><a href="<?php echo get_term_link($taxonomy_term); ?>#news_link"<?php if($taxonomy_term->slug === $term){ echo ' class="current"'; } ?>><?php echo $taxonomy_term->name; ?></a></li>
  <?php endforeach;?>
<?php
  endif;
?>