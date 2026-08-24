<?php

namespace Tests\Feature;

use Tests\TestCase;

class FinancialRouteSecurityTest extends TestCase
{
    public function test_guests_cannot_access_financial_modules(): void
    {
        foreach ([
            '/cash-accounts',
            '/cash-movements',
            '/clients',
            '/suppliers',
            '/payables',
        ] as $uri) {
            $this->get($uri)->assertRedirect('/login');
        }
    }
}
