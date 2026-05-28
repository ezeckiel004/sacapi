<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ThemeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'identifier' => $this->identifier,
            'bg_page' => $this->bg_page,
            'text_primary' => $this->text_primary,
            'text_muted' => $this->text_muted,
            'accent' => $this->accent,
            'accent_hover' => $this->accent_hover,
            'card_bg' => $this->card_bg,
            'border' => $this->border,
            'is_active' => $this->is_active,
        ];
    }
}
