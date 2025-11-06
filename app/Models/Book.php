<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book
{
    public string $id;
    public string $title;
    public float $price;
    public int $quantity;
    public string $description;

    public function __construct(string $title, float $price, int $quantity, string $description)
    {
        $this->id = uniqid();
        $this->title = $title;
        $this->price = $price;
        $this->quantity = $quantity;
        $this->description = $description;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'price' => $this->price,
            'quantity' => $this->quantity,
            'description' => $this->description,
        ];
    }

    public function update(array $data): void
    {
        if (isset($data['price'])) $this->price = $data['price'];
        if (isset($data['quantity'])) $this->quantity = $data['quantity'];
        if (isset($data['description'])) $this->description = $data['description'];
    }

}
