<?php

declare(strict_types=1);

namespace App\Agent\Infrastructure\Adapter\Out\Property;

use App\Agent\Application\Exception\Property\PropertyNotFoundException;
use App\Agent\Application\Port\Out\Property\PropertyProviderInterface;
use App\Agent\Application\Port\Out\Property\PropertyView;
use App\Agent\Application\Port\Out\Property\SearchPropertyCriteria;
use App\Agent\Application\Port\Out\Property\SearchPropertyItem;
use App\Agent\Application\Port\Out\Property\SearchPropertyView;
use App\LlmGateway\Embedding\EmbeddingClientInterface;
use App\LlmGateway\Embedding\Enum\EmbeddingPurpose;
use App\LlmGateway\Embedding\In\EmbeddingRequest;
use App\Property\Domain\Enum\PropertyType;
use App\Property\Domain\Repository\Property\PropertyRepositoryInterface;
use App\Property\Domain\Repository\Property\PropertySearchCriteria;
use Psr\Log\LoggerInterface;
use Throwable;

final readonly class PropertyAdapter implements PropertyProviderInterface
{
    public function __construct(
        private PropertyRepositoryInterface $propertyRepository,
        private EmbeddingClientInterface $embeddingClient,
        private LoggerInterface $logger

    )
    {
    }

    public function getById(int $id): PropertyView
    {
        $property = $this->propertyRepository->find($id)
            ?? throw new PropertyNotFoundException();

        return new PropertyView(
            id: $property->getId(),
            type: $property->getType()->value,
            rooms: $property->getRooms(),
            area: $property->getArea(),
            floor: $property->getFloor(),
            floors_total: $property->getFloorsTotal(),
            city: $property->getCity(),
            district: $property->getDistrict(),
            price: $property->getPrice(),
            status: $property->getStatus()->value,
            description: $property->getDescription(),
        );
    }

    public function search(SearchPropertyCriteria $criteria): SearchPropertyView
    {
        $embedding = [];
        $semanticQuery = trim((string)$criteria->semanticQuery);

        if ($semanticQuery !== '') {
            try {
                $embedding = $this->embeddingClient->embed(
                    new EmbeddingRequest(
                        text: $semanticQuery,
                        purpose: EmbeddingPurpose::QUERY,
                    )
                )->embedding;
            } catch (Throwable $e) {
                $this->logger->warning('Эмбеддинг запроса не получен, поиск без семантики', [
                    'exception' => $e,
                ]);
            }
        }

        $properties = $this->propertyRepository->search(
            new PropertySearchCriteria(
                embedding: $embedding,
                roomsMin: $criteria->roomsMin,
                roomsMax: $criteria->roomsMax,
                priceMax: $criteria->priceMax,
                city: $criteria->city,
                district: $criteria->district,
                floorMin: $criteria->floorMin,
                areaMin: $criteria->areaMin,
                type: $criteria->type ? PropertyType::from($criteria->type) : null,
                limit: $criteria->limit,
            )
        );

        return new SearchPropertyView(
            array_map(fn($property) => new SearchPropertyItem(
                id: $property->id,
                type: $property->type,
                rooms: $property->rooms,
                area: $property->area,
                floor: $property->floor,
                floors_total: $property->floorsTotal,
                city: $property->city,
                district: $property->district,
                price: $property->price,
                description: $property->description,
            ), $properties),
            count($properties)
        );
    }
}
