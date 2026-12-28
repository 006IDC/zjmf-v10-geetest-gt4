# 智简魔方 V10 · 极验 GT4 验证码

在 V10 登录、注册等入口接入极验 GT4。支持手机网络切换后的同一浏览器验证。

适用版本 **V10 10.7.5** · 应用版本 **1.0.1** · 应用标识 `GeetestCaptcha` · [MIT 许可](LICENSE)

[智简魔方应用市场 #2856](https://my.idcsmart.com/shop/shop_detail.html?id=2856) · [下载首装包 1.0.1](https://github.com/006IDC/zjmf-v10-geetest-gt4/releases/download/v1.0.1/geetest_captcha_v1.0.1_zjmf_v10_import.zip) · [SHA-256 校验](https://github.com/006IDC/zjmf-v10-geetest-gt4/releases/download/v1.0.1/geetest_captcha_v1.0.1_SHA256SUMS.txt) · [提交问题](https://github.com/006IDC/zjmf-v10-geetest-gt4/issues)

当前已上架版本可从应用市场获取。1.0.1 正式发布后也可按下文手动安装 GitHub 首装包。两种方式任选一种。GitHub 自动生成的 Source code 压缩包仅供查阅源码。

1.0.1 候选尚待七项验收与发布，上述新版本下载链接发布后才生效。现有 1.0.0 站点请通过智简魔方官方升级入口获取兼容更新。

需要极验账号和应用配置，当前仅支持单机文件缓存。[安装说明](docs/INSTALLATION.md)

## 全新安装（GitHub 首装包）

先准备同一极验应用的 Captcha ID 和 Captcha Key。前台浏览器需允许本站 Cookie。

1. 点击上方的「下载首装包」，解压 `geetest_captcha_v1.0.1_zjmf_v10_import.zip`。
2. 找到解压后的 `captcha/geetest_captcha`，只把 **`geetest_captcha` 这个文件夹** 上传到 V10 站点的 `public/plugins/captcha/` 目录。
3. 打开 V10 后台的「验证码接口管理」，找到「极验行为验证第四代」，点击「安装」，再确认已启用。

## 让注册页显示极验

1. 在「验证码接口管理」打开「极验行为验证第四代」，填写同一应用的 ID 和 Key，保存。
2. 到 V10 安全设置里选择 `GeetestCaptcha`，开启要保护的场景，例如注册。保留原来已开启的保护。
3. 另开一个浏览器窗口，打开注册页，按提示触发验证。确认能完成验证后再退出原后台。

**只安装插件不会自动打开所有场景。没有出现验证时，先检查安全设置里选的是哪一种验证码。**

## 已安装站点如何升级

1. 确认站点已获授权，在 V10 后台打开「应用 → 应用列表 → 其他应用升级」。只选择标识为 `GeetestCaptcha`、支持当前版本升级且兼容本站的更高版本。
2. 没有更新提示时，请先核对授权、安装来源和版本。请勿直接覆盖、降级或卸载重装。自装版、改装版或来源不明的同名应用，请先确认迁移方案。
3. 升级前备份站点文件及数据库，先在测试站验证。通过上述入口升级后，确认后台显示目标版本。保留已登录的管理员会话，另开无痕窗口检查已启用场景的验证和登录回跳。

由[零零陆云计算](https://github.com/006IDC)独立维护。智简魔方和第三方组件按各自许可使用。
