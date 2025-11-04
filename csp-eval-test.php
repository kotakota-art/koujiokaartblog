<!DOCTYPE html>
<html>
<head>
    <title>CSP eval() テスト</title>
    <?php wp_head(); ?>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; }
        .test-container { max-width: 800px; margin: 0 auto; }
        .test-result { padding: 15px; margin: 10px 0; border-radius: 8px; }
        .success { background-color: #d4edda; border: 1px solid #c3e6cb; color: #155724; }
        .error { background-color: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; }
        .info { background-color: #d1ecf1; border: 1px solid #bee5eb; color: #0c5460; }
        button { padding: 10px 20px; margin: 10px 5px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="test-container">
        <h1>CSP eval() テスト - JavaScript実行確認</h1>
        
        <div id="csp-status" class="test-result info">CSP設定確認中...</div>
        <div id="jquery-test" class="test-result info">jQuery読み込み確認中...</div>
        <div id="eval-test" class="test-result info">eval()実行テスト中...</div>
        <div id="dynamic-test" class="test-result info">動的コード実行テスト中...</div>
        
        <h3>インタラクティブテスト</h3>
        <button id="test-button">jQueryイベントテスト</button>
        <button onclick="testEval()">eval()実行テスト</button>
        
        <div id="interactive-result" class="test-result info">ボタンをクリックしてテストしてください</div>
        
        <h3>CSPヘッダー情報</h3>
        <div id="csp-headers" class="test-result info">ヘッダー情報取得中...</div>
    </div>

    <script>
        // CSP設定の確認
        function checkCSP() {
            try {
                // メタタグからCSP情報を取得
                const cspMeta = document.querySelector('meta[http-equiv="Content-Security-Policy"]');
                if (cspMeta) {
                    document.getElementById('csp-status').innerHTML = '✅ CSPメタタグが設定されています: ' + cspMeta.content.substring(0, 100) + '...';
                    document.getElementById('csp-status').className = 'test-result success';
                } else {
                    document.getElementById('csp-status').innerHTML = '⚠️ CSPメタタグが見つかりません';
                    document.getElementById('csp-status').className = 'test-result error';
                }
            } catch(e) {
                document.getElementById('csp-status').innerHTML = '❌ CSP確認エラー: ' + e.message;
                document.getElementById('csp-status').className = 'test-result error';
            }
        }

        // jQuery読み込みテスト
        function checkJQuery() {
            if (typeof jQuery !== 'undefined') {
                document.getElementById('jquery-test').innerHTML = '✅ jQuery読み込み成功 (バージョン: ' + jQuery.fn.jquery + ')';
                document.getElementById('jquery-test').className = 'test-result success';
                return true;
            } else {
                document.getElementById('jquery-test').innerHTML = '❌ jQuery読み込み失敗';
                document.getElementById('jquery-test').className = 'test-result error';
                return false;
            }
        }

        // eval()テスト
        function testEvalFunction() {
            try {
                eval('console.log("eval()テスト成功");');
                const result = eval('2 + 2');
                document.getElementById('eval-test').innerHTML = '✅ eval()実行成功 (2+2=' + result + ')';
                document.getElementById('eval-test').className = 'test-result success';
                return true;
            } catch(e) {
                document.getElementById('eval-test').innerHTML = '❌ eval()実行失敗: ' + e.message;
                document.getElementById('eval-test').className = 'test-result error';
                return false;
            }
        }

        // 動的コード実行テスト
        function testDynamicCode() {
            try {
                const func = new Function('return "動的関数実行成功"');
                const result = func();
                document.getElementById('dynamic-test').innerHTML = '✅ 動的コード実行成功: ' + result;
                document.getElementById('dynamic-test').className = 'test-result success';
            } catch(e) {
                document.getElementById('dynamic-test').innerHTML = '❌ 動的コード実行失敗: ' + e.message;
                document.getElementById('dynamic-test').className = 'test-result error';
            }
        }

        // ボタンクリック用eval()テスト
        function testEval() {
            try {
                eval('alert("eval()が正常に動作しています！");');
                document.getElementById('interactive-result').innerHTML = '✅ インタラクティブeval()テスト成功';
                document.getElementById('interactive-result').className = 'test-result success';
            } catch(e) {
                document.getElementById('interactive-result').innerHTML = '❌ インタラクティブeval()テスト失敗: ' + e.message;
                document.getElementById('interactive-result').className = 'test-result error';
            }
        }

        // ページ読み込み時のテスト実行
        document.addEventListener('DOMContentLoaded', function() {
            checkCSP();
            checkJQuery();
            testEvalFunction();
            testDynamicCode();
        });
    </script>

    <script>
        // jQueryが利用可能な場合のイベント設定
        if (typeof jQuery !== 'undefined') {
            jQuery(document).ready(function($) {
                $('#test-button').click(function() {
                    $('#interactive-result').html('✅ jQueryイベントが正常に動作しています！').attr('class', 'test-result success');
                });
            });
        }
    </script>

    <?php wp_footer(); ?>
</body>
</html>