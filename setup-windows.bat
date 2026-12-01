@echo off
chcp 65001 > nul
cd /d "%~dp0"
echo ========================================
echo  バグ報告ポータル 初回セットアップ
echo  （vendor と .env を作ります。少し時間がかかります）
echo ========================================
echo.
echo [1/5] composer install （vendor を作成）
call composer install
if errorlevel 1 goto :error
echo.
echo [2/5] .env を作成
if not exist ".env" copy ".env.example" ".env"
echo.
echo [3/5] アプリキーを生成
call php artisan key:generate
echo.
echo [4/5] データベースを作成（migrate + seed）
call php artisan migrate:fresh --seed
if errorlevel 1 goto :error
echo.
echo [5/5] 画面用ファイルをビルド（ログイン画面に必要）
call npm install
call npm run build
echo.
echo ========================================
echo  完了！Herd のサイトをブラウザで開き直してください
echo  管理者: admin@example.com / password
echo ========================================
pause
exit /b 0
:error
echo.
echo エラーで止まりました。上の赤い文字をスクショして Muse に見せてください。
pause
exit /b 1
