# 极验 GT4 验证码 1.0.0 安装与使用

在 V10 的登录、注册等页面使用极验第四代人机验证。管理员可以选择哪些操作需要验证。

[下载 geetest_captcha_v1.0.0_zjmf_v10_import.zip](https://github.com/006IDC/zjmf-v10-geetest-gt4/releases/download/v1.0.0-r2/geetest_captcha_v1.0.0_zjmf_v10_import.zip) · [下载校验文件](https://github.com/006IDC/zjmf-v10-geetest-gt4/releases/download/v1.0.0-r2/geetest_captcha_v1.0.0_SHA256SUMS.txt) · [适用环境](COMPATIBILITY.md)

## 首次安装

本文适用于智简魔方 V10 10.7.5。先准备同一个极验应用的 Captcha ID 和 Captcha Key。当前只支持单台网站服务器使用 V10 自带的文件缓存。

所有 PHP 进程要共用同一个本机 runtime 目录和 File 缓存。用反向代理时，需要正确配置 trusted_proxies。

1. 下载上面的 ZIP。要核对文件是否完整，可以计算 ZIP 的 SHA-256，和校验文件中对应的值比较。如果不同，请重新下载。
2. 在电脑上解压，打开 `captcha` 文件夹，找到 `geetest_captcha`。
3. 用服务器面板的文件管理器或 SFTP 打开 V10 网站根目录。这里应能看到 `config.php`、`vendor` 和 `public`。
4. 进入 `public/plugins/captcha/`，上传整个 `geetest_captcha` 文件夹。上传后应能找到下面这个文件。

   `public/plugins/captcha/geetest_captcha/GeetestCaptcha.php`

5. 登录 V10 后台，打开「验证码接口管理」，找到「极验行为验证第四代」，点击「安装」。如果状态是停用，再点「启用」。

**列表里找不到？** 先看上面的路径。有时解压工具会多套一层目录。不要把 ZIP 原封不动放到网站目录，也不要用 GitHub 的 Code → Download ZIP 源码包安装。

## 让注册页显示极验

1. 在「验证码接口管理」打开「极验行为验证第四代」，填写同一应用的 ID 和 Key，保存。
2. 到 V10 安全设置里选择 `GeetestCaptcha`，开启要保护的场景，例如注册。保留原来已开启的保护。
3. 另开一个浏览器窗口，打开注册页，按提示触发验证。确认能完成验证后再退出原后台。

只安装插件不会自动打开所有场景。没有出现验证时，先检查安全设置里选的是哪一种验证码。

首次设置要填写完整的 ID 和 Key。保存后不会显示原密钥，以后编辑留空会保留它。如果页面提示配置有误，检查两项是否属于同一个极验应用。

## 安装范围

适用于智简魔方 V10 10.7.5 全新安装。原开源版站点请勿直接覆盖、降级或先卸载再安装，以免影响已有数据和配置。如已装过同名插件，请保留原包并先备份站点及数据库。

## 停用和卸载

停用或卸载前，先在安全设置中切换到另一个已启用的验证码，例如 TpCaptcha。确认原来受保护的页面能正常验证，再移除极验。

确认处理完毕并备份后，到「验证码接口管理」找到「极验行为验证第四代」，先停用。确实不再使用时再点「卸载」。
