# 智简魔方 V10 · 极验 GT4 验证码

在 V10 登录、注册等入口接入极验 GT4。支持手机网络切换后的同一浏览器验证。

适用于智简魔方业务系统 V10 10.7.5 全新安装。需要极验账号和应用配置，当前仅支持单机文件缓存。

**[下载 GitHub 安装包 1.0.0-r2（ZIP）](https://github.com/006IDC/zjmf-v10-geetest-gt4/releases/download/v1.0.0-r2/geetest_captcha_v1.0.0_zjmf_v10_import.zip)** · [安装说明](docs/INSTALLATION.md) · [提交问题](https://github.com/006IDC/zjmf-v10-geetest-gt4/issues/new) · [官网](https://www.006idc.cn/)

本包适用于 V10 10.7.5 全新安装。r2 是本次发行批次，系统内版本号仍为 1.0.0。已有同名插件请勿直接覆盖。

## 第一次安装

先准备同一极验应用的 Captcha ID 和 Captcha Key。前台浏览器需允许本站 Cookie。

1. 点上面的下载链接，解压 `geetest_captcha_v1.0.0_zjmf_v10_import.zip`。如果从 GitHub 发行页下载，选同名文件，跳过 GitHub 自动生成的 Source code 压缩包。
2. 找到解压后的 `captcha/geetest_captcha`，只把 **`geetest_captcha` 这个文件夹** 上传到V10 网站根目录下的 `public/plugins/captcha/` 下。
3. 打开 V10 后台的「验证码接口管理」，找到「极验行为验证第四代」，点击「安装」，再确认已启用。

## 让注册页显示极验

1. 在「验证码接口管理」打开「极验行为验证第四代」，填写同一应用的 ID 和 Key，保存。
2. 到 V10 安全设置里选择 `GeetestCaptcha`，开启要保护的场景，例如注册。保留原来已开启的保护。
3. 另开一个浏览器窗口，打开注册页，按提示触发验证。确认能完成验证后再退出原后台。

**只安装插件不会自动打开所有场景。没有出现验证时，先检查安全设置里选的是哪一种验证码。**

## 已经装过同名插件的站点

适用于智简魔方 V10 10.7.5 全新安装。原开源版站点请勿直接覆盖、降级或先卸载再安装，以免影响已有数据和配置。如已装过同名插件，请保留原包并先备份站点及数据库。

[兼容说明](docs/COMPATIBILITY.md) · [MIT 许可](LICENSE) · [第三方声明](NOTICE.md) · [安全反馈](SECURITY.md)

由[零零陆云计算](https://github.com/006IDC)独立维护。智简魔方和第三方组件按各自许可使用。
