# 前端优化记录

原文件都没动，压缩版是另外生成的。回滚就是把引用改回原文件，或者删掉多加的那行 link/script。

## 体积对比

| 文件 | 原始 | 压缩后 | 省了 |
|---|---:|---:|---:|
| 主题 `site.css` | 114.6 KB | 97.5 KB | 15.0% |
| 主题 `app.js` | 27.2 KB | 21.2 KB | 22.1% |

`app.min.js` 过了 `node --check`，CSS 括号配平也查过。

## 扫了一遍发现的问题

- `site.css`：36 个媒体查询，196 组重复选择器，8 处 `!important`。文件大主要大在这里，后面想瘦身先从合并重复规则下手，别一上来就拆文件。
- `app.js`：2 个 scroll 监听，没做节流。页面不长，暂时感觉不到，内容再多就该加 rAF 了。

## 后加的小优化

- `frontend-optimizations.css`：图片不溢出、键盘焦点环、触屏按钮至少 44px、表单字号 16px 防 iOS 放大、减少动画偏好。
- `lazy-media.js`：图片懒加载、视频不预加载。没引库，十几行。
- showcase 展示层见 README，这里不重复。

## 以后有空再做的

1. 照片转 WebP，配 srcset，img 写死宽高防抖动。
2. `site.css` 按页面拆，只加载当前页用到的。
3. 字体子集化或自托管，加 `font-display: swap`。
4. scroll/resize 监听加 rAF 节流。
5. 静态资源开 gzip/brotli，文件名带 hash，缓存拉长。
6. 视频加封面图，`preload="none"`。

## 靶场展示版

靶场前端（`lab.css`、`admin.css`、门户页）加了 showcase 展示层：深色门户、状态徽标、卡片网格，站内页保留业务站的浅色面貌只提质感。压缩版 `lab.min.css`、`admin.min.css` 与原文件并排，想换改引用就行。公开版只展示前端与架构，内部逻辑已省略。
