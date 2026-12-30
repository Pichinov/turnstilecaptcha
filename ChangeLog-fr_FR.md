# Captcha Turnstile — Journal des versions

## Version 1.1.1 – 30 décembre 2026

**Améliorations**
- Identifiant de module définitif, 210500, réservé pour la diffusion sur le Dolistore. Après la mise à jour, désactivez puis réactivez le module, puis cliquez de nouveau sur **Utiliser Turnstile**.

## Version 1.1.0 – 29 décembre 2026

**Nouveautés**
- Fonctionne à partir de Dolibarr 21 (au lieu de 23), jusqu'à Dolibarr 25.
- La création publique de ticket fonctionne avec Turnstile sous Dolibarr 21 et 22.
- Onglet À propos : informations sur le module, documentation et support.

**Améliorations**
- Le module rejoint la famille Pichisoft (Pichinov), avec l'icône Pichisoft.
- Nouvel identifiant de module, 500195 : le précédent était déjà utilisé par un autre module. Après la mise à jour, désactivez puis réactivez le module, puis cliquez de nouveau sur **Utiliser Turnstile**.
- La configuration ne liste que les formulaires qui existent dans votre version de Dolibarr.
- La désactivation du module ne rétablit le captcha classique que dans l'entité où il est désactivé et pour la valeur commune à toutes les entités : les autres entités gardent leur réglage.
- Les actions de la configuration sont mieux protégées.
- Libellés plus clairs pour les lecteurs d'écran dans la configuration.

## Version 1.0.0 – 23 décembre 2026

**Nouveautés**
- Captcha Cloudflare Turnstile pour la connexion, le mot de passe oublié, et les tickets, adhésions, dons et candidatures en ligne.
- Interrupteur par formulaire dans la configuration du module.
- Test des clés avant utilisation, retour automatique au captcha classique, mode de secours dans `conf.php`.
