<?php

namespace Escorp\YmApiClient\Dto\Products;

use Escorp\YmApiClient\Exceptions\DtoMappingException;

/**
 * Состояние уцененного товара.
 */
class OfferConditionDTO {

    /**
     * Внешний вид товара: PERFECT — идеальный. EXCELLENT — отличный. GOOD — хороший. NOT_SPECIFIED — не выбран.
     * @var string|null
     */
    public ?string $quality;

    /**
     * Описание товара
     * @var string|null
     */
    public ?string $reason;

    /**
     * Тип уценки:
PREOWNED — бывший в употреблении товар, раньше принадлежал другому человеку.
SHOWCASESAMPLE — витринный образец.
REFURBISHED — повторная продажа товара.
REDUCTION — товар с дефектами.
RENOVATED — восстановленный товар.
NOT_SPECIFIED — не выбран.
REFURBISHED — специальное значение для одежды, обуви и аксессуаров. Используется только для уцененных товаров из этой категории. Другие значения для одежды, обуви и аксессуаров не используются.
     *
     * @var string|null
     */
    public ?string $type;

    /**
     *
     * @param string|null $quality
     * @param string|null $reason
     * @param string|null $type
     */
    function __construct(?string $quality, ?string $reason, ?string $type) {
        $this->quality = $quality;
        $this->reason = $reason;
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
        return new self(
            $data['quality'] ?? null,
            $data['reason'] ?? null,
            $data['type'] ?? null
        );
    }
}
