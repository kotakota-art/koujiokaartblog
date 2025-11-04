// =================================================================
// 1. スムーズスクロール機能
// ページ内リンク（a[href="#..."]）をクリックした際、滑らかにスクロールする機能を提供します。
// =================================================================
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        // デフォルトのアンカーリンク動作をキャンセル
        e.preventDefault();

        const targetSelector = this.getAttribute('href');
        const targetElement = document.querySelector(targetSelector);

        if (targetElement) {
            targetElement.scrollIntoView({
                behavior: 'smooth' // スムーズにスクロール
            });
        }
    });
});

// =================================================================
// 2. お問い合わせフォーム処理（DOMContentLoaded 後に実行）
// =================================================================
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('contactForm');
    if (!form) return;

    const feedback = document.getElementById('formFeedback');
    const submitBtn = document.getElementById('submit-button');

    /**
     * フォームへのフィードバックメッセージを設定するヘルパー関数
     * @param {string} text - 表示するメッセージ
     * @param {'success' | 'error' | ''} type - メッセージの種別
     */
    const setFeedback = (text, type) => {
        if (!feedback) return;
        feedback.textContent = text;
        // クラスをリセットし、指定されたタイプ（'success'や'error'など）を追加
        feedback.className = 'form-feedback' + (type ? ` ${type}` : '');
    };

    /**
     * フォームのバリデーションを実行する
     * @returns {boolean} バリデーションが成功したかどうか
     */
    const validateForm = () => {
        // 必須: ご相談内容（content[]）が1つ以上チェックされているか
        const contents = form.querySelectorAll('input[name="content[]"]');
        const anyContentChecked = Array.from(contents).some(c => c.checked);
        if (!anyContentChecked) {
            setFeedback('ご相談内容を1つ以上選択してください。', 'error');
            return false;
        }

        // 郵便番号（オプション、形式チェック）
        const zip = form.querySelector('input[name="zip_code"]')?.value.trim() || '';
        const zipOk = zip === '' || /^\d{3}-?\d{4}$/.test(zip); // '123-4567' または '1234567' を許可
        if (!zipOk) {
            setFeedback('郵便番号は「123-4567」または「1234567」の形式で入力してください。', 'error');
            return false;
        }

        // 電話番号（オプション、形式チェック）
        const phone = form.querySelector('input[name="phone"]')?.value.trim() || '';
        // 簡易的な電話番号の形式チェック
        const phoneOk = phone === '' || /^[0-9\-\+\(\) ]{7,20}$/.test(phone);
        if (!phoneOk) {
            setFeedback('電話番号の形式が正しくないようです。', 'error');
            return false;
        }

        // バリデーション成功
        return true;
    };

    /**
     * フォームの非同期送信（Ajax）処理
     */
    const handleSubmit = async (e) => {
        e.preventDefault();

        // フォーム検証
        if (!validateForm()) {
            return;
        }

        // 送信中のUI状態を設定
        submitBtn.disabled = true;
        setFeedback('送信中...', '');

        try {
            const action = form.getAttribute('action') || '';
            const formData = new FormData(form);

            // 【デモモード】action URLが未設定またはプレースホルダの場合
            if (!action || action === '送信先のURL') {
                // CSP準拠: 文字列ではなく関数を使用
                await new Promise(function(resolve) { 
                    setTimeout(function() { 
                        resolve(); 
                    }, 800); 
                });
                form.reset();
                setFeedback('デモ送信が完了しました（送信先のURLを設定してください）。', 'success');
                return;
            }

            // 【実送信】Fetch APIによる非同期 POST
            const res = await fetch(action, {
                method: 'POST',
                body: formData,
                headers: { 'Accept': 'application/json' }
            });

            if (res.ok) {
                form.reset(); // 成功時にフォームをリセット
                setFeedback('送信が完了しました。ありがとうございました。', 'success');
            } else {
                // エラーレスポンスの処理
                let data = null;
                try { data = await res.json(); } catch {}

                const errorMessage = (data && (data.error || data.message)) 
                    || '送信に失敗しました。時間をおいて再度お試しください。';
                
                setFeedback(errorMessage, 'error');
            }

        } catch (err) {
            console.error('送信エラー:', err);
            setFeedback('送信時にネットワークエラーが発生しました。', 'error');
        } finally {
            // UI状態を元に戻す
            submitBtn.disabled = false;
        }
    };

    // フォームの submit イベントリスナーを設定
    form.addEventListener('submit', handleSubmit);
});

// =================================================================
// 3. 現在ログイン中ユーザーのメール確認（WordPress REST API 利用）
// =================================================================
document.addEventListener('DOMContentLoaded', () => {
    const TARGET_EMAIL = 'praisethelordforeverandever220@gmail.com';

    const getWpRestNonce = () => {
        // wp_localize_script で出力される既定の場所
        if (window.wpApiSettings && window.wpApiSettings.nonce) {
            return window.wpApiSettings.nonce;
        }
        // テーマやプラグインが meta タグに出力している場合
        const meta = document.querySelector('meta[name="wp-rest-nonce"]');
        return meta ? meta.content : '';
    };

    const isCurrentUserEmail = async (email) => {
        try {
            const nonce = getWpRestNonce();
            const res = await fetch('/wp-json/wp/v2/users/me', {
                method: 'GET',
                credentials: 'same-origin',
                headers: nonce ? { 'X-WP-Nonce': nonce } : {}
            });

            if (!res.ok) {
                return false; // 未ログインや認可不足など
            }

            const me = await res.json();
            // `me` には `email` フィールド（context=edit）が含まれるが、環境によっては非表示の場合あり
            // その場合は `me.user_email`（古いスキーマ）も一応確認
            const currentEmail = me.email || me.user_email || '';
            return currentEmail.toLowerCase() === email.toLowerCase();
        } catch (e) {
            return false;
        }
    };

    (async () => {
        const match = await isCurrentUserEmail(TARGET_EMAIL);
        // HTMLルートに結果をデータ属性として付与（CSS/JSで利用可能）
        document.documentElement.setAttribute('data-user-email-match', String(match));
        // コンソールにも出力
        console.log('[User Email Check]', {
            target: TARGET_EMAIL,
            match
        });
    })();
});