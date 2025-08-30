<?php get_header(); ?>

<head>
	<link rel="stylesheet" href="<?php echo site_url();?>/wp-content/themes/ko-ken-k3/center/assets02/slick/slick-theme.css">
	<link rel="stylesheet" href="<?php echo site_url();?>/wp-content/themes/ko-ken-k3/center/assets02/slick/slick.css">
	<style>
		*{
			margin: 0;
			padding: 0;
			border: 0;
			outline: none;
			vertical-align: baseline;
			box-sizing: border-box;
		}
		html {
			font-size: 62.5%;
		}
		body {
			font-style: normal;
			font-size: 16px;
			font-size: 1.6em;
			font-weight: 400;
			line-height: 1;
			letter-spacing: 0.05em;
		}
		#header,#footer{
			display: none;
		}
		section{
			line-height: 0;
		}
		img{
			width: 100%;
			height: auto;
			line-height: 0;
		}
		.sp{
			display: none!important;
		}
		@media (max-width: 767px){
			.sp{
				display: block!important;
			}
			.pc{
				display: none!important;
			}
		}
		
		.organizations{
			width: 100%;
			line-height: 1;
			background-color: #D0DBE1;
			padding: 120px 0 150px;
		}
		.organizations .organizations_top{
			width: 694px;
			display: block;
			margin: 0 auto;
		}
		.organizations .achievements_link{
			width: 358px;
			display: block;
			margin: 0 auto 150px;
			position: relative;
			line-height: 0;
		}
		@media (max-width: 992px){
			.organizations .achievements_link{
				width: 80%;
				margin-bottom: 90px;
			}
		}
		.organizations .link_wrap{
			width: 1032px;
			display: flex;
			align-items: flex-start;
			flex-wrap: wrap;
			margin: 90px auto 0;
		}
		.organizations .link_wrap a{
			width: calc(25% - 18px);
			margin-right: 24px;
		}
		.organizations .link_wrap a:last-child{
			margin-right: 0;
		}
		@media (max-width: 1150px){
			.organizations .link_wrap{
				width: 90%;
			}
		}
		@media (max-width: 767px){
			.organizations{
				padding: 60px 0 80px;
			}
			.organizations .organizations_top{
				width: 244px;
			}
			.organizations .link_wrap{
				width: 80%;
				margin-top: 50px;
			}
			.organizations .link_wrap a{
				width: calc(50% - 7px);
				margin-right: 14px;
				display: block;
			}
			.organizations .link_wrap a:nth-child(2n){
				margin-right: 0;
			}
			.organizations .link_wrap a:nth-child(-n + 2){
				margin-bottom: 14px;
			}
		}
		.news{
			width: 100%;
			line-height: 1;
			background: #AEC1CB url("<?php echo site_url();?>/wp-content/themes/ko-ken-k3/center/assets02/img/news_back.svg");
			background-position: center center;
			background-size: cover;
			padding: 150px 0 130px;
		}
		.news .wrap{
			width: 1032px;
			margin: 0 auto;
		}
		.news .wrap .news_top{
			display: flex;
			align-items: center;
			flex-wrap: wrap;
		}
		.news .wrap .news_top .left{
			width: 368px;
			margin-right: auto;
		}
		.news .wrap .news_top .right{
			width: 110px ;
		}
		.news .wrap .newswrap .news-list{
			width: 100%;
			display: flex;
			align-items: flex-start;
			margin: 90px 0;
		}
		.news .wrap .newswrap .news-list li.news-item{
			width: calc(33.3% - 20px);
			margin-right: 30px;
			border-left: solid 2px #fff;
			border-bottom: solid 2px #fff;
		}
		@media (max-width: 1150px){
			.news .wrap{
				width: 90%;
			}
		}
		@media (max-width: 767px){
			.news{
				background: #AEC1CB url("<?php echo site_url();?>/wp-content/themes/ko-ken-k3/center/assets02/img/sp_news_back.svg");
				background-position: center center;
				background-size: cover;
				padding: 90px 0 120px;
			}
			.news .wrap{
				width: 85%;
			}
			.news .wrap .news_top .left{
				width: 240px;
				margin: 0 auto;
			}
			.news .wrap .newswrap .news-list{
				display: block;
				position: relative;
				margin-top: 80px;
			}
			.news .wrap .newswrap .news-list li.news-item{
				width: 100%;
				margin-right: 0;
			}
			.news .wrap .newswrap .news-list .slick-dots{
				width: 100%;
				display: block!important;
				bottom: -40px;
			}
			.news .wrap .more{
				width: 108px;
				margin: 0 auto;
			}
		}
		.news .wrap .newswrap .news-list li.news-item:last-child{
			margin-right: 0;
		}
		.news .wrap .newswrap .news-list li.news-item >a{
			display: block;
		}
		.news .wrap .newswrap .news-list li.news-item .news-top{
			width: 100%;
/* 			height: 146px; */
			background-position: center center;
			background-size: cover;
		}
		.news .wrap .newswrap .news-list li.news-item .news-top:after{
			content: "";
			height: 0;
			padding-top: 66.24%;
			display: block;
		}
		.news .wrap .newswrap .news-list li.news-item .news-bottom{
			padding: 20px 20px 35px;
			min-height: 200px;
			display: flex;
			flex-direction: column;
			background-color: rgba(255,255,255,0.2);
		}
		.news .wrap .newswrap .news-list li.news-item .news-categories{
			display: flex;
			align-items: center;
		}
		.news .wrap .newswrap .news-list li.news-item .news-categories .news-category{
			min-width: 90px;
			height: 26px;
			font-size: 12px;
			line-height: 1.8;
			letter-spacing: 0.1em;
			background: #fff;
			color: #000;
			border: solid 2px #fff;
			margin: auto;
			margin-left: 0;
			margin-right: 8px;
			padding: 0;
		}
		.news .wrap .newswrap .news-list li.news-item .news-title{
			font-size: 14px;
			line-height: 1.5;
			color: #000;
			margin-top: 15px;
		}
		.news .wrap .newswrap .news-list li.news-item .news-date{
			font-size: 12px;
			color: #000;
			margin: auto 0 0;
		}
		.news_bottom{
			width: 100%;
			line-height: 1;
			background: #AEC1CB;
			padding: 60px 0 130px;
		}
		.news_bottom .wrap{
			width: 1032px;
			margin: 0 auto;
		}
		.news_bottom .wrap img{
			width: 795px;
			display: block;
			margin: 0 auto;
		}
		@media (max-width: 1150px){
			.news_bottom .wrap{
				width: 90%;
			}
		}
		@media (max-width: 767px){
			.news .wrap .newswrap .news-list li.news-item .news-bottom{
				padding: 20px 30px 30px;
			}
			.news_bottom .wrap img{
				width: 90%;
			}
		}
		
		.contribution{
			width: 100%;
			background-color: #AFC1CB;
			padding: 70px 0;
		}
		.contribution a{
			width: 1240px;
			display: block;
			margin: 0 auto;
		}
		@media (max-width: 1380px){
			.contribution a{
				width: 90%;
			}
		}
		@media (max-width: 767px){
			.contribution{
				padding: 0 0 20px;
			}
		}
		
		.contact{
			position: relative;
		}
		.contact a{
			position: absolute;
			top: 50%;
			right: calc(50% + -18vw);
			transform: translate(50%,-50%);
			z-index: 5;
			cursor: pointer;
		}
		.contact a img{
			width: 22vw;
		}
		@media (max-width: 767px){
			.contact a{
				top: calc(50% + 47vw);
				right: 50%;
			}
			.contact a img{
				width: 32vw;
			}
		}
		
		.footer{
			width: 100%;
			background-color: #fff;
			padding: 90px 0 60px;
		}
		.footer .wrap{
			width: 1032px;
			display: flex;
			align-items: flex-end;
			margin: 0 auto;
		}
		@media (max-width: 767px){
			.footer .wrap{
				display: block;
			}
		}
		.footer .wrap .left{
			width: 426px;
			margin-right: auto;
		}
		.footer .wrap .right{
			width: 359px;
			margin-right: -75px;
		}
		.footer .bottom{
			width: 1032px;
			margin: 40px auto 0;
			text-align: right;
		}
		.footer .bottom a{
			font-size: 14px;
			font-weight: 400;
			line-height: 1.4;
			color: #4D4D4D;
			display: inline-block;
/* 			text-decoration: underline; */
			border-bottom: solid 1px #000;
		}
		.footer .bottom .copyright{
			font-size: 14px;
			font-weight: 400;
			line-height: 1.4;
			color: #4D4D4D;
			display: inline-block;
			margin-left: 25px;
			margin-right: -75px;
		}
		@media (max-width: 1250px){
			.footer .wrap .right,.footer .bottom .copyright{
				margin-right: 0;
			}
		}
		@media (max-width: 1150px){
			.footer .wrap,.footer .bottom{
				width: 90%;
			}
		}
		@media (max-width: 767px){
			.footer .wrap{
				width: 80%;
			}
			.footer .bottom{
				width: 80%;
				text-align: center;
			}
			.footer .bottom a{
			}
			.footer .bottom .copyright{
				font-size: 10px;
				margin: 10px 0 0;
			}
		}
		.fixed_btn{
			width: 162px;
			height: 190px;
			position: fixed;
			bottom: 40px;
			right: 40px;
			z-index: 10;
			opacity: 0;
			pointer-events: none;
			transition: opacity 0.5s;
		}
		.fixed_btn.active{
			opacity: 1;
			pointer-events: all;
		}
		.fixed_btn a{
			width: 100%;
			height: 100%;
			display: block;
		}
		.fixed_btn a:hover{
			opacity: 1;
		}
		.fixed_btn a:hover:after{
			opacity: 0.7;
		}
		.fixed_btn a:before{
			content: "";
			width: 100%;
			height: 100%;
			background-image: url(<?php echo site_url();?>/wp-content/themes/ko-ken-k3/center/assets02/img/btn_fixed.png);
			background-position: center center;
			background-size: cover;
			display: block;
			position: absolute;
			top: 0;
			left: 0;
			z-index: 1;
			transition: opacity 0.3s;
		}
		.fixed_btn a:after{
			content: "";
			width: 100%;
			height: 100%;
			background-image: url(<?php echo site_url();?>/wp-content/themes/ko-ken-k3/center/assets02/img/btn_fixed_text.png);
			background-position: center center;
			background-size: cover;
			display: block;
			opacity: 1;
			position: absolute;
			top: 0;
			left: 0;
			z-index: 2;
			transition: opacity 0.3s;
		}
		@media (max-width: 767px){
			.fixed_btn{
				width: 100%;
				height: auto;
				position: fixed;
				bottom: 0;
				right: 0;
				z-index: 10;
			}
			.fixed_btn:after{
				content: "";
				height: 0;
				padding-top: 18.66%;
				display: block;
			}
			.fixed_btn a:before{
				content: "";
				width: 100%;
				height: 100%;
				background-image: url(<?php echo site_url();?>/wp-content/themes/ko-ken-k3/center/assets02/img/btn_fixed_sp.png);
				background-position: center center;
				background-size: cover;
				display: block;
				position: absolute;
				top: 0;
				left: 0;
			}
			.fixed_btn a:after{
				opacity: 0;
			}
			.fixed_btn a:hover:before{
				opacity: 1;
			}
			.fixed_btn a:hover:after{
				opacity: 0;
			}
		}
	</style>
