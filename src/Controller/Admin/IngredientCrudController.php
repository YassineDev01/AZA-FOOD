<?php

namespace App\Controller\Admin;

use App\Entity\Ingredient;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;

use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\MoneyField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\Field;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;

use Vich\UploaderBundle\Form\Type\VichImageType;


class IngredientCrudController extends AbstractCrudController
{

    public static function getEntityFqcn(): string
    {
        return Ingredient::class;
    }



    public function configureFields(string $pageName): iterable
    {

        // ID uniquement en lecture
        yield IdField::new('id')
            ->hideOnForm();



        // Nom de l'ingrédient
        // Exemple : Steak, Fromage, Sauce
        yield TextField::new('name')
            ->setLabel('Nom de l\'ingrédient');



        // Stock disponible
        // Exemple : 50
        yield IntegerField::new('stock')
            ->setLabel('Stock disponible');



        // Image de l'ingrédient
        yield Field::new('imageFile')
            ->setLabel('Image')
            ->setFormType(VichImageType::class)
            ->onlyOnForms();



        // Affichage de l'image dans la liste
        yield ImageField::new('image')
            ->setLabel('Ingrédient image')
            ->setBasePath('uploads/ingredients')
            ->onlyOnIndex();



        // Indique si c'est un supplément
        yield BooleanField::new('isExtra')
            ->setLabel('Supplément');



        // Prix supplémentaire
        // Exemple : +0.50 €
        yield MoneyField::new('extraPrice')
            ->setCurrency('EUR')
            ->setLabel('Prix supplément');

    }
}