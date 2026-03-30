<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'name' => $this->name,
            'username' => $this->username,
            'email' => $this->email,

            'address' => [
                'street' => $this->street,
                'suite' => $this->suite,
                'city' => $this->city,
                'zipcode' => $this->zipcode,
                'geo' => [
                    'lat' => $this->lat,
                    'lng' => $this->lng,
                ],
            ],
            'phone' => $this->phone,
            'website' => $this->website,
            'company' => [
                'name' => $this->company_name,
                'catch_phrase' => $this->company_catch_phrase,
                'bs' => $this->company_bs,
            ],
        ];
    }
}
