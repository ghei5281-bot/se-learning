=== 霞拔农场核心修复 ===
Contributors: xiaba-farm
Tags: forms, guestbook, navigation
Requires at least: 6.0
Tested up to: 7.1.5
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later

表单复活与落库（留言/询盘）、留言审核发布、二级导航悬停交互。

== Description ==

背景：批量写库导入正文时，wp_kses_post 把 form/input/select/option 标签剥掉，
全站 8 个表单只剩残骸；二级导航 hover 展开被按钮与菜单之间 8px 缺口断链。

本插件做三件事：
1. 运行时把正文里的表单残骸替换为完整表单（数据库正文不动），提交经 admin-ajax
   落库：留言进「庄园留言」（待审核），询价/预约/证照/供货进「客户询盘」。
   防护：nonce + 蜜罐 + 同 IP 30 秒限频 + 必填与长度校验 + 照片类型/大小/数量校验。
2. 留言审核发布：后台写「庄主回复」，发布后展示在 /talk/ 页；联系方式永不公开；
   照片审核通过前为 private，随发布自动公开。硬编码的三条演示留言被真实数据替代。
3. 二级导航：桌面悬停直达（意图延迟 + 收起宽限 + hover 桥补 8px 缺口），
   触屏点击与键盘操作保留。

纯增量：不改主题文件、不改数据库正文。停用插件即完全回滚。

== Changelog ==

= 1.0.0 =
* 首次发布。