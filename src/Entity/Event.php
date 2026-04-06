<?php

namespace App\Entity;

use App\Enum\TypeEvent;
use App\Repository\EventRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: EventRepository::class)]
class Event
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['api_events_read'])]
    private ?int $id = null;

    #[ORM\Column(length: 128)]
    #[Assert\NotBlank(message: 'Le nom est obligatoire')]
    #[Assert\Length(max: 128)]
    #[Groups(['api_events_read'])]
    private ?string $name = null;

    #[ORM\Column(enumType: TypeEvent::class)]
    #[Assert\NotNull(message: 'Le type est obligatoire')]
    #[Groups(['api_events_read'])]
    private ?TypeEvent $typeEvent = null;

    #[ORM\Column(length: 128)]
    #[Assert\NotBlank(message: "L'adresse est obligatoire")]
    #[Assert\Length(max: 128)]
    #[Groups(['api_events_read'])]
    private ?string $address = null;

    #[ORM\Column(length: 5)]
    #[Assert\NotBlank]
    #[Assert\Regex(pattern: '/^[0-9]{5}$/')]
    private ?string $postalCode = null;

    #[ORM\Column(length: 64)]
    #[Assert\NotBlank(message: 'La ville est obligatoire')]
    #[Groups(['api_events_read'])]
    private ?string $city = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    #[Groups(['api_events_read'])]
    private ?\DateTime $dateEvent = null;

    #[ORM\Column(type: Types::TIME_MUTABLE)]
    #[Groups(['api_events_read'])]
    private ?\DateTime $startTime = null;

    #[ORM\Column(type: Types::TIME_MUTABLE, nullable: true)]
    #[Groups(['api_events_read'])]
    private ?\DateTime $endTime = null;

    #[ORM\Column(name: 'max_npeople')]
    #[Assert\NotBlank]
    #[Assert\Positive]
    #[Groups(['api_events_read'])]
    private ?int $maxNPeople = null;

    #[ORM\Column(length: 1024, nullable: true)]
    #[Groups(['api_events_read'])]
    private ?string $description = null;

    #[ORM\OneToMany(targetEntity: Registration::class, mappedBy: 'event', orphanRemoval: true)]
    private Collection $registrations;

    #[ORM\ManyToMany(targetEntity: Sponsor::class, inversedBy: 'events')]
    private Collection $sponsors;

    #[ORM\ManyToOne(targetEntity: Member::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Member $organiser = null;

    /**
     * @var Collection<int, Tag>
     */
    #[ORM\ManyToMany(targetEntity: Tag::class, mappedBy: 'events')]
    #[Groups(['api_events_read'])]
    private Collection $tags;

    #[ORM\OneToOne(targetEntity: ForumTopic::class, cascade: ['persist', 'remove'])]
    private ?ForumTopic $forum = null;

    #[ORM\OneToMany(targetEntity: EventImage::class, mappedBy: 'event', cascade: ['persist', 'remove'])]
    private Collection $images;

    public function __construct()
    {
        $this->registrations = new ArrayCollection();
        $this->sponsors = new ArrayCollection();
        $this->tags = new ArrayCollection();
        $this->images = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getTypeEvent(): ?TypeEvent
    {
        return $this->typeEvent;
    }

    public function setTypeEvent(TypeEvent $typeEvent): static
    {
        $this->typeEvent = $typeEvent;

        return $this;
    }

    public function getAddress(): ?string
    {
        return $this->address;
    }

    public function setAddress(string $address): static
    {
        $this->address = $address;

        return $this;
    }

    public function getPostalCode(): ?string
    {
        return $this->postalCode;
    }

    public function setPostalCode(string $postalCode): static
    {
        $this->postalCode = $postalCode;

        return $this;
    }

    public function getCity(): ?string
    {
        return $this->city;
    }

    public function setCity(string $city): static
    {
        $this->city = $city;

        return $this;
    }

    public function getDateEvent(): ?\DateTime
    {
        return $this->dateEvent;
    }

    public function setDateEvent(\DateTime $dateEvent): static
    {
        $this->dateEvent = $dateEvent;

        return $this;
    }

    public function getStartTime(): ?\DateTime
    {
        return $this->startTime;
    }

    public function setStartTime(\DateTime $startTime): static
    {
        $this->startTime = $startTime;

        return $this;
    }

    public function getEndTime(): ?\DateTime
    {
        return $this->endTime;
    }

    public function setEndTime(?\DateTime $endTime): static
    {
        $this->endTime = $endTime;

        return $this;
    }

    public function getMaxNPeople(): ?int
    {
        return $this->maxNPeople;
    }

    public function setMaxNPeople(int $maxNPeople): static
    {
        $this->maxNPeople = $maxNPeople;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getRegistrations(): Collection
    {
        return $this->registrations;
    }

    #[Groups(['api_events_read'])]
    public function getAverageGrade(): ?float
    {
        $total = 0;
        $count = 0;
        foreach ($this->registrations as $registration) {
            if ($registration->getFeedback()) {
                $total += $registration->getFeedback()->getGrade();
                ++$count;
            }
        }

        return $count > 0 ? round($total / $count, 1) : null;
    }

    public function getSponsors(): Collection
    {
        return $this->sponsors;
    }

    public function addSponsor(Sponsor $sponsor): static
    {
        if (!$this->sponsors->contains($sponsor)) {
            $this->sponsors->add($sponsor);
        }

        return $this;
    }

    public function removeSponsor(Sponsor $sponsor): static
    {
        $this->sponsors->removeElement($sponsor);

        return $this;
    }

    public function setSponsors(iterable $sponsors): static
    {
        $this->sponsors->clear();
        foreach ($sponsors as $sponsor) {
            $this->addSponsor($sponsor);
        }

        return $this;
    }

    /**
     * @return Collection<int, Tag>
     */
    public function getTags(): Collection
    {
        return $this->tags;
    }

    public function addTag(Tag $tag): static
    {
        if (!$this->tags->contains($tag)) {
            $this->tags->add($tag);
            $tag->addEvent($this);
        }

        return $this;
    }

    public function removeTag(Tag $tag): static
    {
        if ($this->tags->removeElement($tag)) {
            $tag->removeEvent($this);
        }

        return $this;
    }

    public function getOrganiser(): ?Member
    {
        return $this->organiser;
    }

    public function setOrganiser(?Member $organiser): static
    {
        $this->organiser = $organiser;

        return $this;
    }

    public function getForum(): ?ForumTopic
    {
        return $this->forum;
    }

    public function setForum(?ForumTopic $forum): static
    {
        $this->forum = $forum;

        return $this;
    }

    public function getAttendeeCount(): int
    {
        return $this->registrations->count();
    }

    public function getImages(): Collection
    {
        return $this->images;
    }

    public function addImage(EventImage $image): static
    {
        if (!$this->images->contains($image)) {
            $this->images[] = $image;
            $image->setEvent($this);
        }

        return $this;
    }
}
