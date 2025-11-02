<?php

namespace App\Form;

use App\Entity\Recipe;
use Dom\Text;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Event\PostSubmitEvent;
use Symfony\Component\Form\Event\PreSubmitEvent;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType as TypeTextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\String\Slugger\AsciiSlugger;
use Symfony\Component\Form\Extension\Core\Type\TextType;


class RecipeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title')
            ->add('slug', TextType::class, [
                'required' => false,
                'help' => 'Si vous laissez ce champ vide, le slug sera généré automatiquement à partir du titre',
            ])
            ->add('content')
            ->add('duration')

            ->add('save', SubmitType::class, [
                'label' => 'Enregistrer'
            ])
            //ajouter un écouteur d'événement pour générer le slug avant la soumission du formulaire
            ->addEventListener(FormEvents::PRE_SUBMIT, $this->autoSlug(...))
            //ajouter un écouteur d'événement pour définir createdAt et updatedAt après la soumission du formulaire
            ->addEventListener(FormEvents::POST_SUBMIT, $this->autoCreatedAt(...))
            ->addEventListener(FormEvents::POST_SUBMIT, $this->autoUpdatedAt(...))

        ;
            
    }
    //mettre à jour la date de modification à chaque modification

    public function autoUpdatedAt(PostSubmitEvent $event): void
    {
        $recipe = $event->getData();

        $recipe->setUpdatedAt(new \DateTimeImmutable());
    }

    //mettre la date de création si elle n'existe pas
     public function autoCreatedAt(PostSubmitEvent $event): void
    {
        $recipe = $event->getData(); // this is your Recipe entity

        if (null === $recipe->getCreatedAt()) {
            $recipe->setCreatedAt(new \DateTimeImmutable());
        }
    }

    public function autoSlug(PreSubmitEvent $event): void
    {
      $data = $event->getData();
      if (empty($data['slug'])) {
          $slugger = new AsciiSlugger();
          $data['slug'] = strtolower($slugger->slug($data['title']));
            $event->setData($data);
      }
    }


    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Recipe::class,
        ]);
    }
}
