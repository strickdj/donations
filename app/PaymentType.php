<?php

namespace App;

enum PaymentType: string
{
    case Card = 'CARD';
    case Check = 'CHECK';
    case Cash = 'CASH';
}
