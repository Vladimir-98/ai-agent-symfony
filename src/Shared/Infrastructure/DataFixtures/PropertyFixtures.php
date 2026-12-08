<?php

declare(strict_types=1);

namespace App\Shared\Infrastructure\DataFixtures;

use App\Client\Domain\Entity\Client;
use App\Order\Domain\Entity\Order;
use App\Order\Domain\Enum\OrderStatus;
use App\Property\Domain\Entity\Property;
use App\Property\Domain\Enum\PropertyStatus;
use App\Property\Domain\Enum\PropertyType;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use Faker\Generator;

/**
 * Тестовые данные Orders and Properties.
 *
 * php bin/console doctrine:fixtures:load --append --group=properties
 */
final class PropertyFixtures extends Fixture implements FixtureGroupInterface
{
    public static function getGroups(): array
    {
        return ['properties'];
    }

    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('ru_RU');

        /* 1. PROPERTY */
        $locations = [
            'Краснодар' => [
                'Фестивальный',
                'Центральный',
                'Юбилейный',
                'Гидростроителей',
                'ЧМР',
                'КМР',
                'Пашковский',
                'Прикубанский',
            ],

            'Сочи' => [
                'Центральный',
                'Хостинский',
                'Адлерский',
                'Лазаревский',
                'Светлана',
                'Новый Сочи',
            ],

            'Новороссийск' => [
                'Центральный',
                'Южный',
                'Приморский',
                'Автозаводский',
                'Мысхако',
            ],

            'Анапа' => [
                'Центральный',
                '3А микрорайон',
                '12-й микрорайон',
                'Высокий берег',
                'Пионерский проспект',
            ],

            'Геленджик' => [
                'Центральный',
                'Толстый мыс',
                'Тонкий мыс',
                'Северный',
                'Лермонтовский',
            ],

            'Армавир' => [
                'Центральный',
                'Черёмушки',
                'Барбюса',
                'Мясокомбинат',
            ],

            'Ейск' => [
                'Центральный',
                'Военный городок',
                'Морской',
                'Солнечный',
            ],

            'Туапсе' => [
                'Центральный',
                'Приморье',
                'Калараша',
                'Звёздный',
            ],

            'Кропоткин' => [
                'Центральный',
                'Северный',
                'Южный',
            ],

            'Славянск-на-Кубани' => [
                'Центральный',
                'Северный',
                'Южный',
            ],

            'Темрюк' => [
                'Центральный',
                'Северный',
                'Южный',
            ],

            'Тимашевск' => [
                'Центральный',
                'Северный',
                'Южный',
            ],

            'Крымск' => [
                'Центральный',
                'Северный',
                'Южный',
            ],

            'Белореченск' => [
                'Центральный',
                'Южный',
                'Северный',
            ],

            'Горячий Ключ' => [
                'Центральный',
                'Курортный',
                'Северный',
            ],
        ];

        $propertyTypes = [
            PropertyType::Apartment,
            PropertyType::Apartment,
            PropertyType::Apartment,
            PropertyType::Studio,
            PropertyType::House,
            PropertyType::Townhouse,
        ];

        $statuses = [
            PropertyStatus::Active,
            PropertyStatus::Active,
            PropertyStatus::Active,
            PropertyStatus::Active,
            PropertyStatus::Reserved,
            PropertyStatus::Sold,
        ];

        $properties = [];

        for ($i = 0; $i < 100; $i++) {
            $city = $faker->randomElement(array_keys($locations));
            $district = $faker->randomElement($locations[$city]);
            $type = $faker->randomElement($propertyTypes);

            /* Квартиры */
            if (in_array($type, [PropertyType::Apartment, PropertyType::Studio], true)) {
                $rooms = $type === PropertyType::Studio
                    ? 1
                    : $faker->numberBetween(1, 4);

                $area = match ($rooms) {
                    1 => $faker->randomFloat(1, 25, 55),
                    2 => $faker->randomFloat(1, 45, 75),
                    3 => $faker->randomFloat(1, 65, 105),
                    4 => $faker->randomFloat(1, 90, 150),
                    default => 40,
                };

                $floorsTotal = $faker->numberBetween(5, 25);
                $floor = $faker->numberBetween(1, $floorsTotal);

                $pricePerMeter = match ($city) {
                    'Сочи' => $faker->numberBetween(220_000, 450_000),
                    'Геленджик' => $faker->numberBetween(180_000, 320_000),
                    'Анапа' => $faker->numberBetween(140_000, 250_000),
                    'Новороссийск' => $faker->numberBetween(120_000, 210_000),
                    'Краснодар' => $faker->numberBetween(100_000, 190_000),
                    default => $faker->numberBetween(70_000, 140_000),
                };

                $price = (int)round($area * $pricePerMeter);

                $data = $this->generateApartmentData(
                    $faker,
                    $city,
                    $district,
                    $rooms,
                    $area,
                    $floor,
                    $floorsTotal
                );
            } else {

                /* Дома / таунхаусы */
                $rooms = $faker->numberBetween(2, 6);
                $area = $faker->randomFloat(1, 60, 280);
                $floorsTotal = $faker->numberBetween(1, 2);
                $floor = $faker->numberBetween(1, $floorsTotal);

                $pricePerMeter = match ($city) {
                    'Сочи' => $faker->numberBetween(180_000, 350_000),
                    'Геленджик' => $faker->numberBetween(130_000, 250_000),
                    'Анапа' => $faker->numberBetween(100_000, 180_000),
                    'Новороссийск' => $faker->numberBetween(90_000, 160_000),
                    'Краснодар' => $faker->numberBetween(70_000, 130_000),
                    default => $faker->numberBetween(45_000, 100_000),
                };

                $price = (int)round($area * $pricePerMeter);

                $data = $this->generateHouseData(
                    $faker,
                    $city,
                    $district,
                    $rooms,
                    $area,
                    $floorsTotal
                );
            }

            $property = new Property();

            $property
                ->setType($type)
                ->setRooms($rooms)
                ->setArea($area)
                ->setFloor($floor)
                ->setFloorsTotal($floorsTotal)
                ->setCity($city)
                ->setDistrict($district)
                ->setPrice($price)
                ->setStatus($faker->randomElement($statuses))
                ->setDescription($data['description'])
                ->setAdvantages($data['advantages']);

            $manager->persist($property);

            $properties[] = $property;
        }