</head>

<div class="fixed_btn">
	<a href="https://www.youtube.com/@ko-ken-k3" target="_blank"></a>
</div>
<section class="fv">
	<img class="pc" src="<?php echo site_url();?>/wp-content/themes/ko-ken-k3/center/assets02/img/pc_fv.jpg" width="1366" height="768" alt="健康科学のタマゴたち　地域連携支援センター × 未来健康創造研究センター">
	<img class="sp" src="<?php echo site_url();?>/wp-content/themes/ko-ken-k3/center/assets02/img/sp_fv.jpg" width="375" height="769" alt="健康科学のタマゴたち　地域連携支援センター × 未来健康創造研究センター">
</section>
<section class="content">
	<img class="pc" src="<?php echo site_url();?>/wp-content/themes/ko-ken-k3/center/assets02/img/pc_content01.jpg" width="1366" height="7640" alt="タマゴたちは、巣立ちたい。　健康科学の研究は、探究がゴールではない。未来を生きる人びとのしあわせに貢献するために、わたしたちは日進月歩で“健康を科学する”。『HEALTH SCIENCE EGGS PJ.』は、高知健康科学大学で日々行われている研究を、社会のさまざまなフィールドに羽ばたかせるプロジェクト。最先端の研究によって産み落とされた“タマゴ”を可視化し、地域とともにタマゴを孵化させ、産学官民の連携によって育んでいく。プロジェクトのショーケースに並んだタマゴたちが、いつか空高く羽ばたく鳥になって巣立っていくことを願って。人びとの未来に貢献するイノベーションが起こることを夢見て。　社会に羽ばたく研究　子どもの成長や発達を理解、成長と変化をサポート。　人間の身体の機能を研究、運動プログラムの開発。　脳の構造が精神状態にどのように影響するかを解明。　運動の効果や怪我の予防、リハビリテーションなどに関する理論。">
	<img class="sp" src="<?php echo site_url();?>/wp-content/themes/ko-ken-k3/center/assets02/img/sp_content01.jpg" width="375" height="8750" alt="タマゴたちは、巣立ちたい。　健康科学の研究は、探究がゴールではない。未来を生きる人びとのしあわせに貢献するために、わたしたちは日進月歩で“健康を科学する”。『HEALTH SCIENCE EGGS PJ.』は、高知健康科学大学で日々行われている研究を、社会のさまざまなフィールドに羽ばたかせるプロジェクト。最先端の研究によって産み落とされた“タマゴ”を可視化し、地域とともにタマゴを孵化させ、産学官民の連携によって育んでいく。プロジェクトのショーケースに並んだタマゴたちが、いつか空高く羽ばたく鳥になって巣立っていくことを願って。人びとの未来に貢献するイノベーションが起こることを夢見て。　社会に羽ばたく研究　子どもの成長や発達を理解、成長と変化をサポート。　人間の身体の機能を研究、運動プログラムの開発。　脳の構造が精神状態にどのように影響するかを解明。　運動の効果や怪我の予防、リハビリテーションなどに関する理論。">
