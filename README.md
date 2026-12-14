# 石虎教學網站本機試跑

僅限本機及虛構資料。原專案沒有附原始資料庫。本版依 PHP 表單推導空白示範表，10 個國家的發展及保育指數均從 0 開始，沒有還原原始研究資料、計分規則或歷史紀錄。舊表單仍需進一步安全審查，請勿公開部署或匯入既有資料庫。登入使用雜湊密碼，不相容舊明文帳號。

先安裝 Docker Desktop（Linux 容器）或 Docker Engine 與 Compose v2.20+。網頁以 www-data 執行，啟動指令會等資料庫與註冊頁都就緒。在解壓根目錄首次建立一份 .env，請保留此檔，不要提交或共用。以下只會在檔案不存在時建立。

Windows 11 PowerShell

```powershell
if (!(Test-Path .env)) { "DB_PASSWORD=$([guid]::NewGuid().ToString('N'))" | Set-Content .env -Encoding ascii }
docker compose up --build -d --wait
```

Linux 或 macOS

```sh
test -e .env || (umask 077 && echo "DB_PASSWORD=$(openssl rand -hex 24)" > .env)
docker compose up --build -d --wait
```

請確認終端機沒有另設 DB_PASSWORD。初次下載和編譯 PHP mysqli 需要網路。開啟 http://127.0.0.1:8080/signup.php 註冊測試帳號，再從 /enter.php 登入。首頁為 / ，部分樣式依賴外部 CDN。檢查狀態用 docker compose ps，停止用 docker compose stop，重開用 docker compose up -d。資料保存在本機 Docker volume。不要刪除該 volume 或變更密碼檔。

如已有 PHP 8.4（mysqli、mysqlnd、session）和 MySQL 8.4，可另建空白 ncu_local 資料庫，匯入 local.sql，授權專用本機使用者。設定 DB_HOST、DB_PORT、DB_USER、DB_PASSWORD、DB_NAME 環境變數後執行 `php -S 127.0.0.1:8080 -t 石虎`。