        /* 2. CLIENTS */
        $clients = [];

        for ($i = 0; $i < 100; $i++) {
            $client = new Client();

            $client
                ->setName($faker->name())
                ->setPhone($faker->unique()->numerify('+7 9## ###-##-##'))
                ->setPreferences([
                    'family' => $faker->randomElement(['двое детей', 'один ребёнок', 'без детей']),
                    'city' => $faker->randomElement(['Сочи', 'Краснодар', 'Новороссийск', 'Армавир']),
                    'wishes' => $faker->randomElements(['парк рядом', 'тихий район', 'рядом школа', 'у метро', 'бассейн на территории', 'с видом на море'], 2),
                ])
                ->setBudgetMax(
                    $faker->numberBetween(
                        3_000_000,
                        40_000_000
                    )
                )
                ->setNotes(
                    $faker->optional(0.7)->sentence(12)
                );

            $manager->persist($client);

            $clients[] = $client;
        }

        /* 3. ORDERS */
        $orderStatuses = OrderStatus::cases();

        for ($i = 0; $i < 50; $i++) {
            $client = $faker->randomElement($clients);

            $criteria = [
                'city' => $faker->randomElement(array_keys($locations)),
                'rooms' => $faker->numberBetween(1, 4),
                'budget_max' => $client->getBudgetMax(),
                'property_types' => $faker->randomElements(
                    ['квартира', 'студия', 'дом', 'таунхаус'],
                    $faker->numberBetween(1, 2)
                ),
            ];

            $order = new Order();

            $order
                ->setClient($client)
                ->setStatus($faker->randomElement($orderStatuses))
                ->setCriteria($criteria)
                ->setSummary(
                    $faker->optional(0.7)->sentence(15)
                )
                ->setCreatedAt(
                    \DateTimeImmutable::createFromMutable(
                        $faker->dateTimeBetween('-6 months', 'now')
                    )
                );

            /*
             * Добавляем 1–5 подходящих объектов к заказу.
             */
            $selectedProperties = $faker->randomElements(
                $properties,
                $faker->numberBetween(1, 5)
            );

            foreach ($selectedProperties as $property) {
                $order->addProperty($property);
            }

            $manager->persist($order);
        }

        $manager->flush();
    }

    private function generateApartmentData(
        Generator $faker,
        string $city,
        string $district,
        int $rooms,
        float $area,
        int $floor,
        int $floorsTotal
    ): array
    {
        $features = [
            'развитая инфраструктура',
            'рядом магазины и супермаркеты',
            'удобная транспортная доступность',
            'рядом остановки общественного транспорта',
            'школы и детские сады в пешей доступности',
            'спокойный жилой район',
            'рядом кафе и рестораны',
            'благоустроенная территория',
            'парковочные места рядом с домом',
            'рядом речка',
            'в нескольких минутах аэропорт',
            'на территории бассейн',
            'мангальная зона',
            'вид на море',
            'фитнес зал'
        ];

        $selectedFeatures = $faker->randomElements(
            $features,
            $faker->numberBetween(2, 4)
        );

        return [
            'description' => sprintf(
                '%s-комнатная квартира в городе %s, район %s. '
                . 'Площадь %.1f м², %d этаж из %d. '
                . 'Объект подходит для комфортного проживания и инвестиций. '
                . '%s.',
                $rooms,
                $city,
                $district,
                $area,
                $floor,
                $floorsTotal,
                implode(', ', $selectedFeatures)
            ),
            'advantages' => $selectedFeatures,
        ];
    }

    private function generateHouseData(
        Generator $faker,
        string $city,
        string $district,
        int $rooms,
        float $area,
        int $floorsTotal
    ): array
    {
        $features = [
            'участок с возможностью благоустройства',
            'удобный подъезд к дому',
            'спокойный район',
            'рядом необходимая инфраструктура',
            'подходит для постоянного проживания',
            'подходит для загородного отдыха',
            'рядом магазины и социальные объекты',
            'хорошая транспортная доступность',
            'рядом море',
            'ИЖС',
            'Садовое товарищество',
        ];

        $selectedFeatures = $faker->randomElements(
            $features,
            $faker->numberBetween(2, 4)
        );

        return [
            'description' => sprintf(
                'Просторный дом в городе %s, район %s. '
                . '%d комнат, площадь %.1f м², %d этаж(а). '
                . '%s.',
                $city,
                $district,
                $rooms,
                $area,
                $floorsTotal,
                implode(', ', $selectedFeatures),
            ),
            'advantages' => $selectedFeatures,
        ];
    }
}
