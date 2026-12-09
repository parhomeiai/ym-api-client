<?php

namespace Escorp\YmApiClient\Dto\Products;

use Escorp\YmApiClient\Exceptions\DtoMappingException;
use InvalidArgumentException;

/**
 * Основные параметры товара
 */
class OfferDTO {

    public array $data;

    /**
     * Ваш SKU
     * @var string
     */
    public string $offerId;

    /**
     * название
     * @var string|null
     */
    public ?string $name;

    /**
     * Идентификатор категории на Маркете, к которой вы относите свой товар
     * @var int|null
     */
    public ?int $marketCategoryId;

    /**
     * Категория товара в вашем магазине
     * @deprecated since 12.10.2026.
     * @var string|null
     */
    public ?string $category;

    /**
     * Ссылки на изображения товара
     * @var array
     */
    public array $pictures = [];

    /**
     * Ссылки (URL) на видео товара.
     * @var array
     */
    public array $videos = [];

    /**
     * Список инструкций по использованию товара.
     * @var array | OfferManualDTO[]
     */
    public array $manuals = [];

    /**
     * Название бренда или производителя
     * @var string|null
     */
    public ?string $vendor;

    /**
     * Штрихкод
     * @var array
     */
    public array $barcodes = [];

    /**
     * Подробное описание товара
     * @var string|null
     */
    public ?string $description;

    /**
     * Страна, где был произведен товар
     * @var array
     */
    public array $manufacturerCountries = [];

    /**
     * Габариты упаковки и вес товара
     * @var WeightDimensionsDTO|null
     */
    public ?WeightDimensionsDTO $weightDimensions;

    /**
     * Артикул товара от производителя
     * @var string|null
     */
    public ?string $vendorCode;

    /**
     * Метки товара, которые использует магазин
     * @var array
     */
    public array $tags = [];

    /**
     * Срок годности
     * @var TimePeriodDTO|null
     */
    public ?TimePeriodDTO $shelfLife;

    /**
     * Срок службы
     * @var TimePeriodDTO|null
     */
    public ?TimePeriodDTO $lifeTime;

    /**
     * Гарантийный срок
     * @var TimePeriodDTO|null
     */
    public ?TimePeriodDTO $guaranteePeriod;

    /**
     * од товара в единой Товарной номенклатуре внешнеэкономической деятельности (ТН ВЭД)
     * @deprecated since version 12.10.2026
     * @var string|null
     */
    public ?string $customsCommodityCode;

    /**
     * Товарные коды
     * @var array | CommodityCodeDTO[]
     */
    public array $commodityCodes = [];

    /**
     * Номера документов на товар: сертификата, декларации соответствия и т. п.
     * @var array
     */
    public array $certificates = [];

    /**
     * Количество грузовых мест.
     * @var int|null
     */
    public ?int $boxCount;

    /**
     * Состояние уцененного товара.
     * @var OfferConditionDTO|null
     */
    public ?OfferConditionDTO $condition;

    /**
     * Особый тип товара: DEFAULT — товары, для которых вы передавали особый тип ранее и хотите убрать его.
MEDICINE — лекарства.
BOOK — бумажные и электронные книги.
AUDIOBOOK — аудиокниги.
ARTIST_TITLE — музыкальная и видеопродукция.
ON_DEMAND — товары на заказ.
ALCOHOL — алкоголь.
     * @var string|null
     */
    public ?string $type;

    /**
     * Признак цифрового товара
     * @var bool|null
     */
    public ?bool $downloadable;

    /**
     * Параметр включает для товара пометку 18+
     * @var bool|null
     */
    public ?bool $adult;

    /**
     * Продавец будет маркировать товар в системе «Честный ЗНАК». Аналог параметра «Буду маркировать» в кабинете продавца, фиде и Excel-шаблоне.
     * @var bool|null
     */
    public ?bool $markingDeclared;

    /**
     * Если товар не предназначен для детей младше определенного возраста, укажите это.
     * @var AgeDTO|null
     */
    public ?AgeDTO $age;

    /**
     * Характеристики
     * @var array | OfferParamDTO[]
     */
    public array $params = [];

    /**
     * Цена
     * @var PriceDTO|null
     */
    public ?PriceDTO $basicPrice;

    /**
     * Себестоимость
     * @var PriceDTO|null
     */
    public ?PriceDTO $purchasePrice;

    /**
     * Дополнительные расходы на товар
     * @var PriceDTO|null
     */
    public ?PriceDTO $additionalExpenses;

