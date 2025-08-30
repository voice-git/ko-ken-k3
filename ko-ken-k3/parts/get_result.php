
<?php
  $date_now = date_i18n('YmdHi'); // 予約機能用の日本時間を取得
  if(get_field('resullt_release_start')) {
    $date_start = get_field('resullt_release_start');
  } else { 
    $date_start = 0;
  }
  if(get_field('resullt_release_end')) {
    $date_end = get_field('resullt_release_end');
  } else {
    $date_end = 999999999999;
  }
  $date_start = preg_replace('/(\s|　)/','',$date_start); //正規表現で文字列を置換
  $date_end = preg_replace('/(\s|　)/','',$date_end); //正規表現で文字列を置換
?>
<?php if( $date_now >= $date_start && $date_now < $date_end ): ?>



<?php
  $args = array(
  'posts_per_page' => -1,
  'post_type' => 'cpt_result',
  'post_status' => 'publish',
  'orderby' => 'date',
  'order'  => 'DESC',
  'paged' => $paged,
  );
  $wp_query = new WP_Query();
  $wp_query->query($args);
?>

<?php
$input_flug = false;
$login_flag = false;
$username = "";
$password = "";
$result_username = "";
$result_success = "";
$result_department = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST'):
  // POSTデータを取得します
  $username = sanitize_text_field($_POST['username']);
  $password = $_POST['password'];
  if($username && $password):
    $input_flug = true;
  endif;

endif;
?>

<?php //echo '<p>DEBUG :' . $wp_query->post_count . '</p>';?>

<?php if($wp_query->have_posts()): ?>
  <?php $userinfo = array();?>
  <?php while($wp_query->have_posts()) : $wp_query->the_post();?>
    <?php
    // ACFで設定したカスタムフィールドの値を取得します
      $expected_username = get_field('result_userid'); // ID
      $expected_password =  get_field('result_password'); // PASS
      $expected_department1 = get_field('result_department1'); // DEPARTMENT
      $expected_department2 = get_field('result_department2'); // DEPARTMENT
      $expected_success1 = get_field('result_success1'); // RESULT
      $expected_success2 = get_field('result_success2'); // RESULT

      // DEBUG用ユーザー情報配列
      $userinfo[] ='<p>DEBUG No:' . $wp_query->current_post + 1  . '／ID:' . $expected_username . '／PASS:' . $expected_password . '</p>';

      // ユーザーが入力した情報とACFで設定した情報を比較してログイン処理を行います
      if ($username === $expected_username && $password === $expected_password):
        $login_flag = true;
        $result_username = $expected_username;
        $result_department1 = $expected_department1;
        $result_success1 = $expected_success1;
        $result_department2 = $expected_department2;
        $result_success2 = $expected_success2;
      endif;
    ?>
  <?php endwhile;?>
<?php endif; ?>
<?php wp_reset_postdata();?>

<?php if($input_flug):?>
  <?php if($login_flag):?>
    <div class="result_info">
    <?php echo '<p class="resulut_title">受験番号' . $result_username . 'の合否結果</p>'?>
    <?php echo '<p class="result_department1">第一志望：<br>'.$result_department1 . '／' . $result_success1 . '</p>';?>
    <?php if($result_department2):?>
      <?php echo '<p class="result_department2">第二志望：<br>'.$result_department2 . '／' . $result_success2 . '</p>';?>
    <?php endif;?>
    </div>
  <?php else:?>
    <?php $login_message = 'ログイン情報が違います。'; ?>
  <?php endif;?>
<?php else:?>
  <?php $login_message = '受験番号とパスワードを入力してください(半角数字)'; ?>
<?php endif;?> 

<p class="lead text-center bold"><?php echo $login_message;?></p>

<form action="<?php echo esc_url(home_url('/result/')); ?>" method="post">
  <?php if($login_flag):?>
    <div class="form-submit">
      <input type="submit" value="入力画面に戻る">
    </div>
  <?php else:?>
    <div class="form-block">
      <div class="form-username">
        <label for="username">受験番号</label>
        <input type="text" name="username" id="username" required>
      </div>
      <div class="form-password">
        <label for="password">パスワード</label>
        <input type="password" name="password" id="password" required>
      </div>
      <p class="text text-center bold">※パスワードは受験者本人の誕生日です。<br class="br-sp">例：2001年6月1日の場合→20010601</p>
    </div>
    <div class="submit-block">
      <div class="form-submit">
        <input type="submit" value="確認">
      </div>
    </div>
  <?php endif;?>
</form>
<?php else:?>
  <?php if( $date_now < $date_start ): ?>
    <p class="lead text-center bold">
      <?php echo substr($date_start, 0 , 4);?>年
      <?php echo substr($date_start, 4 , 2);?>月
      <?php echo substr($date_start, 6 , 2);?>日
      <?php echo substr($date_start, 8 , 2);?>時
      <?php echo substr($date_start, 10 , 2);?>分
      より公開予定です。</p>
  <?php else:?>
    <p class="lead text-center bold">現在は、合否確認の閲覧期間外です。</p>
  <?php endif;?>
<?php endif; ?>
