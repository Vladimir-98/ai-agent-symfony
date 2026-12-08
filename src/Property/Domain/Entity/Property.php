<?php

namespace App\Property\Domain\Entity;

use App\Order\Domain\Entity\Order;
use App\Property\Domain\Enum\PropertyStatus;
use App\Property\Domain\Enum\PropertyType;
use App\Shared\Domain\Entity\EntityInterface;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: '`property`')]
class Property implements EntityInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::STRING, enumType: PropertyType::class)]
    private PropertyType $type;

    #[ORM\Column]
    private ?int $rooms = null;

    #[ORM\Column]
    private ?float $area = null;

    #[ORM\Column]
    private ?int $floor = null;

    #[ORM\Column]
    private ?int $floorsTotal = null;

    #[ORM\Column(length: 100)]
    private ?string $city = null;

    #[ORM\Column(length: 100)]
    private ?string $district = null;

    #[ORM\Column]
    private ?int $price = null;

    #[ORM\Column(type: Types::STRING, enumType: PropertyStatus::class)]
    private PropertyStatus $status;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $description = null;

    /**
     * @var Collection<int, Order>
     */
    #[ORM\ManyToMany(targetEntity: Order::class, mappedBy: 'properties')]
    private Collection $orders;

    /**
     * @var list<string>|null
     */
    #[ORM\Column(type: Types::JSON, nullable: true)]
    private ?array $advantages = null;

    public function __construct()
    {
        $this->orders = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getType(): ?PropertyType
    {
        return $this->type;
    }

    public function setType(PropertyType $type): self
    {
        $this->type = $type;

        return $this;
    }

    public function getRooms(): ?int
    {
        return $this->rooms;
    }

    public function setRooms(int $rooms): self
    {
        $this->rooms = $rooms;

        return $this;
    }

    public function getArea(): ?float
    {
        return $this->area;
    }

    public function setArea(float $area): self
    {
        $this->area = $area;

        return $this;
    }

    public function getFloor(): ?int
    {
        return $this->floor;
    }

    public function setFloor(int $floor): self
    {
        $this->floor = $floor;

        return $this;
    }

    public function getFloorsTotal(): ?int
    {
        return $this->floorsTotal;
    }

    public function setFloorsTotal(int $floorsTotal): self
    {
        $this->floorsTotal = $floorsTotal;

        return $this;
    }

    public function getCity(): ?string
    {
        return $this->city;
    }

    public function setCity(string $city): self
    {
        $this->city = $city;

        return $this;
    }

    public function getDistrict(): ?string
    {
        return $this->district;
    }

    public function setDistrict(string $district): self
    {
        $this->district = $district;

        return $this;
    }

    public function getPrice(): ?int
    {
        return $this->price;
    }

    public function setPrice(int $price): self
    {
        $this->price = $price;

        return $this;
    }

    public function getStatus(): ?PropertyStatus
    {
        return $this->status;
    }

    public function setStatus(PropertyStatus $status): self
    {
        $this->status = $status;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): self
    {
        $this->description = $description;

        return $this;
    }

    /**
     * @return Collection<int, Order>
     */
    public function getOrders(): Collection
    {
        return $this->orders;
    }

    public function addOrder(Order $order): self
    {
        if (!$this->orders->contains($order)) {
            $this->orders->add($order);
            $order->addProperty($this);
        }

        return $this;
    }

    public function removeOrder(Order $order): self
    {
        if ($this->orders->removeElement($order)) {
            $order->removeProperty($this);
        }

        return $this;
    }

    /**
     * @return list<string>
     */
    public function getAdvantages(): array
    {
        return $this->advantages ?? [];
    }

    /**
     * @param list<string> $advantages
     */
    public function setAdvantages(array $advantages): void
    {
        $normalized = [];

        foreach ($advantages as $advantage) {
            $advantage = trim($advantage);

            if ($advantage !== '') {
                $normalized[$advantage] = $advantage;
            }
        }

        $this->advantages = $normalized === [] ? null : array_values($normalized);
    }
}