    /**
     * Статус карточки товара:
HAS_CARD_CAN_NOT_UPDATE — Карточка Маркета.
HAS_CARD_CAN_UPDATE — Можно дополнить.
HAS_CARD_CAN_UPDATE_ERRORS — Изменения не приняты.
HAS_CARD_CAN_UPDATE_PROCESSING — Изменения на проверке.
NO_CARD_NEED_CONTENT — Создайте карточку.
NO_CARD_MARKET_WILL_CREATE — Создаст Маркет.
NO_CARD_ERRORS — Не создана из-за ошибки.
NO_CARD_PROCESSING — Проверяем данные.
NO_CARD_ADD_TO_CAMPAIGN — Разместите товар в магазине.
     * @var string|null
     */
    public ?string $cardStatus;

    /**
     * Список магазинов, в которых размещен товар
     * @var array | OfferCampaignStatusDTO[]
     */
    public array $campaigns = [];

    /**
     * Информация о том, какие для товара доступны модели размещения
     * @var array | OfferSellingProgramDTO[]
     */
    public array $sellingPrograms = [];

    /**
     * Информация о медиафайлах товара.
     * @var OfferMediaFilesDTO
     */
    public OfferMediaFilesDTO $mediaFiles;

    /**
     * Товар помещен в архив.
     * @var bool
     */
    public bool $archived = false;

    /**
     * Идентификатор группы товаров.
     * @var string|null
     */
    public ?string $groupId;


    /**
     *
     * @param array $data
     * @param string $offerId
     * @param string|null $name
     * @param int|null $marketCategoryId
     * @param string|null $category
     * @param array $pictures
     * @param array $videos
     * @param array $manuals
     * @param string|null $vendor
     * @param array $barcodes
     * @param string|null $description
     * @param array $manufacturerCountries
     * @param WeightDimensionsDTO|null $weightDimensions
     * @param string|null $vendorCode
     * @param array $tags
     * @param TimePeriodDTO|null $shelfLife
     * @param TimePeriodDTO|null $lifeTime
     * @param TimePeriodDTO|null $guaranteePeriod
     * @param string|null $customsCommodityCode
     * @param array $commodityCodes
     * @param array $certificates
     * @param int|null $boxCount
     * @param OfferConditionDTO|null $condition
     * @param string|null $type
     * @param bool|null $downloadable
     * @param bool|null $adult
     * @param bool|null $markingDeclared
     * @param AgeDTO|null $age
     * @param array $params
     * @param PriceDTO|null $basicPrice
     * @param PriceDTO|null $purchasePrice
     * @param PriceDTO|null $additionalExpenses
     * @param string|null $cardStatus
     * @param array $campaigns
     * @param array $sellingPrograms
     * @param array $mediaFiles
     * @param bool $archived
     * @param string|null $groupId
     */
    function __construct(array $data, string $offerId, ?string $name, ?int $marketCategoryId, ?string $category, array $pictures, array $videos, array $manuals, ?string $vendor, array $barcodes, ?string $description, array $manufacturerCountries, ?WeightDimensionsDTO $weightDimensions, ?string $vendorCode, array $tags, ?TimePeriodDTO $shelfLife, ?TimePeriodDTO $lifeTime, ?TimePeriodDTO $guaranteePeriod, ?string $customsCommodityCode, array $commodityCodes, array $certificates, ?int $boxCount, ?OfferConditionDTO $condition, ?string $type, ?bool $downloadable, ?bool $adult, ?bool $markingDeclared, ?AgeDTO $age, array $params, ?PriceDTO $basicPrice, ?PriceDTO $purchasePrice, ?PriceDTO $additionalExpenses, ?string $cardStatus, array $campaigns, array $sellingPrograms, ?OfferMediaFilesDTO $mediaFiles, bool $archived, ?string $groupId)
    {
        foreach ($manuals as $m) {
            if (!$m instanceof OfferManualDTO) {
                throw new InvalidArgumentException('manuals must contain OfferManualDTO');
            }
        }
        foreach ($commodityCodes as $c) {
            if (!$c instanceof CommodityCodeDTO) {
                throw new InvalidArgumentException('commodityCodes must contain CommodityCodeDTO');
            }
        }
        foreach ($params as $p) {
            if (!$p instanceof OfferParamDTO) {
                throw new InvalidArgumentException('params must contain OfferParamDTO');
            }
        }
        foreach ($campaigns as $cm) {
            if (!$cm instanceof OfferCampaignStatusDTO) {
                throw new InvalidArgumentException('campaigns must contain OfferCampaignStatusDTO');
            }
        }
        foreach ($sellingPrograms as $s) {
            if (!$s instanceof OfferSellingProgramDTO) {
                throw new InvalidArgumentException('sellingPrograms must contain OfferSellingProgramDTO');
            }
        }

        $this->data = $data;
        $this->offerId = $offerId;
        $this->name = $name;
        $this->marketCategoryId = $marketCategoryId;
        $this->category = $category;
        $this->pictures = $pictures;
        $this->videos = $videos;
        $this->manuals = $manuals;
        $this->vendor = $vendor;
        $this->barcodes = $barcodes;
        $this->description = $description;
        $this->manufacturerCountries = $manufacturerCountries;
        $this->weightDimensions = $weightDimensions;
        $this->vendorCode = $vendorCode;
        $this->tags = $tags;
        $this->shelfLife = $shelfLife;
        $this->lifeTime = $lifeTime;
        $this->guaranteePeriod = $guaranteePeriod;
        $this->customsCommodityCode = $customsCommodityCode;
        $this->commodityCodes = $commodityCodes;
        $this->certificates = $certificates;
        $this->boxCount = $boxCount;
        $this->condition = $condition;
        $this->type = $type;
        $this->downloadable = $downloadable;
        $this->adult = $adult;
        $this->markingDeclared = $markingDeclared;
        $this->age = $age;
        $this->params = $params;
        $this->basicPrice = $basicPrice;
        $this->purchasePrice = $purchasePrice;
        $this->additionalExpenses = $additionalExpenses;
        $this->cardStatus = $cardStatus;
        $this->campaigns = $campaigns;
        $this->sellingPrograms = $sellingPrograms;
        $this->mediaFiles = $mediaFiles;
        $this->archived = $archived;
        $this->groupId = $groupId;
    }