</section>
<section class="organizations">
	<a class="achievements_link" href="https://ko-ken-k3.ac.jp/wp-content/uploads/2025/04/2024年教育研究業績一覧.pdf" target="_blank"><img src="<?php echo site_url();?>/wp-content/themes/ko-ken-k3/center/assets02/img/btn_achievements.svg" width="358" height="62" alt="教育・研究業績"></a>
	<h2><img class="organizations_top pc" src="<?php echo site_url();?>/wp-content/themes/ko-ken-k3/center/assets02/img/organizations_top.svg" width="694" height="68" alt="PARTICIPATING ORGANIZATIONS. 加入団体"><img class="organizations_top sp" src="<?php echo site_url();?>/wp-content/themes/ko-ken-k3/center/assets02/img/sp_organizations_top.svg" width="244" height="102" alt="PARTICIPATING ORGANIZATIONS. 加入団体"></h2>
	<div class="link_wrap">
		<a href="https://sportinlife.go.jp" target="_blank"><img src="<?php echo site_url();?>/wp-content/themes/ko-ken-k3/center/assets02/img/organizations_block01-2.jpg" width="240" height="271" alt="Sports in Life コンソーシアム"></a>
		<a href="https://www.kagawa-u.ac.jp/mmdsai/about/" target="_blank"><img src="<?php echo site_url();?>/wp-content/themes/ko-ken-k3/center/assets02/img/organizations_block02-2.jpg" width="240" height="271" alt="数理・データサイエンス・AI教育強化拠点 コンソーシアム連携校"></a>
		<a href="https://www.smartlife.mhlw.go.jp" target="_blank"><img src="<?php echo site_url();?>/wp-content/themes/ko-ken-k3/center/assets02/img/organizations_block03-2.jpg" width="240" height="271" alt="スマートライフプロジェクト"></a>
		<a href="https://kochi-kyosei.pref.kochi.lg.jp/kyosei/about/" target="_blank"><img src="<?php echo site_url();?>/wp-content/themes/ko-ken-k3/center/assets02/img/organizations_block04-2.jpg" width="240" height="271" alt="高知家地域共生社会 推進宣言"></a>
	</div>
