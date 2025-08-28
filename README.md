### slim4 + vue + vue-router + vuetify
適当にphp + vueでなんか作るときの
Laraなんとか使うまでもないよなあって時使ってるテンプレ

初期
```
cp .env.example .env
composer i
cd src/vue
npm i
```

テスト
```
// php
php -S localhost:8080 -t public

// vue
cd src/vue
npm run dev
```

仕様
```
src/vueディレクトリでnpm run buildしたら
publicにindex.htmlとか作られる

.env ... db設定
model ... Eloquent
src/routes ... router
src/Controllers ... controller
```
