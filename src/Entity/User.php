<?php

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: UserRepository::class)]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    /**
     * @var list<string> The user roles
     */
    #[ORM\Column]
    private array $roles = [];

    /**
     * @var string The hashed password
     */
    #[ORM\Column]
    #[Assert\Length(min: 8, minMessage: 'Your password must be at least {{ limit }} characters')]
    #[Assert\PasswordStrength(
        minScore: Assert\PasswordStrength::STRENGTH_MEDIUM,
        message: 'Your password is too weak. Please include letters, numbers, and symbols.'
    )]
    private ?string $password = null;

    #[ORM\Column(length: 255)]
    private ?string $username = null;

    #[ORM\Column(length: 255)]
    private ?string $email = null;

    #[ORM\Column]
    private bool $isVerified = false;

    /**
     * @var Collection<int, Term>
     */
    #[ORM\OneToMany(targetEntity: Term::class, mappedBy: 'instructor')]
    private Collection $instructor_terms;

    /**
     * @var Collection<int, Term>
     */
    #[ORM\OneToMany(targetEntity: Term::class, mappedBy: 'student')]
    private Collection $student_temrs;

    /**
     * @var Collection<int, Address>
     */
    #[ORM\OneToMany(targetEntity: Address::class, mappedBy: 'user', orphanRemoval: true)]
    private Collection $addresses;

    #[ORM\Column]
    private ?bool $is_active = null;

    public function __construct()
    {
        $this->instructor_terms = new ArrayCollection();
        $this->student_temrs = new ArrayCollection();
        $this->addresses = new ArrayCollection();
        $this->setIsActive(false);
    }
    public function __toString(): string
    {
        return $this->username ?: $this->email ?: 'User';
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * A visual identifier that represents this user.
     *
     * @see UserInterface
     */
    public function getUserIdentifier(): string
    {
        return (string) $this->username;
    }

    /**
     * @see UserInterface
     */
    public function getRoles(): array
    {
        $roles = $this->roles;
        // guarantee every user at least has ROLE_USER
        $roles[] = 'ROLE_USER';

        return array_unique($roles);
    }

    /**
     * @param list<string> $roles
     */
    public function setRoles(array $roles): static
    {
        $this->roles = $roles;

        return $this;
    }
    public static function getRoleList(): array{
        return [
            'Admin' => 'ROLE_ADMIN',
            // 'Użytkownik'     => 'ROLE_USER',
            'Instruktor' => 'ROLE_INSTRUCTOR',
            'Student' => 'ROLE_STUDENT',
        ];
    }
    /**
     * @see PasswordAuthenticatedUserInterface
     */
    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    /**
     * Ensure the session doesn't contain actual password hashes by CRC32C-hashing them, as supported since Symfony 7.3.
     */
    public function __serialize(): array
    {
        $data = (array) $this;
        $data["\0".self::class."\0password"] = hash('crc32c', $this->password);

        return $data;
    }

    public function getUsername(): ?string
    {
        return $this->username;
    }

    public function setUsername(string $username): static
    {
        $this->username = $username;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function isVerified(): bool
    {
        return $this->isVerified;
    }

    public function setIsVerified(bool $isVerified): static
    {
        $this->isVerified = $isVerified;

        return $this;
    }

    /**
     * @return Collection<int, Term>
     */
    public function getInstructorTerms(): Collection
    {
        return $this->instructor_terms;
    }

    public function addInstructorTerm(Term $instructorTerm): static
    {
        if (!$this->instructor_terms->contains($instructorTerm)) {
            $this->instructor_terms->add($instructorTerm);
            $instructorTerm->setInstructor($this);
        }

        return $this;
    }

    public function removeInstructorTerm(Term $instructorTerm): static
    {
        if ($this->instructor_terms->removeElement($instructorTerm)) {
            // set the owning side to null (unless already changed)
            if ($instructorTerm->getInstructor() === $this) {
                $instructorTerm->setInstructor(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Term>
     */
    public function getStudentTerms(): Collection
    {
        return $this->student_temrs;
    }

    public function addStudentTerm(Term $studentTerm): static
    {
        if (!$this->student_temrs->contains($studentTerm)) {
            $this->student_temrs->add($studentTerm);
            $studentTerm->setStudent($this);
        }

        return $this;
    }

    public function removeStudentTerm(Term $studentTerm): static
    {
        if ($this->student_temrs->removeElement($studentTerm)) {
            // set the owning side to null (unless already changed)
            if ($studentTerm->getStudent() === $this) {
                $studentTerm->setStudent(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Address>
     */
    public function getAddresses(): Collection
    {
        return $this->addresses;
    }

    public function addAddress(Address $address): static
    {
        if (!$this->addresses->contains($address)) {
            $this->addresses->add($address);
            $address->setUser($this);
        }

        return $this;
    }

    public function removeAddress(Address $address): static
    {
        if ($this->addresses->removeElement($address)) {
            // set the owning side to null (unless already changed)
            if ($address->getUser() === $this) {
                $address->setUser(null);
            }
        }

        return $this;
    }

    public function isActive(): ?bool
    {
        return $this->is_active;
    }

    public function setIsActive(bool $is_active): static
    {
        $this->is_active = $is_active;

        return $this;
    }

}
