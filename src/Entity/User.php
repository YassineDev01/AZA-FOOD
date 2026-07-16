<?php

namespace App\Entity;

use App\Entity\Address;
use App\Entity\ClientProfile;
use App\Entity\DeliveryProfile;
use App\Entity\EmployeeProfile;
use App\Enum\UserRole;
use App\Entity\Notification;
use App\Entity\Order;
use App\Entity\Review;
use App\Repository\UserRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: '`user`')]
/**
 * Entité `User` - compte utilisateur principal.
 * Contient les informations d'authentification et les relations
 * vers les profils (client, employé, livreur), adresses, commandes, etc.
 */
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, unique: true)]
    private ?string $email = null;

    #[ORM\Column]
    private ?string $password = null;
    // Champ temporaire EasyAdmin
    private ?string $plainPassword = null;

    #[ORM\Column]
    // Rôles assignés à l'utilisateur (ex: ROLE_USER, ROLE_CLIENT...)
    private array $roles = [];

    #[ORM\Column]
    // Indique si le compte est actif (true) ou désactivé (false)
    private ?bool $isActive = true;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\OneToOne(mappedBy: 'user', cascade: ['persist', 'remove'])]
    private ?ClientProfile $clientProfile = null;

    #[ORM\OneToOne(mappedBy: 'user', cascade: ['persist', 'remove'])]
    private ?EmployeeProfile $employeeProfile = null;

    #[ORM\OneToOne(mappedBy: 'user', cascade: ['persist', 'remove'])]
    private ?DeliveryProfile $deliveryProfile = null;

    #[ORM\OneToMany(mappedBy: 'user', targetEntity: Address::class, cascade: ['persist', 'remove'])]
    private Collection $addresses;

    #[ORM\OneToMany(mappedBy: 'user', targetEntity: Order::class, cascade: ['persist', 'remove'])]
    private Collection $orders;

    #[ORM\OneToMany(mappedBy: 'user', targetEntity: Review::class, cascade: ['persist', 'remove'])]
    private Collection $reviews;

    #[ORM\OneToMany(mappedBy: 'user', targetEntity: Notification::class, cascade: ['persist', 'remove'])]
    private Collection $notifications;

    public function __construct()
    {
        $this->addresses = new ArrayCollection();
        $this->orders = new ArrayCollection();
        $this->reviews = new ArrayCollection();
        $this->notifications = new ArrayCollection();
        $this->createdAt = new \DateTimeImmutable();
    }

    /**
     * Récupère l'identifiant unique de l'utilisateur.
     * Simple: retourne l'ID en base, ou null si non créé.
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * Récupère l'email de l'utilisateur.
     * Simple: c'est l'identifiant de connexion.
     */
    public function getEmail(): ?string
    {
        return $this->email;
    }

    /**
     * Définit l'email de l'utilisateur.
     * Simple: met à jour l'adresse email et retourne l'objet pour chaîner.
     */
    public function setEmail(string $email): static
    {
        $this->email = $email;
        return $this;
    }

    /**
     * Récupère le mot de passe hashé.
     * Simple: retourne la valeur stockée (hachée), jamais le mot de passe clair.
     */
    public function getPassword(): ?string
    {
        return $this->password;
    }

    /**
     * Définit le mot de passe hashé.
     * Simple: passer un mot de passe déjà haché avant d'appeler cette méthode.
     */
    public function setPassword(string $password): static
    {
        $this->password = $password;
        return $this;
    }

    /**
     * Retourne la liste des rôles de l'utilisateur.
     * Simple: ajoute toujours `ROLE_USER` par défaut et enlève les doublons.
     */
    public function getRoles(): array
    {
        $roles = $this->roles;
        $roles[] = 'ROLE_USER';
        return array_unique($roles);
    }

    /**
     * Remplace la liste des rôles de l'utilisateur.
     * Simple: fournir un tableau de chaînes (ex: ['ROLE_CLIENT']).
     */
    public function setRoles(array $roles): static
    {
        $this->roles = $roles;
        return $this;
    }

    /**
     * Indique si le compte est activé.
     * Simple: true = actif, false = désactivé.
     */
    public function isActive(): ?bool
    {
        return $this->isActive;
    }

    /**
     * Active ou désactive le compte utilisateur.
     * Simple: passer true pour activer, false pour désactiver.
     */
    public function setIsActive(bool $isActive): static
    {
        $this->isActive = $isActive;
        return $this;
    }

    /**
     * Date de création du compte.
     * Simple: retourne un objet DateTimeImmutable indiquant quand le compte a été créé.
     */
    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    /**
     * Définit la date de création (utile pour les tests ou l'import).
     * Simple: fournir un DateTimeImmutable.
     */
    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;
        return $this;
    }

    /**
     * Récupère le profil client lié à cet utilisateur.
     * Simple: retourne l'objet ClientProfile ou null si aucun.
     */
    public function getClientProfile(): ?ClientProfile
    {
        return $this->clientProfile;
    }

    /**
     * Associe ou dissocie un profil client à l'utilisateur.
     * Simple: passer l'objet ClientProfile ou null pour retirer la liaison.
     */
    public function setClientProfile(?ClientProfile $clientProfile): static
    {
        if ($clientProfile === null && $this->clientProfile !== null) {
            if ($this->clientProfile !== null) {
                $this->clientProfile->setUser(null);
            }
        } else if ($clientProfile !== null && $clientProfile->getUser() !== $this) {
            $clientProfile->setUser($this);
        }
        $this->clientProfile = $clientProfile;
        return $this;
    }

    /**
     * Récupère le profil employé lié à cet utilisateur.
     * Simple: utile pour les comptes avec rôle employé.
     */
    public function getEmployeeProfile(): ?EmployeeProfile
    {
        return $this->employeeProfile;
    }

    /**
     * Associe ou dissocie un profil employé à l'utilisateur.
     * Simple: passez l'objet EmployeeProfile ou null.
     */
    public function setEmployeeProfile(?EmployeeProfile $employeeProfile): static
    {
        if ($employeeProfile === null && $this->employeeProfile !== null) {
            $this->employeeProfile->setUser(null);
        } elseif ($employeeProfile !== null && $employeeProfile->getUser() !== $this) {
            $employeeProfile->setUser($this);
        }

        $this->employeeProfile = $employeeProfile;
        return $this;
    }

    /**
     * Récupère le profil livreur lié à cet utilisateur.
     * Simple: retourne DeliveryProfile ou null.
     */
    public function getDeliveryProfile(): ?DeliveryProfile
    {
        return $this->deliveryProfile;
    }

    /**
     * Associe ou dissocie un profil livreur à l'utilisateur.
     * Simple: passez DeliveryProfile ou null.
     */
    public function setDeliveryProfile(?DeliveryProfile $deliveryProfile): static
    {
        if ($deliveryProfile === null && $this->deliveryProfile !== null) {
            $this->deliveryProfile->setUser(null);
        } elseif ($deliveryProfile !== null && $deliveryProfile->getUser() !== $this) {
            $deliveryProfile->setUser($this);
        }

        $this->deliveryProfile = $deliveryProfile;
        return $this;
    }

    /**
     * @return Collection<int, Address>
     */
    public function getAddresses(): Collection
    {
        return $this->addresses;
    }

    /**
     * Récupère la collection d'adresses de l'utilisateur.
     * Simple: retourne un objet Collection contenant les adresses.
     */
    public function addAddress(Address $address): static
    {
        if (!$this->addresses->contains($address)) {
            $this->addresses->add($address);
            $address->setUser($this);
        }
        return $this;
    }

    /**
     * Ajoute une adresse à l'utilisateur.
     * Simple: lie l'adresse à l'utilisateur et la sauvegarde via Doctrine.
     */
    public function removeAddress(Address $address): static
    {
        if ($this->addresses->removeElement($address)) {
            if ($address->getUser() === $this) {
                $address->setUser(null);
            }
        }
        return $this;
    }

    /**
     * @return Collection<int, Order>
     */
    public function getOrders(): Collection
    {
        return $this->orders;
    }

    /**
     * Récupère les commandes passées par l'utilisateur.
     * Simple: retourne une collection d'objets Order.
     */
    public function addOrder(Order $order): static
    {
        if (!$this->orders->contains($order)) {
            $this->orders->add($order);
            $order->setUser($this);
        }
        return $this;
    }

    /**
     * Ajoute une commande à l'utilisateur.
     * Simple: lie la commande à l'utilisateur.
     */
    public function removeOrder(Order $order): static
    {
        if ($this->orders->removeElement($order)) {
            if ($order->getUser() === $this) {
                $order->setUser(null);
            }
        }
        return $this;
    }

    /**
     * @return Collection<int, Review>
     */
    public function getReviews(): Collection
    {
        return $this->reviews;
    }

    /**
     * Récupère les avis laissés par l'utilisateur.
     * Simple: retourne une collection de Review.
     */
    public function addReview(Review $review): static
    {
        if (!$this->reviews->contains($review)) {
            $this->reviews->add($review);
            $review->setUser($this);
        }
        return $this;
    }

    /**
     * Ajoute un avis pour l'utilisateur.
     * Simple: lie l'avis à l'utilisateur.
     */
    public function removeReview(Review $review): static
    {
        if ($this->reviews->removeElement($review)) {
            if ($review->getUser() === $this) {
                $review->setUser(null);
            }
        }
        return $this;
    }

    /**
     * @return Collection<int, Notification>
     */
    public function getNotifications(): Collection
    {
        return $this->notifications;
    }

    /**
     * Récupère les notifications de l'utilisateur.
     * Simple: retourne une collection de Notification.
     */
    public function addNotification(Notification $notification): static
    {
        if (!$this->notifications->contains($notification)) {
            $this->notifications->add($notification);
            $notification->setUser($this);
        }
        return $this;
    }

    /**
     * Ajoute une notification à l'utilisateur.
     * Simple: lie la notification à l'utilisateur.
     */
    public function removeNotification(Notification $notification): static
    {
        if ($this->notifications->removeElement($notification)) {
            if ($notification->getUser() === $this) {
                $notification->setUser(null);
            }
        }
        return $this;
    }

    public function eraseCredentials(): void
    {
        // If you store any temporary, sensitive data on the user, clear it here
    }

    /**
     * Efface les données sensibles temporaires.
     * Simple: appeler si vous avez des champs temporaires à nettoyer.
     */

    /**
     * Retourne l'identifiant de connexion (email).
     * Simple: utilisé par le système de sécurité Symfony.
     */
    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }
    // Retourne l'identifiant unique de l'utilisateur (email)

    /**
     * Retourne les rôles de l'utilisateur sous forme d'enums `UserRole`.
     *
     * @return UserRole[]
     */
    /**
     * Retourne les rôles sous forme d'enums `UserRole`.
     * Simple: facilite le travail avec les rôles en tant qu'objets.
     */
    public function getRoleEnums(): array
    {
        $enums = [];
        foreach ($this->roles as $r) {
            try {
                $enums[] = UserRole::from($r);
            } catch (\ValueError $e) {
                // ignore unknown roles
            }
        }
        return $enums;
    }

    /**
     * Ajoute un rôle (`UserRole`) à l'utilisateur s'il n'est pas déjà présent.
     */
    /**
     * Ajoute un rôle à l'utilisateur (en enum `UserRole`).
     * Simple: empêche les doublons.
     */
    public function addRoleEnum(UserRole $role): static
    {
        $value = $role->value;
        if (!in_array($value, $this->roles, true)) {
            $this->roles[] = $value;
        }
        return $this;
    }

    public function getPlainPassword(): ?string
{
    return $this->plainPassword;
}


public function setPlainPassword(?string $plainPassword): static
{
    $this->plainPassword = $plainPassword;

    return $this;
}
}
