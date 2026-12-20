<?php

namespace models;
class CardDAO extends BasePDODAO{
    public function getAll(): array{
        return $this->execRequest("select * from card")->fetchAll();
    }

    public function getById(string $id): ?array{
        $result = $this->execRequest("select * from card where id=?", [$id])->fetch();
        if ($result===false) {
            throw new \Exception("Carte introuvable : $id");

        }
        return $result;
    }
}