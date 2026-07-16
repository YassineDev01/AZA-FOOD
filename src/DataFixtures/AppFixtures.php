<?php

namespace App\DataFixtures;

use App\Entity\User;
use App\Entity\ClientProfile;
use App\Entity\DeliveryProfile;
use App\Entity\EmployeeProfile;
use App\Entity\Address;
use App\Entity\Category;
use App\Entity\Product;
use App\Entity\Ingredient;
use App\Entity\Order;
use App\Enum\OrderStatus;
use App\Enum\UserRole;
use App\Entity\OrderItem;
use App\Entity\Delivery;
use App\Entity\Review;
use App\Entity\Promotion;
use App\Entity\OpeningHour;
use App\Entity\Notification;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public const ADMIN_REFERENCE = 'admin-user';
    public const EMPLOYEE_REFERENCE = 'employee-user';
    public const DELIVERY_REFERENCE = 'delivery-user';
    public const CLIENT1_REFERENCE = 'client1-user';
    public const CLIENT2_REFERENCE = 'client2-user';

    public function __construct(private UserPasswordHasherInterface $passwordHasher)
    {
    }

    public function load(ObjectManager $manager): void
    {
        // ========== USERS & PROFILES ==========
        
        // Admin
        $admin = $this->createUser('admin@aza.com', 'admin123', [UserRole::ROLE_ADMIN]);
        $manager->persist($admin);
        $this->setReference(self::ADMIN_REFERENCE, $admin);

        // Employee
        $employee = $this->createUser('employee@aza.com', 'employee123', [UserRole::ROLE_EMPLOYEE]);
        $employeeProfile = new EmployeeProfile();
        $employeeProfile->setUser($employee);
        $employeeProfile->setFirstname('Emma');
        $employeeProfile->setLastname('Durand');
        $employeeProfile->setPhone('06 12 34 56 78');
        $employeeProfile->setHireDate(new \DateTimeImmutable('2023-01-15'));
        $employeeProfile->setPosition('Manager');
        $manager->persist($employee);
        $manager->persist($employeeProfile);
        $this->setReference(self::EMPLOYEE_REFERENCE, $employee);

        // Delivery Person
        $delivery = $this->createUser('delivery@aza.com', 'delivery123', [UserRole::ROLE_DELIVERY]);
        $deliveryProfile = new DeliveryProfile();
        $deliveryProfile->setUser($delivery);
        $deliveryProfile->setFirstname('Louis');
        $deliveryProfile->setLastname('Martin');
        $deliveryProfile->setPhone('06 98 76 54 32');
        $deliveryProfile->setVehicleType('Scooter');
        $deliveryProfile->setIsAvailable(true);
        $manager->persist($delivery);
        $manager->persist($deliveryProfile);
        $this->setReference(self::DELIVERY_REFERENCE, $delivery);

        // Clients
        $client1 = $this->createUser('client1@example.com', 'client123', [UserRole::ROLE_CLIENT]);
        $clientProfile1 = new ClientProfile();
        $clientProfile1->setUser($client1);
        $clientProfile1->setFirstname('Alice');
        $clientProfile1->setLastname('Martin');
        $clientProfile1->setPhone('07 11 22 33 44');
        $manager->persist($client1);
        $manager->persist($clientProfile1);
        $this->setReference(self::CLIENT1_REFERENCE, $client1);

        $client2 = $this->createUser('client2@example.com', 'client123', [UserRole::ROLE_CLIENT]);
        $clientProfile2 = new ClientProfile();
        $clientProfile2->setUser($client2);
        $clientProfile2->setFirstname('Bob');
        $clientProfile2->setLastname('Durand');
        $clientProfile2->setPhone('07 55 66 77 88');
        $manager->persist($client2);
        $manager->persist($clientProfile2);
        $this->setReference(self::CLIENT2_REFERENCE, $client2);

        // ========== ADDRESSES ==========
        
        $address1 = new Address();
        $address1->setUser($client1);
        $address1->setStreet('123 Rue de Paris');
        $address1->setCity('Paris');
        $address1->setPostalCode('75001');
        $address1->setCountry('France');
        $manager->persist($address1);

        $address2 = new Address();
        $address2->setUser($client2);
        $address2->setStreet('456 Avenue des Champs');
        $address2->setCity('Lyon');
        $address2->setPostalCode('69000');
        $address2->setCountry('France');
        $manager->persist($address2);

        // ========== CATEGORIES ==========
        
        $categories = [];
        $categoryNames = ['Burgers', 'Pizzas', 'Frites', 'Boissons', 'Desserts'];
        
        foreach ($categoryNames as $name) {
            $category = new Category();
            $category->setName($name);
            $manager->persist($category);
            $categories[$name] = $category;
        }

        // ========== PRODUCTS ==========
        
        // Burgers
        $burgerClassic = new Product();
        $burgerClassic->setCategory($categories['Burgers']);
        $burgerClassic->setName('Burger Classique');
        $burgerClassic->setDescription('Délicieux burger avec steak haché, tomate et laitue');
        $burgerClassic->setPrice('8.99');
        $burgerClassic->setIsAvailable(true);
        $manager->persist($burgerClassic);

        $burgerCheese = new Product();
        $burgerCheese->setCategory($categories['Burgers']);
        $burgerCheese->setName('Burger Cheese');
        $burgerCheese->setDescription('Burger avec double fromage et bacon');
        $burgerCheese->setPrice('10.99');
        $burgerCheese->setIsAvailable(true);
        $manager->persist($burgerCheese);

        // Frites
        $frites = new Product();
        $frites->setCategory($categories['Frites']);
        $frites->setName('Frites Croustillantes');
        $frites->setDescription('Frites fraiches et croustillantes');
        $frites->setPrice('3.99');
        $frites->setIsAvailable(true);
        $manager->persist($frites);

        // Boissons
        $cola = new Product();
        $cola->setCategory($categories['Boissons']);
        $cola->setName('Cola 33cl');
        $cola->setDescription('Soda frais et pétillant');
        $cola->setPrice('2.50');
        $cola->setIsAvailable(true);
        $manager->persist($cola);

        // Desserts
        $glace = new Product();
        $glace->setCategory($categories['Desserts']);
        $glace->setName('Glace Vanille');
        $glace->setDescription('Glace vanille généreuse');
        $glace->setPrice('4.50');
        $glace->setIsAvailable(true);
        $manager->persist($glace);

        // ========== INGREDIENTS ==========


// Création des ingrédients disponibles

$oignon = new Ingredient();
$oignon->setName('Oignon');
$oignon->setStock(50);
$oignon->setIsExtra(false);
$oignon->setExtraPrice('0.00');

$manager->persist($oignon);



$fromage = new Ingredient();
$fromage->setName('Fromage');
$fromage->setStock(100);
$fromage->setIsExtra(true);
$fromage->setExtraPrice('0.50');

$manager->persist($fromage);



$bacon = new Ingredient();
$bacon->setName('Bacon');
$bacon->setStock(80);
$bacon->setIsExtra(true);
$bacon->setExtraPrice('1.00');

$manager->persist($bacon);



$salade = new Ingredient();
$salade->setName('Salade');
$salade->setStock(40);
$salade->setIsExtra(false);
$salade->setExtraPrice('0.00');

$manager->persist($salade);



// Association avec les produits


$burgerClassic
    ->addIngredient($oignon)
    ->addIngredient($fromage)
    ->addIngredient($salade);



$burgerCheese
    ->addIngredient($fromage)
    ->addIngredient($bacon)
    ->addIngredient($salade);



$frites
    ->addIngredient($fromage);

        // ========== PROMOTIONS ==========
        
        $promo1 = new Promotion();
        $promo1->setName('Réduction Burgers');
        $promo1->setType('category');
        $promo1->setTargetId($categories['Burgers']->getId());
        $promo1->setDiscount('10.00');
        $promo1->setStartDate(new \DateTimeImmutable());
        $promo1->setEndDate(new \DateTimeImmutable('+1 month'));
        $manager->persist($promo1);

        // ========== OPENING HOURS ==========
        
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        $openTime = new \DateTime('11:00');
        $closeTime = new \DateTime('23:00');

        foreach ($days as $day) {
            $openingHour = new OpeningHour();
            $openingHour->setDay($day);
            $openingHour->setOpenTime($openTime);
            $openingHour->setCloseTime($closeTime);
            $manager->persist($openingHour);
        }

        // ========== ORDERS & ORDER ITEMS ==========
        
        $order1 = new Order();
        $order1->setUser($client1);
        $order1->setType('delivery');
        $order1->setStatus(OrderStatus::PENDING);
        $order1->setTotalPrice('25.48');
        $order1->setDeliveryPrice('2.50');
        $manager->persist($order1);

        $orderItem1 = new OrderItem();
        $orderItem1->setOrder($order1);
        $orderItem1->setProduct($burgerClassic);
        $orderItem1->setQuantity(2);
        $orderItem1->setUnitPrice('8.99');
        $manager->persist($orderItem1);

        $orderItem2 = new OrderItem();
        $orderItem2->setOrder($order1);
        $orderItem2->setProduct($frites);
        $orderItem2->setQuantity(1);
        $orderItem2->setUnitPrice('3.99');
        $manager->persist($orderItem2);

        $orderItem3 = new OrderItem();
        $orderItem3->setOrder($order1);
        $orderItem3->setProduct($cola);
        $orderItem3->setQuantity(2);
        $orderItem3->setUnitPrice('2.50');
        $manager->persist($orderItem3);

        $order2 = new Order();
        $order2->setUser($client2);
        $order2->setType('delivery');
        $order2->setStatus(OrderStatus::PREPARING);
        $order2->setTotalPrice('14.48');
        $order2->setDeliveryPrice('2.00');
        $manager->persist($order2);

        $orderItem4 = new OrderItem();
        $orderItem4->setOrder($order2);
        $orderItem4->setProduct($burgerCheese);
        $orderItem4->setQuantity(1);
        $orderItem4->setUnitPrice('10.99');
        $manager->persist($orderItem4);

        $orderItem5 = new OrderItem();
        $orderItem5->setOrder($order2);
        $orderItem5->setProduct($cola);
        $orderItem5->setQuantity(1);
        $orderItem5->setUnitPrice('2.50');
        $manager->persist($orderItem5);

        // ========== DELIVERIES ==========
        
        $delivery1 = new Delivery();
        $delivery1->setOrder($order1);
        $delivery1->setAddress($address1);
        $delivery1->setDeliveryPerson($delivery);
        $delivery1->setDistanceKm('5.5');
        $delivery1->setDeliveryPrice('2.50');
        $delivery1->setStatus('pending');
        $manager->persist($delivery1);

        // ========== REVIEWS ==========
        
        $review1 = new Review();
        $review1->setUser($client1);
        $review1->setProduct($burgerClassic);
        $review1->setRating(5);
        $review1->setComment('Excellent burger ! Très savoureux et bien garni.');
        $manager->persist($review1);

        $review2 = new Review();
        $review2->setUser($client2);
        $review2->setProduct($frites);
        $review2->setRating(4);
        $review2->setComment('Bonnes frites, bien croustillantes.');
        $manager->persist($review2);

        // ========== NOTIFICATIONS ==========
        
        $notif1 = new Notification();
        $notif1->setUser($client1);
        $notif1->setMessage('Votre commande a été validée');
        $notif1->setType('order_confirmed');
        $notif1->setIsRead(false);
        $manager->persist($notif1);

        $notif2 = new Notification();
        $notif2->setUser($client1);
        $notif2->setMessage('Votre commande est en préparation');
        $notif2->setType('order_preparing');
        $notif2->setIsRead(true);
        $manager->persist($notif2);

        $manager->flush();
    }

    private function createUser(string $email, string $password, array $roles): User
    {
        $user = new User();
        $user->setEmail($email);
        $user->setPassword($this->passwordHasher->hashPassword($user, $password));
        // Accept strings or UserRole enums
        $roleStrings = array_map(fn($r) => $r instanceof \App\Enum\UserRole ? $r->value : (string)$r, $roles);
        $user->setRoles($roleStrings);
        $user->setIsActive(true);

        return $user;
    }
}
