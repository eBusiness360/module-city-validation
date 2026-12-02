<?php
/**
 * @author    eBusiness360 – Maxime LESGUILLIER aka Maxcode
 * @copyright Copyright © 2026 eBusiness360 – Maxime LESGUILLIER aka Maxcode. Tous droits réservés.
 * @license   Licence propriétaire — voir le fichier LICENSE
 * @package   Maxcode_CityValidation
 */
declare(strict_types=1);

namespace Maxcode\CityValidation\Model\Validator;

use Magento\Framework\Validator\AbstractValidator;

/**
 * Validateur de ville assoupli, branché à la place de celui du cœur (preference DI).
 *
 * Le validateur natif refuse tout caractère hors lettres, espaces, « - » et « ' ». Il bloque donc au
 * paiement des clients dont la ville enregistrée contient un chiffre, une barre oblique, des parenthèses,
 * une apostrophe typographique, un point ou une virgule. Celui-ci accepte ces caractères courants et garde
 * la limite de 100 caractères. Les caractères utiles à une injection (< > { } ; = " ` \ | ^ ~ $ % @ !)
 * et les caractères de contrôle restent refusés.
 */
class City extends AbstractValidator
{
    public const MAX_LENGTH = 100;

    /**
     * Lettres, marques (accents), chiffres, espaces horizontaux, puis : - ' ’ ‘ ´ ʼ . , / ( ) [ ] & ° _ * # :
     * Ancré de bout en bout (\z) : un saut de ligne final est refusé.
     */
    private const PATTERN = '/\A[\p{L}\p{M}\p{N}\p{Zs}\-\'’‘´ʼ.,\/()\[\]&°_*#:]+\z/u';

    /**
     * @param \Magento\Framework\DataObject|\Magento\Customer\Model\Customer|object $customer
     * @return bool
     */
    public function isValid($customer)
    {
        $this->_clearMessages();

        if (!$this->isValidCity($customer->getCity())) {
            $this->_addMessages([['city' => (string)__(
                'Invalid City. Please use letters, digits, spaces and - \' ’ . , / ( ) [ ] & ° _ * # : (100 characters maximum).'
            )]]);
        }

        return count($this->_messages) === 0;
    }

    /**
     * Une ville vide reste valide ici (l'obligation de la renseigner est gérée ailleurs, comme dans le cœur).
     *
     * @param mixed $cityValue
     * @return bool
     */
    public function isValidCity($cityValue): bool
    {
        if ($cityValue === null || $cityValue === '') {
            return true;
        }
        if (!is_string($cityValue)) {
            return false;
        }

        return mb_strlen($cityValue, 'UTF-8') <= self::MAX_LENGTH
            && preg_match(self::PATTERN, $cityValue) === 1;
    }
}
