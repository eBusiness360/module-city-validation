# Changelog — Maxcode_CityValidation

Format [Keep a Changelog](https://keepachangelog.com/fr/1.1.0/), versions [SemVer](https://semver.org/lang/fr/).

## [1.0.0] - 2026-12-02 — Première version

### Ajouté
- Validateur de ville assoupli, branché à la place de `Magento\Customer\Model\Validator\City` (preference DI) :
  accepte lettres, accents, chiffres, espaces, `- ' ’ . , / ( ) [ ] & ° _ * # :` et garde la limite de 100 caractères.
- Les caractères utiles à une injection (`< > { } ; = " ` \ | ^ ~ $ % @ !`) et les caractères de contrôle
  (saut de ligne, tabulation, octet nul) restent refusés.
- Message d'erreur traduisible (le message natif est écrit en dur et annonce à tort « 0-9 »).