</section>
<section class="news">
	<div class="wrap">
		<div class="news_top">
			<h2 class="left"><img class="news_top pc" src="<?php echo site_url();?>/wp-content/themes/ko-ken-k3/center/assets02/img/news_title.svg" width="368" height="70" alt="RESEARCH NEWS 研究ニュース"><img class="news_top sp" src="<?php echo site_url();?>/wp-content/themes/ko-ken-k3/center/assets02/img/sp_news_title.svg" width="240" height="62" alt="RESEARCH NEWS 研究ニュース"></h2>
			<a href="/news/study/" class="right pc"><img class="news_top" src="<?php echo site_url();?>/wp-content/themes/ko-ken-k3/center/assets02/img/news_more.svg" width="110" height="14" alt="View more"></a>
		</div>
		<div class="newswrap">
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
		      'terms' => 'study' ,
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
			          <?php if($acf_thumbnail = get_field('news-thumbnail')):?>
		              <div class="news-top" style="background-image: url(<?php echo $acf_thumbnail;?>)"></div>
			          <?php else:?>
		              <div class="news-top" style="background-image: url(<?php echo site_url();?>/img/common/image-default.jpg)"></div>
		              <?php endif;?>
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
		<?php endif; ?>
		</div>
		<a href="/news/study/" class="more sp"><img class="news_top" src="<?php echo site_url();?>/wp-content/themes/ko-ken-k3/center/assets02/img/news_more.svg" width="110" height="14" alt="View more"></a>
	</div>
