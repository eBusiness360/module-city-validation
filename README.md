# Maxcode City Validation for Magento 2

**English** · [Français](#français)

Magento 2.4.8 validates the city of a customer address with `Magento\Customer\Model\Validator\City`. It only
allows letters, spaces, `-` and `'`, and it runs again at order placement on the address **saved** in the
customer account. A customer whose saved city contains a digit, a `/`, parentheses, a typographic apostrophe
(`’`), a period or a comma (for example "Paris (75)" or "Vacheresse / France") is rejected with
"Invalid City" at the last step of checkout, even though the quote itself is fine.

## What it does

- Replaces the core city validator (DI preference) with a relaxed one.
- Accepts letters (any script), accents, digits, spaces and `- ' ’ ‘ ´ ʼ . , / ( ) [ ] & ° _ * # :`, up to 100
  characters.
- Still rejects characters useful for injection (`< > { } ; = " ` \ | ^ ~ $ % @ !`) and control characters
  (line break, tab, null byte).
- Translatable error message (the core one is hard-coded and wrongly mentions `0-9`).
- No setting, no database table, no core override.

## Requirements and installation

Magento Open Source / Adobe Commerce **2.4.8 or later**, PHP 8.2 to 8.4.

```bash
composer require maxcode/module-city-validation
bin/magento module:enable Maxcode_CityValidation
bin/magento setup:upgrade
```

## Tests

Unit: `vendor/bin/phpunit -c app/code/Maxcode/CityValidation/dev/phpunit.xml` (from the Magento root).

---

## Français

Magento 2.4.8 valide la ville d'une adresse client avec `Magento\Customer\Model\Validator\City`. Ce validateur
n'accepte que les lettres, les espaces, `-` et `'`, et il rejoue au moment de la commande sur l'adresse
**enregistrée** dans le compte du client. Un client dont la ville enregistrée contient un chiffre, une barre
oblique, des parenthèses, une apostrophe typographique (`’`), un point ou une virgule (par exemple
« Paris (75) » ou « Vacheresse / France ») est refusé avec « Invalid City » à la dernière étape du paiement,
alors que son panier est correct.

Ce module remplace ce validateur par un validateur assoupli : lettres (tout alphabet), accents, chiffres,
espaces et `- ' ’ ‘ ´ ʼ . , / ( ) [ ] & ° _ * # :`, 100 caractères au maximum. Les caractères utiles à une injection
(`< > { } ; = " ` \ | ^ ~ $ % @ !`) et les caractères de contrôle restent refusés. Le message d'erreur est
traduisible. Aucun réglage, aucune table, aucune réécriture du cœur.

Licence : voir le fichier `LICENSE`.
