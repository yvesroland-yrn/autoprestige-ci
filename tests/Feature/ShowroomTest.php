<?php

namespace Tests\Feature;

use Tests\TestCase;

class ShowroomTest extends TestCase
{
    public function test_showroom_page_loads(): void
    {
        $this->get('/showroom')->assertOk()->assertSee('srCanvas', false)->assertSee('models/demo-car.glb', false);
    }

    public function test_showroom_opens_a_given_car(): void
    {
        $this->get('/showroom/byd-sealion-07')->assertOk()->assertSee('BYD Sealion 07');
    }

    public function test_unknown_car_returns_404(): void
    {
        $this->get('/showroom/voiture-inconnue')->assertNotFound();
    }
}
