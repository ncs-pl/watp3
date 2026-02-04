<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Repository\CourseRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ApiResource]
#[ORM\Entity(repositoryClass: CourseRepository::class)]
class Course
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column]
    private ?int $credits = null;

    #[ORM\Column(length: 255)]
    private ?string $description = null;

    #[ORM\Column]
    private ?int $semester = null;

    #[ORM\Column]
    private ?int $lectures = null;

    #[ORM\Column]
    private ?int $practices = null;

    #[ORM\Column]
    private ?int $labs = null;

    #[ORM\Column]
    private ?bool $mandatory = null;

    /**
     * @var Collection<int, Reference>
     */
    #[ORM\ManyToMany(targetEntity: Reference::class, inversedBy: 'courses')]
    private Collection $refs;

    /**
     * @var Collection<int, Program>
     */
    #[ORM\ManyToMany(targetEntity: Program::class, mappedBy: 'classes')]
    private Collection $programs;

    #[ORM\ManyToOne(inversedBy: 'classes')]
    private ?Instructor $responsible = null;

    /**
     * @var Collection<int, Instructor>
     */
    #[ORM\ManyToMany(targetEntity: Instructor::class, mappedBy: 'teachings')]
    private Collection $teachers;

    public function __construct()
    {
        $this->refs = new ArrayCollection();
        $this->programs = new ArrayCollection();
        $this->teachers = new ArrayCollection();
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

    public function getCredits(): ?int
    {
        return $this->credits;
    }

    public function setCredits(int $credits): static
    {
        $this->credits = $credits;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getSemester(): ?int
    {
        return $this->semester;
    }

    public function setSemester(int $semester): static
    {
        $this->semester = $semester;

        return $this;
    }

    public function getLectures(): ?int
    {
        return $this->lectures;
    }

    public function setLectures(int $lectures): static
    {
        $this->lectures = $lectures;

        return $this;
    }

    public function getPractices(): ?int
    {
        return $this->practices;
    }

    public function setPractices(int $practices): static
    {
        $this->practices = $practices;

        return $this;
    }

    public function getLabs(): ?int
    {
        return $this->labs;
    }

    public function setLabs(int $labs): static
    {
        $this->labs = $labs;

        return $this;
    }

    public function isMandatory(): ?bool
    {
        return $this->mandatory;
    }

    public function setMandatory(bool $mandatory): static
    {
        $this->mandatory = $mandatory;

        return $this;
    }

    /**
     * @return Collection<int, Reference>
     */
    public function getRefs(): Collection
    {
        return $this->refs;
    }

    public function addRef(Reference $ref): static
    {
        if (!$this->refs->contains($ref)) {
            $this->refs->add($ref);
        }

        return $this;
    }

    public function removeRef(Reference $ref): static
    {
        $this->refs->removeElement($ref);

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
            $program->addClass($this);
        }

        return $this;
    }

    public function removeProgram(Program $program): static
    {
        if ($this->programs->removeElement($program)) {
            $program->removeClass($this);
        }

        return $this;
    }

    public function getResponsible(): ?Instructor
    {
        return $this->responsible;
    }

    public function setResponsible(?Instructor $responsible): static
    {
        $this->responsible = $responsible;

        return $this;
    }

    /**
     * @return Collection<int, Instructor>
     */
    public function getTeachers(): Collection
    {
        return $this->teachers;
    }

    public function addTeacher(Instructor $teacher): static
    {
        if (!$this->teachers->contains($teacher)) {
            $this->teachers->add($teacher);
            $teacher->addTeaching($this);
        }

        return $this;
    }

    public function removeTeacher(Instructor $teacher): static
    {
        if ($this->teachers->removeElement($teacher)) {
            $teacher->removeTeaching($this);
        }

        return $this;
    }
}
