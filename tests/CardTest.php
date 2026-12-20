<?php

use config\Config;
use config\ConfigMode;
use PHPUnit\Framework\TestCase;
use service\CardService;

final class CardTest extends TestCase
{
    private CardService $service;

    protected function setUp(): void{
        Config::setMode(ConfigMode::TESTMODE);
        $this->service = new CardService();
    }

    protected function tearDown(): void{
        Config::setMode(ConfigMode::DEBUGMODE);
    }

    public function testGetAllCards(): void{
        $cards = $this->service->getAllCards();
        $this->assertCount(1, $cards); // le nombre de cartes de ta base de test
    }

    public function testGetOneCardByID(): void{
        $card = $this->service->getCardById('01920000-0000-7000-8000-000000000001');
        $this->assertSame('Nom de la carte', $card->getName());
    }

    public function testGetNonExistentID(): void{
        $this->expectException(\Exception::class);
        $this->service->getCardById('id-inexistant');
    }
}