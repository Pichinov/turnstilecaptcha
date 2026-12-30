# Turnstile Captcha

![Turnstile Captcha for Dolibarr: the sign-in protected by Cloudflare Turnstile](img/readme-banner-en.jpg)

**Replace Dolibarr's code-to-type-in captcha with Cloudflare Turnstile: free, and most of the time invisible.**

✅ **Compatible with Dolibarr 21 to 25** (25 checked on its development version) · PHP 7.4 or later with the curl extension · No Dolibarr file modified: nothing to redo when you upgrade

Your users and visitors no longer squint at distorted letters. Turnstile checks in the background that a human is there, and only asks for a click when in doubt. Free module, published by Pichisoft. Independent project, not affiliated with Cloudflare.

## ✨ Why you will love it

- **No more code to type in.** The sign-in and the public forms stay protected against robots, without bothering people.
- **Nobody gets locked out.** As long as the keys are not tested, Dolibarr's standard captcha stays in use. If your server cannot reach Cloudflare, the form is accepted and it is logged (an option blocks instead).
- **Form by form.** Switch the protection on or off for each form, right from the module settings.
- **An emergency switch.** One line in `conf/conf.php` brings back the standard captcha at once.
- **Your secret key is stored encrypted.**

## 👀 See it in action

![Dolibarr sign-in page: Turnstile shows a green check mark, no code to type in](img/readme-login-en.png)

![Public ticket form protected by Turnstile](img/readme-forms-en.png)

![Module settings: Turnstile chosen, one switch per form](img/readme-settings-en.png)

👉 **[Try it on our demo ERP](https://demo.pichisoft.com/)**: login `demo`, password `demo`. Its sign-in page is protected by Turnstile. The data is reset every night.

## 🧩 Supported forms

| Form | Turnstile |
| --- | --- |
| Sign-in to Dolibarr | yes (1) |
| Forgotten password | yes (1) |
| Public ticket creation | yes |
| Online membership | yes from Dolibarr 23 (standard captcha in 22) |
| Online donation | yes from Dolibarr 23 (standard captcha in 22) |
| Online job application | yes (Dolibarr 23 and later) |
| Public contact form (third party) | no: Dolibarr imposes its standard captcha there |
| Customer portal (WebPortal) | no: Dolibarr imposes its standard captcha there |

(1) If a theme replaces the page and shows the standard captcha there, that one is checked.

## ⚙️ Up and running in five minutes

1. In Dolibarr, open **Home › Setup › Modules/Applications › Deploy/install external module** and upload the module file.
2. Enable **Turnstile Captcha**, in the *Pichisoft (Pichinov)* family.
3. In the Cloudflare dashboard, create a free Turnstile widget with the domain name of your Dolibarr.
4. In the module settings: paste both keys, click **Test**, then **Use Turnstile**.
5. Just below, switch on the forms to protect (same settings as Setup › Security › Captcha).

On a Dolibarr version older than 21, Dolibarr refuses to enable the module: the core only accepts other captchas since version 21.

**Upgrading from an earlier version:** disable then enable the module, then click **Use Turnstile** again.

## 🔒 Locked out of the sign-in?

Add this line at the end of `htdocs/conf/conf.php`. The standard captcha is back at once:

```php
$turnstilecaptcha_rescue = 1;
```

Before deleting the module folder, disable the module: it gives the standard captcha back. If the folder is already deleted, put `standard` in the constant `MAIN_SECURITY_ENABLECAPTCHA_HANDLER` (table `llx_const`).

## 🛡️ Good to know

- **Personal data:** the visitor's browser connects to Cloudflare, which sees their IP address. Mention it in your privacy policy. Optionally, the module also sends the IP with the check (off by default).
- **Content-Security-Policy:** if Dolibarr enforces one, allow `https://challenges.cloudflare.com` in `script-src` and `frame-src`. The settings page tells you.
- The module sends nothing to Pichisoft.

## 📖 Documentation

Installation, settings and troubleshooting: everything is explained step by step in the documentation.

👉 **[Read the documentation](https://pichisoft.com/documentation/turnstilecaptcha/)**

## 🛟 Support

A question, an issue? Reach us from the **[About](img/../admin/about.php)** tab of the module settings, or on [pichisoft.com](https://pichisoft.com/contact/).

## 🦁 Discover our other modules

Pichisoft designs Dolibarr modules made to last, and we use them every day in our own companies.

👉 **[Browse all Pichisoft modules](https://pichisoft.com/modules/)**

---

Turnstile Captcha is a free module published by [Pichisoft](https://pichisoft.com) under the GPL v3 licence (or later). Cloudflare and Turnstile are trademarks of Cloudflare, Inc.
