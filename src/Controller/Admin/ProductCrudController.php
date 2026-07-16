<?php

namespace App\Controller\Admin;

use App\Entity\Product;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;

use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\MoneyField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\FormField;
use EasyCorp\Bundle\EasyAdminBundle\Field\Field;
use Vich\UploaderBundle\Form\Type\VichImageType;
 use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;


class ProductCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Product::class;
    }


    public function configureFields(string $pageName): iterable
    {
        // //aficher l'image dans la liste taille 100px
        // yield ImageField::new('image')
        //     ->setLabel('Image')
        //     ->setBasePath('uploads/images');
            

        // ID uniquement en lecture
        yield IdField::new('id')
            ->hideOnForm();


        yield TextField::new('name')
            ->setLabel('Nom du produit');


        yield TextEditorField::new('description')
            ->setLabel('Description');


        yield MoneyField::new('price')
            ->setCurrency('EUR')
            ->setLabel('Prix');


        yield BooleanField::new('isAvailable')
            ->setLabel('Disponible');


        yield AssociationField::new('category')
            ->setLabel('Catégorie');


        // Sélection des ingrédients existants
        yield AssociationField::new('ingredients')
            ->setLabel('Ingrédients')
            ->setFormTypeOption('multiple', true);


        // IMAGE
        yield FormField::addFieldset('Image');
        
        yield Field::new('imageFile')
            ->setLabel('Image du produit')
            ->setFormType(VichImageType::class)
            ->onlyOnForms();
        
        yield ImageField::new('image')
            ->setLabel('Image')
            ->setBasePath('/uploads/products')
            ->setUploadDir('public/uploads/products');
        
        }

}