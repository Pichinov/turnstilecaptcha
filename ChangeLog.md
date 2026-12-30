# Turnstile Captcha — Changelog

## Version 1.1.1 – December 30, 2026

**Enhancements**
- Final module identifier, 210500, reserved for distribution on the Dolistore. After the upgrade, disable then enable the module, then click **Use Turnstile** again.

## Version 1.1.0 – December 29, 2026

**New features**
- Works from Dolibarr 21 (was 23), up to Dolibarr 25.
- Public ticket creation now works with Turnstile on Dolibarr 21 and 22.
- About tab: module information, documentation and support.

**Enhancements**
- The module now belongs to the Pichisoft (Pichinov) family, with the Pichisoft icon.
- New module identifier, 500195: the previous one was already used by another module. After the upgrade, disable then enable the module, then click **Use Turnstile** again.
- The settings only list the forms that exist in your version of Dolibarr.
- Disabling the module only restores the standard captcha in the entity where it is disabled and for the value shared by all entities: the other entities keep their setting.
- The settings actions are better protected.
- Clearer labels for screen readers in the settings.

## Version 1.0.0 – December 23, 2026

**New features**
- Cloudflare Turnstile captcha for the sign-in, the forgotten password, and the online tickets, memberships, donations and job applications.
- On/off switch for each form in the module settings.
- Keys tested before use, automatic fallback to the standard captcha, emergency mode in `conf.php`.
