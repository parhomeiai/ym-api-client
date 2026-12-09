<?php

namespace Escorp\YmApiClient\Dto\Products;

use Escorp\YmApiClient\Exceptions\DtoMappingException;

/**
 * Товарный код.
 */
class CommodityCodeDTO {

    /**
     * Товарный код
     * @var string
     */
    public string $code;

    /**
     * Тип товарного кода.
     * CUSTOMS_COMMODITY_CODE — код товара в единой Товарной номенклатуре внешнеэкономической деятельности (ТН ВЭД) — 10 или 14 цифр без пробелов.
IKPU_CODE — идентификационный код продукции и услуг (ИКПУ) в Узбекистане – 17 цифр без пробелов.
OKPD2_CODE — код по Общероссийскому классификатору продукции по видам экономической деятельности (ОКПД2) — 2, 3, 4, 5, 6 или 9 цифр, разделенных точками: XX, XX.X, XX.XX, XX.XX.X, XX.XX.XX или XX.XX.XX.XXX.
     *
     * @var string
     */
    public string $type;

    /**
     *
     * @param string $code
     * @param string $type
     */
    function __construct(string $code, string $type) {
        $this->code = $code;
        $this->type = $type;
    }

    /**
     *
     * @param array $data
     * @return self
     * @throws DtoMappingException
     */
    public static function fromArray(array $data): self
    {
        foreach (['code', 'type'] as $key) {
            if (!array_key_exists($key, $data)) {
                throw new DtoMappingException("CommodityCodeDTO: missing field '{$key}'");
            }
        }

        return new self(
            $data['code'],
            $data['type']
        );
    }
}
