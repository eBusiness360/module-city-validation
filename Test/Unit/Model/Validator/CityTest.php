<?php
/**
 * @author    eBusiness360 – Maxime LESGUILLIER aka Maxcode
 * @copyright Copyright © 2026 eBusiness360 – Maxime LESGUILLIER aka Maxcode. Tous droits réservés.
 * @license   Licence propriétaire — voir le fichier LICENSE
 * @package   Maxcode_CityValidation
 */
declare(strict_types=1);

namespace Maxcode\CityValidation\Test\Unit\Model\Validator;

use Magento\Framework\DataObject;
use Maxcode\CityValidation\Model\Validator\City;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class CityTest extends TestCase
{
    /**
     * @return array<string, array{string}>
     */
    public static function acceptedCities(): array
    {
        return [
            'simple' => ['Lyon'],
            'accents' => ['Saint-Étienne'],
            'apostrophe droite' => ["L'Isle-d'Abeau"],
            'apostrophe typographique' => ['L’Haÿ-les-Roses'],
            'barre oblique' => ['Vacheresse / France'],
            'parentheses' => ['Paris (75)'],
            'chiffres' => ['Paris 15'],
            'code postal' => ['75015 Paris'],
            'point' => ['St. Denis'],
            'virgule' => ['Nice, France'],
            'crochets' => ['[78310] Maurepas'],
            'cedex' => ['Lille Cedex 9'],
            'caracteres non latins' => ['Αθήνα'],
            'cent caracteres' => [str_repeat('a', 100)],
            'vide' => [''],
        ];
    }

    /**
     * @return array<string, array{string}>
     */
    public static function refusedCities(): array
    {
        return [
            'balise' => ['<script>alert(1)</script>'],
            'attribut' => ['"><img src=x onerror=alert(1)>'],
            'accolades' => ['{{config path="x"}}'],
            'point-virgule' => ['Lyon; DROP TABLE x'],
            'egal' => ['a=b'],
            'antislash' => ['Lyon\\x'],
            'pipe' => ['a|b'],
            'dollar' => ['$ville'],
            'pourcent' => ['100%'],
            'arobase' => ['a@b'],
            'accent grave' => ['`ls`'],
            'retour a la ligne' => ["Lyon\nParis"],
            'saut de ligne final' => ["Lyon\n"],
            'tabulation' => ["Lyon\tParis"],
            'octet nul' => ["Lyon\0"],
            'plus de cent caracteres' => [str_repeat('a', 101)],
        ];
    }

    #[DataProvider('acceptedCities')]
    public function testAccepted(string $city): void
    {
        $validator = new City();

        self::assertTrue($validator->isValid(new DataObject(['city' => $city])));
        self::assertSame([], $validator->getMessages());
    }

    #[DataProvider('refusedCities')]
    public function testRefused(string $city): void
    {
        $validator = new City();

        self::assertFalse($validator->isValid(new DataObject(['city' => $city])));
        self::assertArrayHasKey('city', $validator->getMessages()[0]);
    }

    public function testNullCityIsValid(): void
    {
        self::assertTrue((new City())->isValid(new DataObject()));
    }

    public function testMessagesAreResetBetweenCalls(): void
    {
        $validator = new City();

        self::assertFalse($validator->isValid(new DataObject(['city' => '<b>'])));
        self::assertTrue($validator->isValid(new DataObject(['city' => 'Lyon'])));
        self::assertSame([], $validator->getMessages());
    }
}
