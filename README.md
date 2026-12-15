# 智简魔方 V10 · 极验 GT4 验证码

在 V10 的登录、注册等页面使用极验第四代人机验证。管理员可以选择哪些操作需要验证。

**[下载极验 GT4 验证码 1.0.0 安装包（ZIP）](https://github.com/006IDC/zjmf-v10-geetest-gt4/releases/download/v1.0.0/geetest_captcha_v1.0.0_zjmf_v10_import.zip)**　[详细安装说明](docs/INSTALLATION.md)　[版本说明](docs/RELEASE-1.0.0.md)

适用于 V10 10.7.5。先准备同一个极验应用的 Captcha ID 和 Captcha Key。当前只支持单台网站服务器使用 V10 自带的文件缓存。

## 第一次安装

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