</section>
<!--
<section class="news_bottom">
	<div class="wrap">
		<img class="pc" src="<?php echo site_url();?>/wp-content/themes/ko-ken-k3/center/assets02/img/news_other.png" width="795" height="470" alt="地域連携支援センター事業　イベント;痛みのメカニズムと対処法を学ぶ;会場：オーテピア 担当：奥田先生　市民大学;人生100年時代を輝いて生きよう！「地域交流のつどい」;会場：本学 担当：エンドオブライフケア・高知　イベント;知っている？とても便利な機械たち;会場：オーテピア 担当：稲富先生　外部助成;高知市まちづくりファンド「土佐の医療福祉に貢献し隊」;担当：学生ボランティアサークル　測定;専門体力・パフォーマンス測定会;会場：高知県スポーツ科学センター 担当：学生ボランティアサークル">
		<img class="sp" src="<?php echo site_url();?>/wp-content/themes/ko-ken-k3/center/assets02/img/sp_news_other.png" width="247" height="734" alt="地域連携支援センター事業　イベント;痛みのメカニズムと対処法を学ぶ;会場：オーテピア 担当：奥田先生　市民大学;人生100年時代を輝いて生きよう！「地域交流のつどい」;会場：本学 担当：エンドオブライフケア・高知　イベント;知っている？とても便利な機械たち;会場：オーテピア 担当：稲富先生　外部助成;高知市まちづくりファンド「土佐の医療福祉に貢献し隊」;担当：学生ボランティアサークル　測定;専門体力・パフォーマンス測定会;会場：高知県スポーツ科学センター 担当：学生ボランティアサークル">
	</div>
</section>
-->
<!--
<section class="contribution">
		<a href="https://www.tosareha.ac.jp/kifu/" target="_blank"><img class="pc" src="<?php echo site_url();?>/wp-content/themes/ko-ken-k3/center/assets02/img/contribution.jpg" width="1240" height="280" alt="寄附について"><img class="sp" src="<?php echo site_url();?>/wp-content/themes/ko-ken-k3/center/assets02/img/sp_contribution.jpg" width="350" height="161" alt="寄附について"></a>
