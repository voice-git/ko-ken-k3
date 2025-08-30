<div class="prefectures">
<?php
// 現在の年月を取得（YYYY-MM形式）
$currentYearMonth = date('Y-m');
?>

  <?php
  $wp_query = new WP_Query();
  $args = array(
    'posts_per_page' => 12,
    'post_type' => 'cpt_event',
    'post_status' => 'publish',
    'orderby' => 'date',
    'order' => 'ASC',
  );
  $wp_query->query($args);
  ?>
  <?php if ($wp_query->have_posts()) : ?>
    <ul class="prefectures-list">
      <?php $initFlag = false; ?>
      <?php while ($wp_query->have_posts()) : $wp_query->the_post(); ?>
        <li <?php echo $li_class;?>>
          <div class="table-wrap">
            <p class="text bold">横スクロールができます</p>
            <?php
            $table = get_field('event-table');
            if (!empty($table)) :
              echo '<table class="prefectures-table">';
              
              if (!empty($table['caption'])) :
                echo '<caption class="bold">' . $table['caption'] . '</caption>';
              endif;

              if (!empty($table['header'])) :
                echo '<thead>';
                echo '<tr>';
                foreach ($table['header'] as $th) :
                  if (!($th === reset($table['header']))):
                    echo '<th>';
                    echo $th['c'];
                    echo '</th>';
                  endif;
                endforeach;
                echo '</tr>';
                echo '</thead>';
              endif;

              echo '<tbody>';
              foreach ($table['body'] as $tr) :
                echo '<tr>';
                $class_name = "";
                foreach ($tr as $td) :
                  if ($td === reset($tr)){
                    $class_name = 'class="' .$td['c'] . '"';
                  }else{
                    echo '<td>';
                    echo $td['c'];
                    echo '</td>';
                  }
                endforeach;
                echo '</tr>';
              endforeach;
              echo '</tbody>';
              echo '</table>';
            endif;
            ?>
          </div>
        </li>
      <?php endwhile; ?>
    </ul>
    <?php if(get_field('event-notes')): ?>
      <p class="cap_text"><?php the_field('event-notes'); ?></p>
    <?php endif; ?>
  <?php else : ?>
  <?php endif; ?>
  <?php wp_reset_postdata(); ?>

</div>