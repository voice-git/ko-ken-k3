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
    <ul class="prefectures-tab">
      <?php $initFlag = false; ?>
      <?php while ($wp_query->have_posts()) : $wp_query->the_post(); ?>
        <?php if (((get_field('event-date1') == $currentYearMonth) || (get_field('event-date2') == $currentYearMonth)) && $initFlag == false): ?>
          <li class="select bold"><?php the_title();?></li>
          <?php $initFlag = true ;?>
        <?php else : ?>
          <li class="bold"><?php the_title();?></li>
        <?php endif; ?>
      <?php endwhile; ?>
    </ul>
  <?php else : ?>
  <?php endif; ?>
  <?php wp_reset_postdata(); ?>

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
        <?php
          $li_class='class="hide"';
          if (((get_field('event-date1') == $currentYearMonth) || (get_field('event-date2') == $currentYearMonth)) && $initFlag == false):
            $li_class = '';
            $initFlag = true;
          endif;
        ?>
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
                    echo '<td ' . $class_name .'>';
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
        <?php if($acf_notes = get_field('event-notes')):?>
          <p class="notes text-right"><?php echo $acf_notes; ?></p>
        <?php endif;?>
        </li>
      <?php endwhile; ?>
    </ul>
  <?php else : ?>
  <?php endif; ?>
  <?php wp_reset_postdata(); ?>

</div>