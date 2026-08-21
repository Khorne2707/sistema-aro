<?php

namespace App\Events;

use App\Models\Contact;
use Illuminate\Foundation\Events\Dispatchable;

class ContactCreated
{
    use Dispatchable;

    public function __construct(public Contact $contact)
    {
    }
}