            /**
     *
     * @param array $data
     * @return self
     * @throws DtoMappingException
     */
    public static function fromArray(array $data): self
    {
        foreach (['offerId'] as $key) {
            if (!array_key_exists($key, $data)) {
                throw new DtoMappingException("OfferDTO: missing field '{$key}'");
            }
        }

        $manuals = [];
        foreach($data['manuals'] ?? [] as $manual){
            $manuals[] = OfferManualDTO::fromArray($manual);
        }

        $commodityCodes = [];
        foreach($data['commodityCodes'] ?? [] as $commodityCode){
            $commodityCodes[] = CommodityCodeDTO::fromArray($commodityCode);
        }

        $params = [];
        foreach($data['params'] ?? [] as $param){
            $params[] = OfferParamDTO::fromArray($param);
        }

        $campaigns = [];
        foreach($data['campaigns'] ?? [] as $campaign){
            $campaigns[] = OfferCampaignStatusDTO::fromArray($campaign);
        }

        $sellingPrograms = [];
        foreach($data['sellingPrograms'] ?? [] as $sellingProgram){
            $sellingPrograms[] = OfferSellingProgramDTO::fromArray($sellingProgram);
        }

        return new self(
            $data,
            $data['offerId'],
            $data['name'] ?? null,
            isset($data['marketCategoryId']) ? (int)$data['marketCategoryId'] : null,
            $data['category'] ?? null,
            $data['pictures'] ?? [],
            $data['videos'] ?? [],
            $manuals,
            $data['vendor'] ?? null,
            $data['barcodes'] ?? [],
            $data['description'] ?? null,
            $data['manufacturerCountries'] ?? [],
            isset($data['weightDimensions']) ? WeightDimensionsDTO::fromArray($data['weightDimensions']) : null,
            $data['vendorCode'] ?? null,
            $data['tags'] ?? [],
            isset($data['shelfLife']) ? TimePeriodDTO::fromArray($data['shelfLife']) : null,
            isset($data['lifeTime']) ? TimePeriodDTO::fromArray($data['lifeTime']) : null,
            isset($data['guaranteePeriod']) ? TimePeriodDTO::fromArray($data['guaranteePeriod']) : null,
            $data['customsCommodityCode'] ?? null,
            $commodityCodes,
            $data['certificates'] ?? [],
            isset($data['boxCount']) ? (int)$data['boxCount'] : null,
            isset($data['condition']) ? OfferConditionDTO::fromArray($data['condition']) : null,
            $data['type'] ?? null,
            $data['downloadable'] ?? null,
            $data['adult'] ?? null,
            $data['markingDeclared'] ?? null,
            isset($data['age']) ? AgeDTO::fromArray($data['age']) : null,
            $params,
            isset($data['basicPrice']) ? PriceDTO::fromArray($data['basicPrice']) : null,
            isset($data['purchasePrice']) ? PriceDTO::fromArray($data['purchasePrice']) : null,
            isset($data['additionalExpenses']) ? PriceDTO::fromArray($data['additionalExpenses']) : null,
            $data['cardStatus'] ?? null,
            $campaigns,
            $sellingPrograms,
            isset($data['mediaFiles']) ? OfferMediaFilesDTO::fromArray($data['mediaFiles']) : null,
            $data['archived'] ?? false,
            $data['groupId'] ?? null
        );
    }
}
