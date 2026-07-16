<?php

namespace App\Tests\Entity;

use App\Entity\DeliveryProfile;
use App\Entity\EmployeeProfile;
use App\Entity\User;
use PHPUnit\Framework\TestCase;

class UserProfileTest extends TestCase
{
    public function testUserCanOwnEmployeeAndDeliveryProfiles(): void
    {
        $user = new User();

        $employeeProfile = new EmployeeProfile();
        $employeeProfile->setFirstname('Emma');
        $employeeProfile->setLastname('Durand');
        $employeeProfile->setPhone('0612345678');
        $employeeProfile->setHireDate(new \DateTimeImmutable('2023-01-15'));
        $employeeProfile->setPosition('Manager');

        $deliveryProfile = new DeliveryProfile();
        $deliveryProfile->setFirstname('Louis');
        $deliveryProfile->setLastname('Martin');
        $deliveryProfile->setPhone('0698765432');
        $deliveryProfile->setVehicleType('Scooter');
        $deliveryProfile->setIsAvailable(true);

        $user->setEmployeeProfile($employeeProfile);
        $user->setDeliveryProfile($deliveryProfile);

        $this->assertSame($employeeProfile, $user->getEmployeeProfile());
        $this->assertSame($deliveryProfile, $user->getDeliveryProfile());
        $this->assertSame($user, $employeeProfile->getUser());
        $this->assertSame($user, $deliveryProfile->getUser());
    }
}
