<?php

namespace Escorp\YmApiClient\Dto\Products;

use Escorp\YmApiClient\Exceptions\DtoMappingException;

/**
 * Информация о том, по каким моделям можно продавать товар, а по каким нельзя
 */
class OfferSellingProgramDTO {

    /**
     * Модель работы:
FBY — FBY.
FBS — FBS.
DBS — DBS.
EXPRESS — Экспресс.
LAAS — LaaS.
     * @var string
     */
    public string $sellingProgram;

    /**
     * Информация о доступности или недоступности. FINE — доступно. REJECT — недоступно.
     * @var string
     */
    public string $status;

    /**
     *
     * @param string $sellingProgram
     * @param string $status
     */
    function __construct(string $sellingProgram, string $status) {
        $this->sellingProgram = $sellingProgram;
        $this->status = $status;
    }

        /**
     *
     * @param array $data
     * @return self
     * @throws DtoMappingException
     */
    public static function fromArray(array $data): self
    {
        foreach (['sellingProgram', 'status'] as $key) {
            if (!array_key_exists($key, $data)) {
                throw new DtoMappingException("TimePeriodDTO: missing field '{$key}'");
            }
        }

        return new self(
            $data['sellingProgram'],
            $data['status']
        );
    }
}
