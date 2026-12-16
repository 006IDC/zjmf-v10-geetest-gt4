# 极验 GT4 验证码 1.0.0

在 V10 的登录、注册等页面使用极验第四代人机验证。管理员可以选择哪些操作需要验证。

适用于智简魔方 V10 10.7.5 全新安装。原开源版站点请勿直接覆盖、降级或先卸载再安装，以免影响已有数据和配置。如已装过同名插件，请保留原包并先备份站点及数据库。

## 首次安装

下载 [geetest_captcha_v1.0.0_zjmf_v10_import.zip](https://github.com/006IDC/zjmf-v10-geetest-gt4/releases/download/v1.0.0-r2/geetest_captcha_v1.0.0_zjmf_v10_import.zip) 和 [SHA-256 校验文件](https://github.com/006IDC/zjmf-v10-geetest-gt4/releases/download/v1.0.0-r2/geetest_captcha_v1.0.0_SHA256SUMS.txt)。校验后解压到 `public/plugins/`，保留包内目录层级。确认 `public/plugins/captcha/geetest_captcha/GeetestCaptcha.php` 存在。

适用于 V10 10.7.5。先准备同一个极验应用的 Captcha ID 和 Captcha Key。当前只支持单台网站服务器使用 V10 自带的文件缓存。

[安装及使用说明](https://github.com/006IDC/zjmf-v10-geetest-gt4/releases/download/v1.0.0-r2/INSTALLATION.md)
