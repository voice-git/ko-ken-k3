<div class="news_wrap">
	<div class="news_left">
		<h3 class="text_category lora">CATEGORY</h3>
		<ul class="tab">
			<li><a class="color_all" href="#all-content">すべて</a></li>
			<li><a class="color_info" href="#info-content">お知らせ</a></li>
			<li><a class="color_event" href="#event-content">イベント</a></li>
			<li><a class="color_media" href="#media-content">メディア情報</a></li>
			<li><a class="color_admission" href="#admission-content">入試情報</a></li>
			<li><a class="color_study" href="#study-content">研究</a></li>
<!-- 			<li><a class="color_collabo" href="#collabo-content">共同研究</a></li> -->
			<li><a class="color_regional" href="#regional-content">地域連携</a></li>
		</ul>
	</div>
	<div class="news_right">
		<div class="tabs">
		  <div class="area" id="all-content">
		  <?php
		    $args = array(
		    'posts_per_page' => 10,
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
		                <p class="news-date bold"><span class="date lora"><?php echo get_the_date('Y.m.d'); ?></span>
						<?php 
						    $post_date = get_the_date('Y-m-d');
						    if (strtotime($post_date) >= strtotime('-7 days')): 
						?>
						    <span class="icon_new">NEW</span>
						<?php endif; ?>		                
		                </p>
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
			              <?php $title = get_the_title();
				          if (mb_strlen($title) > 45) {
					        $title = mb_substr($title, 0, 45) . '…';
				          } ?>
		                  <h3 class="news-title"><?php echo esc_html($title); ?></h3>
		                  <?php 
		                  // 現在の投稿に割り当てられた 'news_category' の全てのタームを取得
		                  $terms = get_the_terms($post->ID, 'news_category');
		
		                  // タームが存在し、エラーがないことを確認
		                  if (!is_wp_error($terms) && !empty($terms)): ?>
		                      <div class="news-categories">
		                          <?php $counter = 0;foreach ($terms as $term): // 取得した各タームに対してループ処理
			                          if ($counter >= 2) break; ?>
		                              <p class="news-category bold news-category-<?php echo esc_attr($term->slug); ?>">
		                                  <?php echo esc_html($term->name); ?>
		                              </p>
		                          <?php $counter++;endforeach; ?>
		                      </div>
		                  <?php endif; ?>
		                </div>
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
		      <a class="link-news" href="/news">すべての一覧を見る</a>
		    </div>
		  </div>
		
		  <div class="area" id="info-content">
		  <?php
		    $args = array(
		    'posts_per_page' => 10,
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
		                <p class="news-date bold"><span class="date lora"><?php echo get_the_date('Y.m.d'); ?></span></p>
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
			              <?php $title = get_the_title();
				          if (mb_strlen($title) > 45) {
					        $title = mb_substr($title, 0, 45) . '…';
				          } ?>
		                  <h3 class="news-title"><?php echo esc_html($title); ?></h3>
		                <?php 
		                  // 現在の投稿に割り当てられた 'news_category' の全てのタームを取得
		                  $terms = get_the_terms($post->ID, 'news_category');
		
		                  // タームが存在し、エラーがないことを確認
		                  if (!is_wp_error($terms) && !empty($terms)): ?>
		                      <div class="news-categories">
		                          <?php $counter = 0;foreach ($terms as $term): // 取得した各タームに対してループ処理
			                          if ($counter >= 2) break; ?>
		                              <p class="news-category bold news-category-<?php echo esc_attr($term->slug); ?>">
		                                  <?php echo esc_html($term->name); ?>
		                              </p>
		                          <?php $counter++;endforeach; ?>
		                      </div>
		                  <?php endif; ?>
		                </div>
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
		    'posts_per_page' => 10,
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
		                <p class="news-date bold"><span class="date lora"><?php echo get_the_date('Y.m.d'); ?></span></p>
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
			              <?php $title = get_the_title();
				          if (mb_strlen($title) > 45) {
					        $title = mb_substr($title, 0, 45) . '…';
				          } ?>
		                  <h3 class="news-title"><?php echo esc_html($title); ?></h3>
		                <?php 
		                  // 現在の投稿に割り当てられた 'news_category' の全てのタームを取得
		                  $terms = get_the_terms($post->ID, 'news_category');
		
		                  // タームが存在し、エラーがないことを確認
		                  if (!is_wp_error($terms) && !empty($terms)): ?>
		                      <div class="news-categories">
		                          <?php $counter = 0;foreach ($terms as $term): // 取得した各タームに対してループ処理
			                          if ($counter >= 2) break; ?>
		                              <p class="news-category bold news-category-<?php echo esc_attr($term->slug); ?>">
		                                  <?php echo esc_html($term->name); ?>
		                              </p>
		                          <?php $counter++;endforeach; ?>
		                      </div>
		                  <?php endif; ?>
		                </div>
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
		    'posts_per_page' => 10,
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
		                <p class="news-date bold"><span class="date lora"><?php echo get_the_date('Y.m.d'); ?></span></p>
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
			              <?php $title = get_the_title();
				          if (mb_strlen($title) > 45) {
					        $title = mb_substr($title, 0, 45) . '…';
				          } ?>
		                  <h3 class="news-title"><?php echo esc_html($title); ?></h3>
		                  <?php 
		                  // 現在の投稿に割り当てられた 'news_category' の全てのタームを取得
		                  $terms = get_the_terms($post->ID, 'news_category');
		
		                  // タームが存在し、エラーがないことを確認
		                  if (!is_wp_error($terms) && !empty($terms)): ?>
		                      <div class="news-categories">
		                          <?php $counter = 0;foreach ($terms as $term): // 取得した各タームに対してループ処理
			                          if ($counter >= 2) break; ?>
		                              <p class="news-category bold news-category-<?php echo esc_attr($term->slug); ?>">
		                                  <?php echo esc_html($term->name); ?>
		                              </p>
		                          <?php $counter++;endforeach; ?>
		                      </div>
		                  <?php endif; ?>
		                </div>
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
		    'posts_per_page' => 10,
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
		                <p class="news-date bold"><span class="date lora"><?php echo get_the_date('Y.m.d'); ?></span></p>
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
			              <?php $title = get_the_title();
				          if (mb_strlen($title) > 45) {
					        $title = mb_substr($title, 0, 45) . '…';
				          } ?>
		                  <h3 class="news-title"><?php echo esc_html($title); ?></h3>
		                <?php 
		                  // 現在の投稿に割り当てられた 'news_category' の全てのタームを取得
		                  $terms = get_the_terms($post->ID, 'news_category');
		
		                  // タームが存在し、エラーがないことを確認
		                  if (!is_wp_error($terms) && !empty($terms)): ?>
		                      <div class="news-categories">
		                          <?php $counter = 0;foreach ($terms as $term): // 取得した各タームに対してループ処理
			                          if ($counter >= 2) break; ?>
		                              <p class="news-category bold news-category-<?php echo esc_attr($term->slug); ?>">
		                                  <?php echo esc_html($term->name); ?>
		                              </p>
		                          <?php $counter++;endforeach; ?>
		                      </div>
		                  <?php endif; ?>
		                </div>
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
		    'posts_per_page' => 10,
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
		                <p class="news-date bold"><span class="date lora"><?php echo get_the_date('Y.m.d'); ?></span></p>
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
			              <?php $title = get_the_title();
				          if (mb_strlen($title) > 45) {
					        $title = mb_substr($title, 0, 45) . '…';
				          } ?>
		                  <h3 class="news-title"><?php echo esc_html($title); ?></h3>
		                <?php 
		                  // 現在の投稿に割り当てられた 'news_category' の全てのタームを取得
		                  $terms = get_the_terms($post->ID, 'news_category');
		
		                  // タームが存在し、エラーがないことを確認
		                  if (!is_wp_error($terms) && !empty($terms)): ?>
		                      <div class="news-categories">
		                          <?php $counter = 0;foreach ($terms as $term): // 取得した各タームに対してループ処理
			                          if ($counter >= 2) break; ?>
		                              <p class="news-category bold news-category-<?php echo esc_attr($term->slug); ?>">
		                                  <?php echo esc_html($term->name); ?>
		                              </p>
		                          <?php $counter++;endforeach; ?>
		                      </div>
		                  <?php endif; ?>
		                </div>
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
		
		
		  <div class="area" id="collabo-content">
		  <?php
		    $args = array(
		    'posts_per_page' => 10,
		    'post_type' => 'news',
		    'post_status' => 'publish',
		    'orderby' => 'date',
		    'order'  => 'DESC',
		    'tax_query' => array(
		      array(
		        'taxonomy' => 'news_category',
		        'field' => 'slug',
		        'terms' => 'collabo' ,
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
		                <p class="news-date bold"><span class="date lora"><?php echo get_the_date('Y.m.d'); ?></span></p>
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
			              <?php $title = get_the_title();
				          if (mb_strlen($title) > 45) {
					        $title = mb_substr($title, 0, 45) . '…';
				          } ?>
		                  <h3 class="news-title"><?php echo esc_html($title); ?></h3>
		                <?php 
		                  // 現在の投稿に割り当てられた 'news_category' の全てのタームを取得
		                  $terms = get_the_terms($post->ID, 'news_category');
		
		                  // タームが存在し、エラーがないことを確認
		                  if (!is_wp_error($terms) && !empty($terms)): ?>
		                      <div class="news-categories">
		                          <?php $counter = 0;foreach ($terms as $term): // 取得した各タームに対してループ処理
			                          if ($counter >= 2) break; ?>
		                              <p class="news-category bold news-category-<?php echo esc_attr($term->slug); ?>">
		                                  <?php echo esc_html($term->name); ?>
		                              </p>
		                          <?php $counter++;endforeach; ?>
		                      </div>
		                  <?php endif; ?>
		                </div>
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
		      <a class="link-news" href="/news/collabo">共同研究の一覧を見る</a>
		    </div>
		  </div>
		
		
		  <div class="area" id="regional-content">
		  <?php
		    $args = array(
		    'posts_per_page' => 10,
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
		                <p class="news-date bold"><span class="date lora"><?php echo get_the_date('Y.m.d'); ?></span></p>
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
			              <?php $title = get_the_title();
				          if (mb_strlen($title) > 45) {
					        $title = mb_substr($title, 0, 45) . '…';
				          } ?>
		                  <h3 class="news-title"><?php echo esc_html($title); ?></h3>
		                <?php 
		                  // 現在の投稿に割り当てられた 'news_category' の全てのタームを取得
		                  $terms = get_the_terms($post->ID, 'news_category');
		
		                  // タームが存在し、エラーがないことを確認
		                  if (!is_wp_error($terms) && !empty($terms)): ?>
		                      <div class="news-categories">
		                          <?php $counter = 0;foreach ($terms as $term): // 取得した各タームに対してループ処理
			                          if ($counter >= 2) break; ?>
		                              <p class="news-category bold news-category-<?php echo esc_attr($term->slug); ?>">
		                                  <?php echo esc_html($term->name); ?>
		                              </p>
		                          <?php $counter++;endforeach; ?>
		                      </div>
		                  <?php endif; ?>
		                </div>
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
	</div>
</div>

