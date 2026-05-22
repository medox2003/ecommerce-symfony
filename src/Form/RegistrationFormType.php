<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\IsTrue;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

final class RegistrationFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('fullName', TextType::class, [
                'label' => 'Full Name',
                'attr'  => ['placeholder' => 'Enter your full name', 'class' => 'form-control'],
            ])
            ->add('email', EmailType::class, [
                'label' => 'Email address',
                'attr'  => ['placeholder' => 'Enter your email', 'class' => 'form-control'],
            ])
            ->add('plainPassword', RepeatedType::class, [
                'type'            => PasswordType::class,
                'mapped'          => false,
                'invalid_message' => 'The password fields must match.',
                'first_options'   => [
                    'label' => 'Password',
                    'attr'  => ['placeholder' => 'Create a password', 'class' => 'form-control', 'autocomplete' => 'new-password'],
                ],
                'second_options' => [
                    'label' => 'Confirm Password',
                    'attr'  => ['placeholder' => 'Confirm your password', 'class' => 'form-control', 'autocomplete' => 'new-password'],
                ],
                'constraints' => [
                    new NotBlank(message: 'Please enter a password'),
                    new Length(min: 8, minMessage: 'Your password should be at least {{ limit }} characters', max: 4096),
                ],
            ])
            ->add('agreeTerms', CheckboxType::class, [
                'label'       => 'I agree to the Terms & Conditions',
                'mapped'      => false,
                'constraints' => [new IsTrue(message: 'You must agree to the Terms & Conditions.')],
                'attr'        => ['class' => 'form-check-input'],
                'label_attr'  => ['class' => 'form-check-label'],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}
