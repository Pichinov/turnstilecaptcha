# Captcha Turnstile

![Captcha Turnstile pour Dolibarr : la connexion protégée par Cloudflare Turnstile](img/readme-banner-fr.jpg)

**Remplacez le code à recopier de Dolibarr par Cloudflare Turnstile : gratuit, et le plus souvent invisible.**

✅ **Compatible avec Dolibarr 21 à 25** (25 vérifié sur sa version de développement) · PHP 7.4 ou plus récent avec l'extension curl · Aucun fichier de Dolibarr modifié : rien à refaire lors des mises à jour

Vos utilisateurs et vos visiteurs ne déchiffrent plus de lettres déformées. Turnstile vérifie en arrière-plan qu'un humain est là, et ne demande un clic qu'en cas de doute. Module gratuit, édité par Pichisoft. Projet indépendant, non affilié à Cloudflare.

## ✨ Pourquoi vous allez l'adopter

- **Plus de code à recopier.** La connexion et les formulaires publics restent protégés contre les robots, sans gêner personne.
- **Personne n'est bloqué.** Tant que les clés ne sont pas testées, le captcha classique de Dolibarr reste utilisé. Si votre serveur ne joint pas Cloudflare, le formulaire est accepté et c'est noté dans le journal (une option permet de bloquer à la place).
- **Formulaire par formulaire.** Activez ou coupez la protection de chaque formulaire, directement dans la configuration du module.
- **Un interrupteur de secours.** Une ligne dans `conf/conf.php` rétablit aussitôt le captcha classique.
- **Votre clé secrète est enregistrée chiffrée.**

## 👀 Voir en images

![Page de connexion de Dolibarr : Turnstile affiche une coche verte, aucun code à recopier](img/readme-login-fr.png)

![Formulaire public de création de ticket protégé par Turnstile](img/readme-forms-fr.png)

![Configuration du module : Turnstile choisi, un interrupteur par formulaire](img/readme-settings-fr.png)

👉 **[Essayez-le sur notre ERP de démo](https://demo.pichisoft.com/)** : identifiant `demo`, mot de passe `demo`. Sa page de connexion est protégée par Turnstile. Les données sont réinitialisées chaque nuit.

## 🧩 Formulaires pris en charge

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

## ⚙️ En place en cinq minutes

1. Dans Dolibarr, ouvrez **Accueil › Configuration › Modules/Applications › Déployer/installer un module externe** et envoyez le fichier du module.
2. Activez **Captcha Turnstile**, dans la famille *Pichisoft (Pichinov)*.
3. Sur le tableau de bord Cloudflare, créez un widget Turnstile gratuit avec le nom de domaine de votre Dolibarr.
4. Dans la configuration du module : collez les deux clés, cliquez sur **Tester**, puis sur **Utiliser Turnstile**.
5. Juste en dessous, activez les formulaires à protéger (mêmes réglages que Configuration › Sécurité › Captcha).

Sur une version de Dolibarr antérieure à 21, Dolibarr refuse d'activer le module : le cœur n'accepte d'autres captchas que depuis la version 21.

**Mise à jour depuis une version précédente :** désactivez puis réactivez le module, puis cliquez de nouveau sur **Utiliser Turnstile**.

## 🔒 Bloqué à la connexion ?

Ajoutez cette ligne à la fin de `htdocs/conf/conf.php`. Le captcha classique revient aussitôt :

```php
$turnstilecaptcha_rescue = 1;
```

Avant de supprimer le dossier du module, désactivez le module : il rend la main au captcha classique. Si le dossier a déjà été supprimé, mettez `standard` dans la constante `MAIN_SECURITY_ENABLECAPTCHA_HANDLER` (table `llx_const`).

## 🛡️ Bon à savoir

- **Données personnelles :** le navigateur du visiteur se connecte à Cloudflare, qui voit son adresse IP. À mentionner dans votre politique de confidentialité. En option, le module transmet aussi l'IP lors du contrôle (désactivé par défaut).
- **Content-Security-Policy :** si Dolibarr en impose une, autorisez `https://challenges.cloudflare.com` dans `script-src` et `frame-src`. La page de configuration le signale.
- Le module n'envoie rien à Pichisoft.

## 📖 Documentation

Installation, réglages et dépannage : tout est expliqué pas à pas dans la documentation.

👉 **[Lire la documentation](https://pichisoft.com/fr/documentation/turnstilecaptcha/)**

## 🛟 Support

Une question, une anomalie ? Écrivez-nous depuis l'onglet **[À propos](img/../admin/about.php)** de la configuration du module, ou sur [pichisoft.com](https://pichisoft.com/fr/contact/).

## 🦁 Découvrez nos autres modules

Pichisoft conçoit des modules Dolibarr pensés pour durer, et nous les utilisons chaque jour dans nos propres entreprises.

👉 **[Voir tous les modules Pichisoft](https://pichisoft.com/fr/modules/)**

---

Captcha Turnstile est un module gratuit édité par [Pichisoft](https://pichisoft.com) sous licence GPL v3 (ou ultérieure). Cloudflare et Turnstile sont des marques de Cloudflare, Inc.
