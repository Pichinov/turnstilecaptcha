# Captcha Turnstile pour Dolibarr

Remplace le code à recopier de Dolibarr par **Cloudflare Turnstile** : gratuit, le plus souvent invisible.

Module libre (GPL v3 ou ultérieure), édité par [Pichinov](https://www.pichinov.com). Projet indépendant, non affilié à Cloudflare. *English below.*

## Installation

1. Dolibarr 21 ou plus récent (testé sur 21.0.4, 22.0.5, 23.0.4, 24.0.4, 25 bêta et develop), PHP 7.4 ou plus récent avec l'extension curl. Avant Dolibarr 21, le cœur ne permet pas d'ajouter un captcha.
2. Copier le dossier `turnstilecaptcha` dans `htdocs/custom/`, puis activer le module « Captcha Turnstile ».
3. Créer un widget Turnstile sur le tableau de bord Cloudflare, avec le nom de domaine du Dolibarr.
4. Dans la configuration du module : coller les deux clés, cliquer sur **Tester**, puis sur **Utiliser Turnstile**.
5. Juste en dessous, activer les formulaires à protéger (mêmes réglages que Configuration > Sécurité > Captcha).

Tant que les clés ne sont pas testées, le captcha classique de Dolibarr reste utilisé : une erreur de clé ne bloque personne.

## Formulaires

| Formulaire | Turnstile |
| --- | --- |
| Connexion à Dolibarr | oui (1) |
| Mot de passe oublié | oui (1) |
| Création publique de ticket | oui |
| Adhésion en ligne | oui à partir de Dolibarr 23 (captcha classique en 22) |
| Don en ligne | oui à partir de Dolibarr 23 (captcha classique en 22) |
| Candidature en ligne | oui (Dolibarr 23 et plus) |
| Formulaire public de contact (tiers) | non : Dolibarr y impose le captcha classique |
| Portail client (WebPortal) | non : Dolibarr y impose le captcha classique |

(1) Si un thème remplace la page et y affiche le captcha classique, c'est celui-ci qui est vérifié.

## Bloqué à la connexion ?

Ajouter cette ligne à la fin de `htdocs/conf/conf.php`. Le captcha classique revient aussitôt :

```php
$turnstilecaptcha_rescue = 1;
```

Avant de supprimer le dossier du module, désactiver le module : il rend la main au captcha classique. Si le dossier a déjà été supprimé, mettre `standard` dans la constante `MAIN_SECURITY_ENABLECAPTCHA_HANDLER` (table `llx_const`).

## Bon à savoir

- **Cloudflare injoignable** : si le serveur ne peut pas contacter Cloudflare, le formulaire est accepté et c'est noté dans le journal. Une option permet de bloquer à la place.
- **Données personnelles** : le navigateur du visiteur se connecte à Cloudflare, qui voit son adresse IP. À mentionner dans la politique de confidentialité.
- **Content-Security-Policy** : si Dolibarr en impose une, autoriser `https://challenges.cloudflare.com` dans `script-src` et `frame-src`. La page de configuration le signale.
- La clé secrète est enregistrée chiffrée.

## English

Replaces the code to copy of Dolibarr with **Cloudflare Turnstile**. Dolibarr 21+, PHP 7.4+ with curl. Independent project, not affiliated with Cloudflare.

1. Copy the folder `turnstilecaptcha` into `htdocs/custom/` and enable the module.
2. Create a Turnstile widget in the Cloudflare dashboard with the domain name of your Dolibarr.
3. In the setup of the module: paste both keys, click **Test**, then **Use Turnstile**.
4. Just below, switch on the forms to protect (same settings as Setup > Security > Captcha).

Until the keys are tested, the standard captcha stays in use. The public third-party form and WebPortal always use the standard captcha, because Dolibarr imposes it there.

Locked out? Add `$turnstilecaptcha_rescue = 1;` at the end of `htdocs/conf/conf.php`: the standard captcha is back at once.
