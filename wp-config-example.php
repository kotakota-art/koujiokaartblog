<?php
/**
 * WordPress側のfunctions.phpに追加するコード例
 * 
 * このファイルの内容を、使用中のテーマの functions.php にコピーしてください。
 * 
 * 子テーマを使用することを強く推奨します。
 */

// ==========================================
// お問い合わせフォーム REST API エンドポイント
// ==========================================

// REST APIエンドポイントの登録
add_action('rest_api_init', function() {
    register_rest_route('koujioka/v1', '/contact', array(
        'methods' => 'POST',
        'callback' => 'koujioka_handle_contact_form',
        'permission_callback' => '__return_true',
    ));
});

// お問い合わせフォームの処理関数
function koujioka_handle_contact_form(WP_REST_Request $request) {
    // パラメータの取得
    $params = $request->get_json_params();
    
    // 入力値の検証
    $errors = array();
    
    // 必須フィールドのチェック
    $required_fields = array('name', 'email', 'zip', 'pref', 'address', 'tel', 'message');
    foreach ($required_fields as $field) {
        if (empty($params[$field])) {
            $errors[] = $field . 'は必須項目です。';
        }
    }
    
    // メールアドレスの検証
    if (!empty($params['email']) && !is_email($params['email'])) {
        $errors[] = '有効なメールアドレスを入力してください。';
    }
    
    // ご相談内容のチェック
    if (empty($params['inquiry_type']) || !is_array($params['inquiry_type'])) {
        $errors[] = 'ご相談内容を選択してください。';
    }
    
    // エラーがある場合は返却
    if (!empty($errors)) {
        return new WP_Error('validation_error', implode(' ', $errors), array('status' => 400));
    }
    
    // お問い合わせ内容の組み立て
    $name = sanitize_text_field($params['name']);
    $email = sanitize_email($params['email']);
    $company = !empty($params['company']) ? sanitize_text_field($params['company']) : '';
    $zip = sanitize_text_field($params['zip']);
    $pref = sanitize_text_field($params['pref']);
    $address = sanitize_text_field($params['address']);
    $tel = sanitize_text_field($params['tel']);
    $message = sanitize_textarea_field($params['message']);
    $inquiry_types = array_map('sanitize_text_field', $params['inquiry_type']);
    
    // 管理員にメール送信
    $admin_email = get_option('admin_email');
    $subject = '【お問い合わせ】' . implode('、', $inquiry_types);
    
    $email_body = "以下の内容でお問い合わせがありました。\n\n";
    $email_body .= "【ご相談内容】\n" . implode('、', $inquiry_types) . "\n\n";
    $email_body .= "【お名前】\n" . $name . "\n\n";
    $email_body .= "【メールアドレス】\n" . $email . "\n\n";
    if ($company) {
        $email_body .= "【会社名】\n" . $company . "\n\n";
    }
    $email_body .= "【郵便番号】\n" . $zip . "\n\n";
    $email_body .= "【都道府県】\n" . $pref . "\n\n";
    $email_body .= "【ご住所】\n" . $address . "\n\n";
    $email_body .= "【電話番号】\n" . $tel . "\n\n";
    $email_body .= "【メッセージ本文】\n" . $message . "\n\n";
    $email_body .= "━━━━━━━━━━━━━━━━━\n";
    $email_body .= "送信日時: " . current_time('Y年m月d日 H:i:s') . "\n";
    
    // メール送信
    $mail_sent = wp_mail(
        $admin_email,
        $subject,
        $email_body,
        array('Content-Type: text/plain; charset=UTF-8')
    );
    
    // お客様への自動返信メール
    $auto_reply_subject = '【自動返信】お問い合わせを受け付けました';
    $auto_reply_body = $name . "様\n\n";
    $auto_reply_body .= "この度は、岡宏治アートブログにお問い合わせいただき、ありがとうございます。\n\n";
    $auto_reply_body .= "以下の内容でお問い合わせを受け付けました。\n\n";
    $auto_reply_body .= "【ご相談内容】\n" . implode('、', $inquiry_types) . "\n\n";
    $auto_reply_body .= "【メッセージ】\n" . $message . "\n\n";
    $auto_reply_body .= "担当者より、3営業日以内にご連絡いたします。\n\n";
    $auto_reply_body .= "━━━━━━━━━━━━━━━━━\n";
    $auto_reply_body .= "岡宏治 アートブログ\n";
    $auto_reply_body .= "Email: koujioka06262024@gmail.com\n";
    
    wp_mail(
        $email,
        $auto_reply_subject,
        $auto_reply_body,
        array('Content-Type: text/plain; charset=UTF-8')
    );
    
    // WordPressデータベースに保存（オプション）
    $post_data = array(
        'post_title' => $name . 'さんからのお問い合わせ',
        'post_content' => $email_body,
        'post_status' => 'private',
        'post_type' => 'contact_inquiry',
        'meta_input' => array(
            'contact_name' => $name,
            'contact_email' => $email,
            'contact_company' => $company,
            'contact_zip' => $zip,
            'contact_pref' => $pref,
            'contact_address' => $address,
            'contact_tel' => $tel,
            'contact_inquiry_type' => $inquiry_types,
        ),
    );
    
    // カスタム投稿タイプが既に存在しない場合はスキップ
    $post_id = wp_insert_post($post_data);
    
    // 応答を返す
    return new WP_REST_Response(array(
        'success' => true,
        'message' => 'お問い合わせを受け付けました。ありがとうございます。',
        'post_id' => $post_id,
    ), 200);
}

// ==========================================
// CORS設定（異なるドメインからアクセスする場合）
// ==========================================

add_action('rest_api_init', function() {
    remove_filter('rest_pre_serve_request', 'rest_send_cors_headers');
    add_filter('rest_pre_serve_request', function($value) {
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: POST, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type');
        header('Access-Control-Max-Age: 86400');
        
        if ('OPTIONS' === $_SERVER['REQUEST_METHOD']) {
            status_header(200);
            exit;
        }
        
        return $value;
    });
}, 15);

// ==========================================
// カスタム投稿タイプ「お問い合わせ」の登録
// ==========================================

add_action('init', function() {
    register_post_type('contact_inquiry', array(
        'public' => false,
        'show_ui' => true,
        'show_in_menu' => true,
        'menu_icon' => 'dashicons-email',
        'labels' => array(
            'name' => 'お問い合わせ',
            'singular_name' => 'お問い合わせ',
        ),
        'supports' => array('title', 'editor'),
        'capability_type' => 'post',
        'capabilities' => array(
            'create_posts' => 'edit_others_posts',
        ),
        'map_meta_cap' => true,
    ));
});


