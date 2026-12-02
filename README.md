# Maxcode City Validation for Magento 2

**English** · [Français](#français)

Relaxes the city validation of Magento 2 customer addresses, so that a customer is no longer blocked at the last
step of checkout by an "Invalid City" error because of a digit, a `/`, parentheses, a typographic apostrophe, a
period or a comma in the city saved in their account.

## The problem

Magento 2.4.8 validates the city with `Magento\Customer\Model\Validator\City`, which only allows letters, spaces,
`-` and `'`. The rule is checked:

- when an address is saved (storefront, admin, import, API);
- again **at order placement**, on the address **saved in the customer account** (not on the quote address).

Addresses saved before the rule existed, or entered through a path that did not check it, therefore stay in the
database and block the customer later, even when the cart and the checkout form look correct. The error is
`Invalid City. Please use A-Z, a-z, 0-9, -, ', spaces`: it is hard-coded (not translatable) and wrongly mentions
`0-9`, which the rule does not accept.

| City | Magento core | With this module |
|---|---|---|
| `Lyon`, `Saint-Étienne`, `L'Isle-d'Abeau` | accepted | accepted |
| `L’Haÿ-les-Roses` (typographic apostrophe) | **refused** | accepted |
| `Paris (75)`, `Vacheresse / France` | **refused** | accepted |
| `75015 Paris`, `Lille Cedex 9` | **refused** | accepted |
| `St. Denis`, `Nice, France`, `[78310] Maurepas` | **refused** | accepted |
| `<script>alert(1)</script>`, `{{config path="x"}}` | refused | refused |
| a city of more than 100 characters, a city with a line break | refused | refused |

## What it does

- Replaces the core city validator with a relaxed one, through a DI `preference`. Nothing else is touched.
- Accepts letters (any script), accents, digits, spaces and `- ' ’ ‘ ´ ʼ . , / ( ) [ ] & ° _ * # :`, up to 100
  characters.
- Keeps refusing the characters useful for injection (`< > { } ; = " ` \ | ^ ~ $ % @ !`) and control
  characters (line break, tab, null byte).
- An empty city stays valid for this validator, as in the core (whether the field is required is decided
  elsewhere).
- The error message is translatable (`en_US` and `fr_FR` provided) and lists what is accepted.
- No setting, no database table, no core override, no data migration. Existing addresses are not modified.

## Requirements and installation

Magento Open Source / Adobe Commerce **2.4.8 or later**, PHP 8.2 to 8.4.

```bash
composer require maxcode/module-city-validation
bin/magento module:enable Maxcode_CityValidation
bin/magento setup:upgrade
bin/magento cache:flush
```

In production mode, also run `bin/magento setup:di:compile` as usual. To remove the module, disable it with
`bin/magento module:disable Maxcode_CityValidation` and run `composer remove maxcode/module-city-validation`:
the core validator is back immediately.

## How it works

`etc/di.xml` declares a preference from `Magento\Customer\Model\Validator\City` to
`Maxcode\CityValidation\Model\Validator\City`. The core wires its validator in
`Magento_Customer/etc/validation.xml` (`city_validator` constraint of the `customer_address` entity), and the
object manager hands out the replacement wherever that class is requested: address save, `CustomerManagement`
at order placement, API.

The new pattern is anchored from start to end (the core one is not), so the whole value is checked and not just
its first matching part.

## Limits

- The module does not clean existing addresses; it only stops them from blocking. Cities that are really
  wrong (for example a stray `<` or `▾`) are still refused and must be corrected by the customer or in the admin.
- If another module also replaces `Magento\Customer\Model\Validator\City`, only one preference wins: check the
  module load order (`Maxcode_CityValidation` loads after `Magento_Customer`).

## Tests

Unit: `vendor/bin/phpunit -c app/code/Maxcode/CityValidation/dev/phpunit.xml` (from the Magento root, with the
module in `app/code/Maxcode/CityValidation`). 33 tests cover accepted cities, refused cities (injection
strings, control characters, length), empty values and message reset between calls.

## License

Proprietary: see the `LICENSE` file.

---

## Français

Assouplit la validation de la ville des adresses clients de Magento 2 : un client n'est plus bloqué à la dernière
étape du paiement par une erreur « Invalid City » à cause d'un chiffre, d'une barre oblique `/`, de parenthèses,
d'une apostrophe typographique, d'un point ou d'une virgule dans la ville enregistrée dans son compte.

### Le problème

Magento 2.4.8 valide la ville avec `Magento\Customer\Model\Validator\City`, qui n'accepte que les lettres, les
espaces, `-` et `'`. La règle est contrôlée :

- à l'enregistrement d'une adresse (boutique, admin, import, API) ;
- de nouveau **au moment de la commande**, sur l'adresse **enregistrée dans le compte du client** (et non sur
  l'adresse du panier).

Les adresses enregistrées avant l'existence de la règle, ou saisies par un chemin qui ne la contrôlait pas,
restent donc en base et bloquent le client plus tard, même quand le panier et le formulaire semblent corrects.
L'erreur est `Invalid City. Please use A-Z, a-z, 0-9, -, ', spaces` : écrite en dur (non traduisible), elle
annonce à tort `0-9`, que la règle n'accepte pas.

| Ville | Cœur Magento | Avec ce module |
|---|---|---|
| `Lyon`, `Saint-Étienne`, `L'Isle-d'Abeau` | acceptée | acceptée |
| `L’Haÿ-les-Roses` (apostrophe typographique) | **refusée** | acceptée |
| `Paris (75)`, `Vacheresse / France` | **refusée** | acceptée |
| `75015 Paris`, `Lille Cedex 9` | **refusée** | acceptée |
| `St. Denis`, `Nice, France`, `[78310] Maurepas` | **refusée** | acceptée |
| `<script>alert(1)</script>`, `{{config path="x"}}` | refusée | refusée |
| plus de 100 caractères, saut de ligne | refusée | refusée |

### Ce que fait le module

- Remplace le validateur de ville du cœur par un validateur assoupli, via une `preference` DI. Rien d'autre
  n'est touché.
- Accepte les lettres (tout alphabet), les accents, les chiffres, les espaces et
  `- ' ’ ‘ ´ ʼ . , / ( ) [ ] & ° _ * # :`, dans la limite de 100 caractères.
- Continue de refuser les caractères utiles à une injection (`< > { } ; = " ` \ | ^ ~ $ % @ !`) et les
  caractères de contrôle (saut de ligne, tabulation, octet nul).
- Une ville vide reste valide pour ce validateur, comme dans le cœur (l'obligation de la renseigner se règle
  ailleurs).
- Message d'erreur traduisible (`en_US` et `fr_FR` fournis), qui indique ce qui est accepté.
- Aucun réglage, aucune table, aucune réécriture du cœur, aucune migration de données. Les adresses existantes
  ne sont pas modifiées.

### Prérequis et installation

Magento Open Source / Adobe Commerce **2.4.8 ou plus**, PHP 8.2 à 8.4.

```bash
composer require maxcode/module-city-validation
bin/magento module:enable Maxcode_CityValidation
bin/magento setup:upgrade
bin/magento cache:flush
```

En mode production, lancez aussi `bin/magento setup:di:compile` comme d'habitude. Pour retirer le module :
`bin/magento module:disable Maxcode_CityValidation` puis `composer remove maxcode/module-city-validation` ; le
validateur du cœur est de nouveau actif immédiatement.

### Fonctionnement

`etc/di.xml` déclare une préférence de `Magento\Customer\Model\Validator\City` vers
`Maxcode\CityValidation\Model\Validator\City`. Le cœur branche son validateur dans
`Magento_Customer/etc/validation.xml` (contrainte `city_validator` de l'entité `customer_address`) et le
gestionnaire d'objets fournit le remplaçant partout où cette classe est demandée : enregistrement d'adresse,
`CustomerManagement` à la commande, API.

Le nouveau motif est ancré du début à la fin (celui du cœur ne l'est pas) : la valeur entière est contrôlée, et
non seulement sa première partie conforme.

### Limites

- Le module ne nettoie pas les adresses existantes : il les empêche seulement de bloquer. Les villes vraiment
  erronées (par exemple un `<` ou un `▾` égaré) restent refusées et doivent être corrigées par le client ou dans
  l'admin.
- Si un autre module remplace aussi `Magento\Customer\Model\Validator\City`, une seule préférence l'emporte :
  vérifiez l'ordre de chargement (`Maxcode_CityValidation` se charge après `Magento_Customer`).

### Tests

Unitaires : `vendor/bin/phpunit -c app/code/Maxcode/CityValidation/dev/phpunit.xml` (depuis la racine Magento,
le module étant dans `app/code/Maxcode/CityValidation`). 33 tests couvrent les villes acceptées, les villes
refusées (chaînes d'injection, caractères de contrôle, longueur), les valeurs vides et la remise à zéro des
messages entre deux appels.

### Licence

Propriétaire : voir le fichier `LICENSE`.
