<?php

namespace models;
class Card{
    private ?string $id = null;
    private string $name;
    private string $cost;
    private string $types;
    private ?string $flavortext = null;
    private ?string $textbox = null;
    private string $rarity;
    private ?int $power = null;
    private ?int $toughness = null;
    private string $extension;
    private ?string $illustrator;
    private string $urlImg;

    public function getId(): ?string { return $this->id; }
    public function setId(?string $id): void { $this->id = $id; }

    public function getName(): string { return $this->name; }
    public function setName(string $name): void { $this->name = $name; }

    public function hydrate(array $data): void{
    foreach ($data as $key => $value) {
        $method = 'set' . str_replace('_', '', ucwords($key, '_'));
        if (method_exists($this, $method)) {
            $this->$method($value);
        }
    }
}}

