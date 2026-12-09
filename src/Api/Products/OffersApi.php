<?php

namespace Escorp\YmApiClient\Api\Products;

use Escorp\YmApiClient\Api\AbstractYmApi;

use Escorp\YmApiClient\Dto\Products\OfferMappingsResponse;
use Escorp\YmApiClient\Dto\Products\OfferUpdateDto;

use InvalidArgumentException;

/**
 * Товары
 */
class OffersApi extends AbstractYmApi
{

    /**
     * Информация о товарах в каталоге постранично https://yandex.ru/dev/market/partner-api/doc/ru/reference/business-offer-mappings/getOfferMappings
     *
     * @param int $businessId
     * @param array|null $filter
     * @param string|null $pageToken
     * @param int $limit
     * @param string $language
     * @return OfferMappingsResponse
     */
    public function offerMappingsBusinesses(int $businessId, ?array $filter = null, ?string $pageToken = null, int $limit = 100, string $language = 'RU'): OfferMappingsResponse
    {
        $url = $this->baseUrl . '/v2/businesses/' . $businessId . '/offer-mappings';

        $query = ['language' => $language];

        if(!isset($filter['offerIds'])){
            $query['pageToken'] = $pageToken;
            $query['limit'] = $limit;
        }

        $response = $this->request('POST', $url, [
                'query' => $query,
                'json' => $filter
            ]);

        return OfferMappingsResponse::fromArray($response);
    }

    /**
     * Информация о товарах в каталоге полностью
     *
     * @param int $businessId
     * @param array|null $filter
     * @param string $language
     * @return array | \Escorp\YmApiClient\Dto\Products\OfferMappingDTO[]
     */
    public function offerMappingsBusinessesBatch(int $businessId, ?array $filter = null, string $language = 'RU'): array
    {
        $result = [];
        $nexPage = '';

        do{
            $offerMappingsResponse = $this->offerMappingsBusinesses($businessId, $filter, $nexPage, 100, $language);

            $result = array_merge($result, $offerMappingsResponse->offerMappings);

            $nexPage = null;
            if($offerMappingsResponse->paging){
                $nexPage = $offerMappingsResponse->paging->nextPageToken;
            }

            usleep(100_000);
        }while($nexPage);

        return $result;
    }


    /**
     * Добавление товаров в каталог и изменение информации о них https://yandex.ru/dev/market/partner-api/doc/ru/reference/business-offer-mappings/updateOfferMappings
     *
     * @param int $businessId
     * @param array $offers
     * @param string $language
     * @return type
     */
    public function offersMappingsUpdate(int $businessId, array $offers, bool $onlyPartnerMediaContent = false, string $language = 'RU')
    {
        foreach ($offers as $o) {
            if (!$o instanceof OfferUpdateDto) {
                throw new InvalidArgumentException('offers must contain OfferUpdateDto');
            }
        }

        $url = $this->baseUrl . '/v2/businesses/' . $businessId . '/offer-mappings/update';

        $response = $this->request('POST', $url, [
                'query' => ['language' => $language],
                'json' => [
                    'offerMappings' => array_map(function(OfferUpdateDto $offer){return $offer->toArray();}, $offers),
                    'onlyPartnerMediaContent' => $onlyPartnerMediaContent
                ]
            ]);

        return $response;
    }


}