</section>
-->
<section class="contact">
		<img class="pc" src="<?php echo site_url();?>/wp-content/themes/ko-ken-k3/center/assets02/img/contact.jpg" width="1366" height="540" alt="お問い合わせ　※高知健康科学大学附属未来健康創造研究センター、 地域連携支援センターに関するお問い合わせは、「お問い合わせ送信フォーム」よりお送りください。（お電話での受付は行っておりませんので、ご了承くださいませ。）お送りいただいたお問い合わせには、原則として1週間以内にご返信いたします。"><img class="sp" src="<?php echo site_url();?>/wp-content/themes/ko-ken-k3/center/assets02/img/sp_contact.jpg" width="375" height="553" alt="お問い合わせ　※高知健康科学大学附属未来健康創造研究センター、 地域連携支援センターに関するお問い合わせは、「お問い合わせ送信フォーム」よりお送りください。（お電話での受付は行っておりませんので、ご了承くださいませ。）お送りいただいたお問い合わせには、原則として1週間以内にご返信いたします。">
		<a href="https://forms.gle/8dpQBe1TwAp6paW68" target="_blank"><img class="pc" src="<?php echo site_url();?>/wp-content/themes/ko-ken-k3/center/assets02/img/contact_btn.svg" width="305" height="385" alt="お問い合わせはコチラ"><img class="sp" src="<?php echo site_url();?>/wp-content/themes/ko-ken-k3/center/assets02/img/sp_contact_btn.svg" width="124" height="158" alt="お問い合わせはコチラ"></a>
</section>
<section class="footer pc">
	<div class="wrap">
		<img class="left" src="<?php echo site_url();?>/wp-content/themes/ko-ken-k3/center/assets02/img/footer_left.jpg" width="426" height="153" alt="地域連携支援センター × 未来健康創造研究センター　Powerd by UNIVERSITY OF KOCHI HEALTH SCIENCES">
		<a href="/" class="right"><img src="<?php echo site_url();?>/wp-content/themes/ko-ken-k3/center/assets02/img/footer_logo.jpg" width="359" height="72" alt="高知健康科学大学　〒781-5103 高知県高知市大津乙 2500-2　TEL 088-866-6119"></a>
	</div>
	<div class="bottom">
		<a href="/privacy-policy/">プライバシーポリシー</a>
		<p class="copyright">Copyright University of Kochi Health Sciences</p>
	</div>
</section>
<section class="footer sp">
	<div class="wrap">
		<img class="footerimg" src="<?php echo site_url();?>/wp-content/themes/ko-ken-k3/center/assets02/img/sp_footer01.jpg" width="300" height="205" alt="地域連携支援センター × 未来健康創造研究センター　Powerd by UNIVERSITY OF KOCHI HEALTH SCIENCES">
		<a href="/"><img class="footerimg" src="<?php echo site_url();?>/wp-content/themes/ko-ken-k3/center/assets02/img/sp_footer02.jpg" width="300" height="90" alt="高知健康科学大学"></a>
	</div>
	<div class="bottom">
		<a href="/privacy-policy/">プライバシーポリシー</a>
		<p class="copyright">Copyright University of Kochi Health Sciences</p>
	</div>
</section>

<?php wp_footer();?>

</body>
</html>

<?php get_footer(); ?>

<script type="text/javascript" src="<?php echo site_url();?>/wp-content/themes/ko-ken-k3/center/assets02/slick/slick.js"></script>
<script>
	$(document).ready(function() {
		function checkWidth() {
			if (window.matchMedia("(max-width: 767px)").matches) {
				$('.news-list').slick({
					arrows: false,
					dots: true,
				});
			}
		}
		checkWidth();
		$(window).resize(function() {
			checkWidth();
		});
		
		$(window).on("scroll", function() {
			if ($(window).scrollTop() > 500) {
				$(".fixed_btn").addClass('active');
			} else {
				$(".fixed_btn").removeClass('active');
			}
		});
	});
</script>
