<?php

namespace Escorp\YmApiClient\Dto\Products;

use Escorp\YmApiClient\Exceptions\DtoMappingException;

/**
 * Список магазинов, в которых размещен товар
 */
class OfferCampaignStatusDTO {

    /**
     * Идентификатор кампании (магазина)
     * @var int
     */
    public int $campaignId;

    /**
     * Статус товара:
PUBLISHED — Готов к продаже.
CHECKING — На проверке.
DISABLED_BY_PARTNER — Скрыт вами.
REJECTED_BY_MARKET — Отклонен.
DISABLED_AUTOMATICALLY — Исправьте ошибки.
CREATING_CARD — Создается карточка.
NO_CARD — Нужна карточка.
NO_STOCKS — Нет на складе.
ARCHIVED — В архиве.
READY_FOR_PUBLICATION — Магазин в процессе подключения.
     * @var string
     */
    public string $status;


    /**
     *
     * @param int $campaignId
     * @param string $status
     */
    function __construct(int $campaignId, string $status) {
        $this->campaignId = $campaignId;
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
        foreach (['campaignId', 'status'] as $key) {
            if (!array_key_exists($key, $data)) {
                throw new DtoMappingException("TimePeriodDTO: missing field '{$key}'");
            }
        }

        return new self(
            (int)$data['campaignId'],
            $data['status']
        );
    }
}
