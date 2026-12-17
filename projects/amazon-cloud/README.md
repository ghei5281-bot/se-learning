# 牛场官网 + 教学靶场（脱敏展示版）

自己练手做的站，代码整理出来留着看、也方便以后改：

- `cattle-farm-site/` — 牛场官网，WordPress 主题 `xiaba-farm` + 插件 `xb-farm-core`，卖牛肉和茶油，带询价单
- `security-lab/` — 教学靶场展示版，见文末说明

这份是脱敏过的：服务器地址、域名、电话、邮箱、密码、备案号全换成了占位符。图片视频没带进来，密钥、归档、测试产物也没带。所以直接部署会缺图，跑之前先把占位符换成自己的。

## 占位符在哪

全局搜这些词，逐个换掉（真实值别提交进仓库）：

`YOUR_SERVER_IP`、`example.com`、`YOUR_PHONE`、`admin@example.com`、`YOUR_ICP_NUMBER`、`YOUR_LICENSE_NUMBER`、`CHANGE_ME`


## 展示层（showcase）怎么接

这次加了一层展示样式，都是新增文件，没改原来的业务代码。

牛场官网，在主题 `functions.php` 的 `xb_assets()` 里，排在 `xb-site` 后面入队：

```php
wp_enqueue_style( 'xb-showcase', get_template_directory_uri() . '/assets/showcase.css', array( 'xb-site' ), $ver );
wp_enqueue_script( 'xb-showcase', get_template_directory_uri() . '/assets/showcase.js', array( 'xb-app' ), $ver, true );
```


回滚很简单：把上面几行删掉就行，文件留着不碍事。`frontend-optimizations.css` 和 `lazy-media.js` 是之前加的通用小优化，同样是可选的，引用方式见文件头注释。压缩版（`site.min.css`、`app.min.js`）和原文件并排放在一起，想换就改引用路径。

## 预览

`preview/` 里有一页静态预览，双击就能打开，不用起服务：

- `preview/cattle-preview.html` — 官网首页的样子
- `preview/lab-preview.html` — 靶场门户和站内页的样子

图片是渐变占位，正式站的图没带进来，看版式和配色就好。

## 教学靶场（展示版）

`security-lab/` 是我自己做的网络安全教学靶场的前端与架构展示：

- `security-lab/lab-sim/` — 仿真业务站（PHP + SQLite）的前端样式、页面外壳和门户页，外加 Docker 编排示例
- `security-lab/lab/` — 开源练习镜像的统一入口编排示例（认证 + 反向代理）

这是严格脱敏的展示版：种子账号、关卡编号、判定逻辑和部署参数都已省略或换成占位符，完整版只在本地教学环境运行，照着这份代码部署不出可用的靶场。它主要用来看前端结构、页面组织和容器编排思路。

预览页 `preview/lab-preview.html` 可以直接打开看门户和站内页的样子。
