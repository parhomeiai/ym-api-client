<?php

namespace Escorp\YmApiClient\Dto\Products;

use Escorp\YmApiClient\Dto\YmApiResponseDto;

use Escorp\YmApiClient\Dto\Pages\PagingDTO;

/**
 * Ответ на запрос Информация о товарах в каталоге
 *
 * Используется в endpoint:
 * POST https://api.partner.market.yandex.ru/v2/businesses/{businessId}/offer-mappings
 */
class OfferMappingsResponse extends YmApiResponseDto
{
    /**
     *
     * @var string|null
     */
    public ?string $status;

    /**
     *
     * @var PagingDTO|null
     */
    public ?PagingDTO $paging;

    /**
     *
     * @var array | \Escorp\YmApiClient\Dto\Products\OfferMappingDTO[]
     */
    public array $offerMappings = [];


    public static function fromArray(array $response): self
    {
        $ymApiResponseDto = parent::fromArray($response);

        $dto = new self($ymApiResponseDto->data);

        $dto->status = $response['status'] ?? null;

        foreach($response['result']['offerMappings'] ?? [] as $item){
            $dto->offerMappings[] = OfferMappingDTO::fromArray($item);
        }

        if(isset($response['result']['paging'])){
            $dto->paging = PagingDTO::fromArray($response['result']['paging']);
        }

        return $dto;
    }


}
