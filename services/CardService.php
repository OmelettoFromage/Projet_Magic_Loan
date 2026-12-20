<?php 

namespace models;

use models\Card;
use models\CardDAO;

class CardService{
    private CardDAO $cardDAO;
    public function __construct() {
        $this->cardDAO = new CardDAO();
    }

    public function getAllCards(): array {
        return array_map(fn(array $row) => $this->toCard($row), $this-> cardDAO->getAll());
    }

    public function getCardById(string $id): Card {
        return $this->toCard($this->cardDAO->getCardById($id));

    }

    private function toCard(array $row): Card {
        $card= new Card();
        $card->hydrate($row);
        return $card;
    }
}