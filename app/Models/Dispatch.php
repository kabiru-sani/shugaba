<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dispatch extends Model
{
    protected $fillable = [
        'category',
        'date_label',
        'read_time',
        'title',
        'image',
        'fit',
        'excerpt',
        'body',
        'is_featured',
        'is_published',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function bodyParagraphs(): array
    {
        return array_values(array_filter(
            array_map('trim', preg_split("/\R{2,}/", (string) $this->body) ?: [])
        ));
    }
}
