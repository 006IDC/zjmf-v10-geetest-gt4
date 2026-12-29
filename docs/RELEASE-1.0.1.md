# 极验 GT4 验证码 1.0.1

调整验证、限流和超时参数的传递方式，保留原有场景设置与服务端校验。应用标识仍为 `GeetestCaptcha`。

## 全新安装

适用于智简魔方 V10 10.7.5。下载 [geetest_captcha_v1.0.1_zjmf_v10_import.zip](https://github.com/006IDC/zjmf-v10-geetest-gt4/releases/download/v1.0.1/geetest_captcha_v1.0.1_zjmf_v10_import.zip) 和 [SHA-256 校验文件](https://github.com/006IDC/zjmf-v10-geetest-gt4/releases/download/v1.0.1/geetest_captcha_v1.0.1_SHA256SUMS.txt)。校验后解压到 `public/plugins/`，保留包内目录层级。确认 `public/plugins/captcha/geetest_captcha/GeetestCaptcha.php` 存在。

## 从 1.0.0 升级

先备份站点文件和数据库，在智简魔方后台「应用 → 应用列表 → 其他应用升级」查看兼容更新。若未显示新版本，请等待官方渠道提供更新。请勿直接覆盖或卸载重装。

当前支持使用 V10 文件缓存的单机站点。请在测试站核对登录、注册场景和验证失败后的重试。

[安装说明](https://github.com/006IDC/zjmf-v10-geetest-gt4/releases/download/v1.0.1/INSTALLATION.md) · [兼容性](https://github.com/006IDC/zjmf-v10-geetest-gt4/releases/download/v1.0.1/COMPATIBILITY.md)
