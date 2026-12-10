<?php

namespace App\Contact;

use Symfony\Component\Validator\Constraints as Assert;

class ContactData
{
    #[Assert\NotBlank]
    #[Assert\Type('string')]
    #[Assert\Length(min: 300)]
    public ?string $name;

    public ?string $email;
    public ?string $subject;
    public ?string $message;
}
