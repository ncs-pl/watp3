<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use App\Repository\InstructorRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ApiResource(operations: [new Get(), new GetCollection()])]
#[ORM\Entity(repositoryClass: InstructorRepository::class)]
class Instructor
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $firstname = null;

    #[ORM\Column(length: 255)]
    private ?string $lastname = null;

    #[ORM\Column(length: 255)]
    private ?string $position = null;

    /**
     * @var Collection<int, Program>
     */
    #[ORM\OneToMany(targetEntity: Program::class, mappedBy: 'head')]
    private Collection $programs;

    /**
     * @var Collection<int, Course>
     */
    #[ORM\OneToMany(targetEntity: Course::class, mappedBy: 'responsible')]
    private Collection $classes;

    /**
     * @var Collection<int, Course>
     */
    #[ORM\ManyToMany(targetEntity: Course::class, inversedBy: 'teachers')]
    private Collection $teachings;

    public function __construct()
    {
        $this->programs = new ArrayCollection();
        $this->classes = new ArrayCollection();
        $this->teachings = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFirstname(): ?string
    {
        return $this->firstname;
    }

    public function setFirstname(string $firstname): static
    {
        $this->firstname = $firstname;

        return $this;
    }

    public function getLastname(): ?string
    {
        return $this->lastname;
    }

    public function setLastname(string $lastname): static
    {
        $this->lastname = $lastname;

        return $this;
    }

    public function getPosition(): ?string
    {
        return $this->position;
    }

    public function setPosition(string $position): static
    {
        $this->position = $position;

        return $this;
    }

    /**
     * @return Collection<int, Program>
     */
    public function getPrograms(): Collection
    {
        return $this->programs;
    }

    public function addProgram(Program $program): static
    {
        if (!$this->programs->contains($program)) {
            $this->programs->add($program);
            $program->setHead($this);
        }

        return $this;
    }

    public function removeProgram(Program $program): static
    {
        if ($this->programs->removeElement($program)) {
            // set the owning side to null (unless already changed)
            if ($program->getHead() === $this) {
                $program->setHead(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Course>
     */
    public function getClasses(): Collection
    {
        return $this->classes;
    }

    public function addClass(Course $class): static
    {
        if (!$this->classes->contains($class)) {
            $this->classes->add($class);
            $class->setResponsible($this);
        }

        return $this;
    }

    public function removeClass(Course $class): static
    {
        if ($this->classes->removeElement($class)) {
            // set the owning side to null (unless already changed)
            if ($class->getResponsible() === $this) {
                $class->setResponsible(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Course>
     */
    public function getTeachings(): Collection
    {
        return $this->teachings;
    }

    public function addTeaching(Course $teaching): static
    {
        if (!$this->teachings->contains($teaching)) {
            $this->teachings->add($teaching);
        }

        return $this;
    }

    public function removeTeaching(Course $teaching): static
    {
        $this->teachings->removeElement($teaching);

        return $this;
    }
}
