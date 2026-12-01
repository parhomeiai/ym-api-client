<?php

namespace Escorp\YmApiClient\Dto\Orders;

use Escorp\YmApiClient\Dto\YmApiResponseDto;
use Escorp\YmApiClient\Dto\Pages\PagingDTO;

/**
 * Ответ на запрос Статусы проверки кодов маркировки
 *
 * Используется в endpoint:
 * POST https://api.partner.market.yandex.ru/v2/campaigns/{campaignId}/orders/{orderId}/identifiers/status
 */
class IdentifersStatusResponse extends YmApiResponseDto
{
    public ?string $status;

    public ?array $errors;

    /**
     *
     * @var array
     */
    public array $items = [];

    public static function fromArray(array $response): self
    {
        $ymApiResponseDto = parent::fromArray($response);

        $dto = new self($ymApiResponseDto->data);

        $dto->status = $response['status'] ?? null;
        $dto->errors = $response['errors'] ?? null;

        $items = $response['result']['items'] ?? [];

        foreach ($items as $item) {
            $dto->items[] = OrderItemValidationStatusDTO::fromArray($item);
        }

        return $dto;
    }
}
