<?php

namespace App\Controller\Admin;

use App\Entity\Member;
use Doctrine\ORM\EntityManagerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class MemberCrudController extends BaseCrudController
{
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public static function getEntityFqcn(): string
    {
        return Member::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        $crud = parent::configureCrud($crud);

        return $crud
            ->setEntityLabelInSingular('Membre')
            ->setEntityLabelInPlural('Membres')
        ;
    }

    public function configureActions(Actions $actions): Actions
    {
        $actions = parent::configureActions($actions);

        return $actions
            // The current admin can't delete himself
            ->update(Crud::PAGE_INDEX, Action::DELETE, function (Action $action) {
                return $action->displayIf(function ($entity) {
                    return $entity->getId() !== $this->getUser()->getId();
                });
            });
    }

    public function configureFields(string $pageName): iterable
    {
        $currentUser = $this->getUser();
        $context = $this->getContext();
        $entity = $context?->getEntity()?->getInstance();

        yield IdField::new('id')->hideOnForm();
        yield TextField::new('email', 'Email');
        yield TextField::new('firstName', 'Prénom');
        yield TextField::new('lastName', 'Nom');
        yield ChoiceField::new('roles', 'Rôles')
            ->setChoices([
                'Utilisateur' => 'ROLE_USER',
                'Organisateur' => 'ROLE_ORGANISER',
                'Administrateur' => 'ROLE_ADMIN',
            ])
            ->allowMultipleChoices();

        // current admin can't modify his own password in the admin panel,
        // do it later for all users, and add a simple "forgotten password" button on the login page
        if (Crud::PAGE_EDIT === $pageName && $entity && $entity->getId() === $currentUser->getId()) {
            return;
        }

        yield TextField::new('password', 'Mot de passe')
            ->setFormType(PasswordType::class)
            ->onlyOnForms()
            ->setRequired(false)
            ->setFormTypeOptions([
                'mapped' => false,
                'empty_data' => '',
                'attr' => ['autocomplete' => 'new-password'],
            ]);
    }

    public function persistEntity(EntityManagerInterface $entityManager, $entityInstance): void
    {
        $this->setUserPassword($entityInstance);
        parent::persistEntity($entityManager, $entityInstance);
    }

    public function updateEntity(EntityManagerInterface $entityManager, $entityInstance): void
    {
        $this->setUserPassword($entityInstance);
        parent::updateEntity($entityManager, $entityInstance);
    }

    private function setUserPassword($entityInstance): void
    {
        if (!$entityInstance instanceof Member) {
            return;
        }

        $request = $this->getContext()->getRequest();
        $formData = $request->request->all()['Member'] ?? [];
        $password = $formData['password'] ?? null;

        if ($password) {
            $hashedPassword = $this->passwordHasher->hashPassword($entityInstance, $password);
            $entityInstance->setPassword($hashedPassword);
        }
    }

    // to block delete option via URL
    public function deleteEntity(EntityManagerInterface $entityManager, $entityInstance): void
    {
        if ($entityInstance->getId() === $this->getUser()->getId()) {
            $this->addFlash('danger', 'Vous ne pouvez pas supprimer votre propre compte.');

            return;
        }

        parent::deleteEntity($entityManager, $entityInstance);
    }
}
