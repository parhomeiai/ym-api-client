<?php

namespace Escorp\YmApiClient\Dto\Products;

use InvalidArgumentException;

/**
 * Карточка товара для редактирования
 */
class OfferUpdateDto
{
    /**
     * Артикул WB
     * @var int
     */
    private string $offerId;

    /**
     * Продавец будет маркировать товар в системе «Честный ЗНАК»
     * @var string
     */
    private bool $markingDeclared = false;

    /**
     *
     * @param string $offerId
     * @param bool $markingDeclared
     */
    function __construct(string $offerId, bool $markingDeclared) {
        $this->offerId = $offerId;
        $this->markingDeclared = $markingDeclared;
    }

    function setOfferId(string $offerId): void {
        $this->offerId = $offerId;
    }

    function setMarkingDeclared(bool $markingDeclared): void {
        $this->markingDeclared = $markingDeclared;
    }

    function getOfferId(): string {
        return $this->offerId;
    }

    function getMarkingDeclared(): bool {
        return $this->markingDeclared;
    }

    public function toArray(): array
    {
        return [
            'offer' => array_filter([
                'offerId' => $this->offerId,
                'markingDeclared' => $this->markingDeclared,
            ], fn($v) => $v !== null),
            //'mapping' => ['marketSku' => 1]
        ];
    }
}
