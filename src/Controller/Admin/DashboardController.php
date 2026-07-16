<?php

namespace App\Controller\Admin;

use App\Entity\Order;
use App\Entity\User;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\Authorization\AuthorizationCheckerInterface;

#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
class DashboardController extends AbstractDashboardController
{
    public function __construct(
        private AuthorizationCheckerInterface $authorizationChecker,
        private AdminUrlGenerator $adminUrlGenerator
    ) {
    }

    public function index(): Response
    {
        return $this->render('@EasyAdmin/page/content.html.twig', [
            'content' => '<h1>Bienvenue dans le back office AZA</h1>',
        ]);
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('AZA Back Office');
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('Tableau de bord', 'fa fa-home');

        yield MenuItem::linkToUrl(
            'Ingredients',
            'fa fa-lemon',
            $this->adminUrlGenerator
                ->setController(IngredientCrudController::class)
                ->generateUrl()
        );

        yield MenuItem::linkToUrl(
            'Produts',
            'fa fa-box',
            $this->adminUrlGenerator
                ->setController(ProductCrudController::class)
                ->generateUrl()
        );

        if ($this->authorizationChecker->isGranted('ROLE_ADMIN')) {
            yield MenuItem::linkToUrl(
                'Utilisateurs',
                'fa fa-users',
                $this->adminUrlGenerator
                    ->setController(AdminUserCrudController::class)
                    ->generateUrl()
            );
        }
    }
}