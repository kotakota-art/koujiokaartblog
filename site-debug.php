<?php
// WordPress環境を読み込み
require_once('wp-config.php');
require_once('wp-load.php');
?>
<!DOCTYPE html>
<html>
<head>
    <title>サイト外観デバッグ情報</title>
    <?php wp_head(); ?>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; line-height: 1.6; }
        .debug-section { background: #f5f5f5; padding: 15px; margin: 10px 0; border-radius: 8px; }
        .success { color: #155724; background: #d4edda; border: 1px solid #c3e6cb; }
        .error { color: #721c24; background: #f8d7da; border: 1px solid #f5c6cb; }
        .info { color: #0c5460; background: #d1ecf1; border: 1px solid #bee5eb; }
        pre { background: #fff; padding: 10px; border: 1px solid #ddd; overflow-x: auto; }
    </style>
</head>
<body>
    <h1>📊 サイト外観デバッグ情報</h1>
    
    <div class="debug-section info">
        <h3>🔍 基本情報</h3>
        <p><strong>サイト名:</strong> <?php bloginfo('name'); ?></p>
        <p><strong>サイトURL:</strong> <?php echo home_url(); ?></p>
        <p><strong>アクティブテーマ:</strong> <?php echo wp_get_theme()->get('Name'); ?></p>
        <p><strong>テーマバージョン:</strong> <?php echo wp_get_theme()->get('Version'); ?></p>
        <p><strong>テーマディレクトリ:</strong> <?php echo get_template_directory(); ?></p>
    </div>

    <div class="debug-section info">
        <h3>📂 ファイル存在確認</h3>
        <?php
        $files_to_check = [
            'index.php' => get_template_directory() . '/index.php',
            'style.css' => get_template_directory() . '/style.css',
            'main-style.css' => get_template_directory() . '/assets/css/main-style.css',
            'gallery-fullscreen.js' => get_template_directory() . '/assets/js/gallery-fullscreen.js',
            'script.js' => get_template_directory() . '/assets/js/script.js',
            'images folder' => get_template_directory() . '/images',
        ];
        
        foreach ($files_to_check as $name => $path) {
            $exists = file_exists($path);
            $icon = $exists ? '✅' : '❌';
            $class = $exists ? 'success' : 'error';
            echo "<p class='{$class}'>{$icon} {$name}: " . ($exists ? '存在' : '見つかりません') . "</p>";
        }
        ?>
    </div>

    <div class="debug-section info">
        <h3>🎨 読み込み予定のCSS/JS</h3>
        <pre><?php
        global $wp_styles, $wp_scripts;
        
        echo "=== CSS ===\n";
        if (!empty($wp_styles->queue)) {
            foreach ($wp_styles->queue as $handle) {
                if (isset($wp_styles->registered[$handle])) {
                    echo "Handle: {$handle}\n";
                    echo "URL: {$wp_styles->registered[$handle]->src}\n\n";
                }
            }
        }
        
        echo "=== JavaScript ===\n";
        if (!empty($wp_scripts->queue)) {
            foreach ($wp_scripts->queue as $handle) {
                if (isset($wp_scripts->registered[$handle])) {
                    echo "Handle: {$handle}\n";
                    echo "URL: {$wp_scripts->registered[$handle]->src}\n\n";
                }
            }
        }
        ?></pre>
    </div>

    <div class="debug-section info">
        <h3>🖼️ 画像ファイル確認</h3>
        <?php
        $image_dir = get_template_directory() . '/images';
        if (is_dir($image_dir)) {
            $images = glob($image_dir . '/*.{jpg,jpeg,png,gif,webp}', GLOB_BRACE);
            echo "<p class='success'>✅ 画像フォルダ存在 (" . count($images) . "枚の画像)</p>";
            foreach ($images as $img) {
                $filename = basename($img);
                echo "<p>📷 {$filename}</p>";
            }
        } else {
            echo "<p class='error'>❌ 画像フォルダが見つかりません</p>";
        }
        ?>
    </div>

    <div class="debug-section info">
        <h3>🔧 アクション・リンク</h3>
        <p><a href="<?php echo home_url(); ?>" target="_blank">🏠 サイトトップページ</a></p>
        <p><a href="<?php echo admin_url('themes.php'); ?>" target="_blank">🎨 テーマ管理画面</a></p>
        <p><a href="<?php echo admin_url('customize.php'); ?>" target="_blank">⚙️ カスタマイザー</a></p>
    </div>

    <?php wp_footer(); ?>
</body>
</html>