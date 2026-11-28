=== WP DPE-GES ===
Contributors: sebastienrenaudeau
Tags: dpe, ges, diagnostic, energétique, émissions gaz effet de serre
Requires at least: 5.8
Tested up to: 7.1.5
Stable tag: 1.9.3
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Afficher le Diagnostic de Performance Énergétique (DPE) et/ou les émissions de Gaz à Effet de Serre (GES).

== Description ==

Ajoutez en toute décontraction le rapport énergétique DPE et GES d'un bien immobilier sur votre site.

Le résultat est entièrement généré en html/css, aucun javascript inutile, et offre un rendu idéal !

** COEFFICIENT ÉLECTRICITÉ 2026 **
Depuis le 1er janvier 2026, le facteur de conversion de l'électricité est passé de 2,3 à 1,9. Les seuils des lettres A à G ne changent pas. Saisissez l'énergie primaire déjà indiquée sur le DPE, ou sur l'attestation ADEME si l'étiquette a été mise à jour. Le plugin ne recalcule pas ce coefficient : il manque la part d'électricité du logement.

** PETITES SURFACES ET ALTITUDE **
Les seuils des logements de 40 m² ou moins, et ceux situés à 800 m ou plus en zone H1b, H1c ou H2d, sont appliqués dès que la surface, l'altitude et la zone sont renseignées. Sans surface, le barème des logements de plus de 40 m² est utilisé.

** DÉPENSES ANNUELLES **
Le shortcode et le bloc peuvent afficher la mention obligatoire des annonces : fourchette de coût et année de référence des prix. Les montants sont ceux du DPE, ils ne sont pas recalculés. La phrase complète reste visible sous la barre.

** GÉORISQUES **
La mention des risques, avec le lien vers georisques.gouv.fr, s'ajoute avec `georisques="true"` sur le shortcode, ou avec l'interrupteur du bloc. Elle n'est pas affichée tant qu'elle n'est pas demandée.

Shortcode unique : l'ajout de la date du diagnostic en paramètre du shortcode [dpeges] affiche l'ancien format si la date est valable et antérieure au 01/07/2021.
La date est acceptée au format AAAA-MM-JJ ou JJ/MM/AAAA. Une date illisible reste sur le barème en vigueur. Le filtre `wpdpeges_date_diagnostic` permet encore de convertir un format propre au site. Une meta se passe avec `date_diagnostic_meta_key`, pas dans `date_diagnostic`.

**NOUVEAU DPE 2021**
Cette extension prend en charge l'affichage des nouvelles étiquettes DPE 2021.

**COMPATIBLE GUTENBERG**
Vous pouvez créer un bloc DPE-GES depuis le nouvel éditeur Gutenberg encore plus facilement.

== Installation ==

= Méthode Administration WordPress =
1. Allez dans votre administration de Wordpress `Extensions > Ajouter`
2. Rechercher `WP DPE-GES` (utiliser le formulaire de recherche)
3. Cliquez sur le bouton Installer et activer de l'extension

= Méthode FTP =
1. Téléchargez le dossier complet `wp-dpe-ges` dans le répertoire `/wp-content/plugins/`
2. Activez l'extension depuis le menu 'Extension' dans WordPress

== Screenshots ==

1. Rendu html des diagnotics
2. Les boutons dans l'éditeur de texte facilite l'insertion des DPE/GES
3. Exemple de la fenètre de saisie de la valeur du DPE à insérer
4. Ajout du bloc DPE-GES depuis le nouvel éditeur Gutenberg
5. Paramétrage du bloc dans le nouvel éditeur Gutenberg
6. Une valeur vide affichera un DPE ou GES vierge

== Changelog ==
= 1.9.3 =
* La fourchette de dépenses s'affiche sur une barre, et la phrase réglementaire reste visible en dessous
* Le barème annonce la lettre et la valeur aux lecteurs d'écran
* Unités écrites kWh et kg CO2eq
* La feuille de style n'est chargée que lorsque le shortcode ou le bloc est affiché
* Mention Géorisques en option
* Exemple de date du diagnostic corrigé dans les réglages

= 1.9 =
* Classement aligné sur l'arrêté du 25 mars 2024 : double seuil, plancher entier, interpolation des surfaces décimales y compris au-dessus de 800 m
* Le coefficient électrique 1,9 du 1er janvier 2026 est documenté : les seuils A à G ne changent pas
* Étiquette vierge de nouveau visible quand le bien est soumis au diagnostic
* Mention « Passoire énergétique » pour les classes F et G
* Fourchette des dépenses annuelles d'énergie et année de référence des prix
* Bloc Gutenberg calculé avec les mêmes règles que le shortcode (surface, altitude, zone, date, coûts)
* Virgule décimale, valeur 0 et lettres minuscules acceptées
* Une date de diagnostic illisible ne bascule plus vers l'ancien barème

= 1.8 =
* Correction valeur GES pour la lettre D à 50 au lieu de 55 (merci à @paulherzlich)

= 1.7 =
* Corrections de sécurité
* Testé avec WP 6.8.1
* Correction erreur dans l'éditeur classique
* Correction erreur GES
* Correction pour les valeurs DPE 420 et GES 100

= 1.6 =
* Ajout du paramètre "not_subject" pour les biens non soumis au diagnostic
* Ajout des paramètres "date_diagnostic" et "date_diagnostic_meta_key"
* Ajout des paramètres "surface_value" et "surface_meta_key"
* Ajout des paramètres "altitude_value" et "altitude_meta_key"
* Ajout des paramètres "zone_climatique_value" et "zone_climatique_meta_key"
* Nouvelle fonction de recherche des lettres DPE et GES selon les seuils en fonction de la surface du bien, de l'altitude et de la zone climatique

= 1.5 =
* Retour du bouton dans l'éditeur classique
* Corrections CSS (desktop et mobile)
* Ajout de valeur dynamique via champs personnalisés (merci à @tsimmo pour la suggestion)

= 1.4 =
* Add new DPE 2021
* Fix Gutenberg issues
* Remove TinyMCE support

= 1.3 =
* Add blank DPE/GES if you set no value
* Add decimals values
* Add settings page to display shortcodes examples
* Fix compatibility with WooCommerce 3.8.0

= 1.2.1 =
* Fix css conflict

= 1.2 =
* Gutenberg compatible
* Fix css render

= 1.1 =
* Add French Translation

= 1.0 =
* Initial release.
