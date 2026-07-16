<?php

namespace App\Controller\Admin;

use App\Entity\User;
use App\Entity\ClientProfile;
use App\Entity\EmployeeProfile;
use App\Entity\DeliveryProfile;

use App\Enum\UserRole;

use Doctrine\ORM\EntityManagerInterface;

use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;

use EasyCorp\Bundle\EasyAdminBundle\Field\EmailField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;

use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;


#[IsGranted('ROLE_ADMIN')]
class AdminUserCrudController extends AbstractCrudController
{

    private UserPasswordHasherInterface $passwordHasher;


    public function __construct(
        UserPasswordHasherInterface $passwordHasher
    ) {
        $this->passwordHasher = $passwordHasher;
    }



    public static function getEntityFqcn(): string
    {
        return User::class;
    }



    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Utilisateur')
            ->setEntityLabelInPlural('Utilisateurs')
            ->setPageTitle(
                Crud::PAGE_INDEX,
                'Gestion des utilisateurs'
            );
    }



    public function configureFields(string $pageName): iterable
    {

        /*
         * Email
         */
        yield EmailField::new('email')
            ->setLabel('Email');



        /*
         * Mot de passe temporaire
         */
        yield TextField::new('plainPassword')
            ->setLabel('Mot de passe')
            ->onlyOnForms();



        /*
         * Rôles
         */
        yield ChoiceField::new('roles')
            ->setLabel('Rôle')
            ->setChoices([

                'Administrateur'
                    => UserRole::ROLE_ADMIN->value,

                'Client'
                    => UserRole::ROLE_CLIENT->value,

                'Employé'
                    => UserRole::ROLE_EMPLOYEE->value,

                'Livreur'
                    => UserRole::ROLE_DELIVERY->value,

            ])
            ->allowMultipleChoices();



        /*
         * Actif
         */
        yield BooleanField::new('isActive')
            ->setLabel('Actif');



        /*
         * Date création
         */
        yield DateTimeField::new('createdAt')
            ->onlyOnIndex()
            ->setLabel('Créé le');



        /*
         * Affichage des profils
         * seulement dans détail
         */

        yield AssociationField::new('clientProfile')
            ->setLabel('Profil Client')
            ->onlyOnDetail();


        yield AssociationField::new('employeeProfile')
            ->setLabel('Profil Employé')
            ->onlyOnDetail();


        yield AssociationField::new('deliveryProfile')
            ->setLabel('Profil Livreur')
            ->onlyOnDetail();

    }




    /**
     * Création utilisateur
     */
    public function persistEntity(
        EntityManagerInterface $entityManager,
        $entityInstance
    ): void {


        if ($entityInstance instanceof User) {


            /*
             * 1 - Hash mot de passe
             */

            $plainPassword =
                $entityInstance->getPlainPassword();


            if ($plainPassword) {

                $entityInstance->setPassword(

                    $this->passwordHasher
                        ->hashPassword(
                            $entityInstance,
                            $plainPassword
                        )

                );

            }



            /*
             * 2 - Création du profil selon le rôle
             */


            $roles = $entityInstance->getRoles();



            // CLIENT

            if (
                in_array(
                    UserRole::ROLE_CLIENT->value,
                    $roles,
                    true
                )
            ) {


                $profile = new ClientProfile();


                $profile->setUser(
                    $entityInstance
                );


                $entityInstance->setClientProfile(
                    $profile
                );


                $entityManager->persist(
                    $profile
                );

            }





            // EMPLOYEE

            if (
                in_array(
                    UserRole::ROLE_EMPLOYEE->value,
                    $roles,
                    true
                )
            ) {


                $profile = new EmployeeProfile();


                $profile->setUser(
                    $entityInstance
                );


                $entityInstance->setEmployeeProfile(
                    $profile
                );


                $entityManager->persist(
                    $profile
                );

            }





            // DELIVERY

            if (
                in_array(
                    UserRole::ROLE_DELIVERY->value,
                    $roles,
                    true
                )
            ) {


                $profile = new DeliveryProfile();


                $profile->setUser(
                    $entityInstance
                );


                $entityInstance->setDeliveryProfile(
                    $profile
                );


                $entityManager->persist(
                    $profile
                );

            }

        }



        parent::persistEntity(
            $entityManager,
            $entityInstance
        );

    }




    public function configureActions(
        Actions $actions
    ): Actions {


        return $actions

            ->setPermission(
                Action::NEW,
                'ROLE_ADMIN'
            )

            ->setPermission(
                Action::EDIT,
                'ROLE_ADMIN'
            )

            ->disable(
                Action::DELETE
            );

    }

}