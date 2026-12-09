<?php

namespace Escorp\YmApiClient\Dto\Products;

use Escorp\YmApiClient\Exceptions\DtoMappingException;

/**
 * Возраст в заданных единицах измерения.
 */
class AgeDTO {

    /**
     * Единицы измерения возраста:YEAR — год. MONTH — месяц.
     * @var string
     */
    public string $ageUnit;

    /**
     * Значение
     * @var float
     */
    public float $value;

    /**
     *
     * @param string $ageUnit
     * @param float $value
     */
    function __construct(string $ageUnit, float $value) {
        $this->ageUnit = $ageUnit;
        $this->value = $value;
    }

    /**
     *
     * @param array $data
     * @return self
     * @throws DtoMappingException
     */
    public static function fromArray(array $data): self
    {
        foreach (['ageUnit', 'value'] as $key) {
            if (!array_key_exists($key, $data)) {
                throw new DtoMappingException("AgeDTO: missing field '{$key}'");
            }
        }

        return new self(
            $data['ageUnit'],
            (float)$data['value']
        );
    }
}
