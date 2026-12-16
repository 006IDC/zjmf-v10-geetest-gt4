# 极验 GT4 验证码 1.0.0 · 第二次发行

在 V10 登录、注册等入口接入极验 GT4。支持手机网络切换后的同一浏览器验证。
适用于智简魔方业务系统 V10 10.7.5 全新安装。需要极验账号和应用配置，当前仅支持单机文件缓存。

仅供全新安装。系统内版本为 1.0.0，已有站点请勿直接覆盖。

## 首次安装

下载 [geetest_captcha_v1.0.0_zjmf_v10_import.zip](https://github.com/006IDC/zjmf-v10-geetest-gt4/releases/download/v1.0.0-r2/geetest_captcha_v1.0.0_zjmf_v10_import.zip) 和 [SHA-256 校验文件](https://github.com/006IDC/zjmf-v10-geetest-gt4/releases/download/v1.0.0-r2/geetest_captcha_v1.0.0_SHA256SUMS.txt)。校验后解压到 `public/plugins/`，保留包内目录层级。确认 `public/plugins/captcha/geetest_captcha/GeetestCaptcha.php` 存在。

适用于 V10 10.7.5。先准备同一个极验应用的 Captcha ID 和 Captcha Key。当前只支持单台网站服务器使用 V10 自带的文件缓存。

[安装及使用说明](https://github.com/006IDC/zjmf-v10-geetest-gt4/releases/download/v1.0.0-r2/INSTALLATION.md)
