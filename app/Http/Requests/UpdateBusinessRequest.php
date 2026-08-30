<?php

namespace App\Http\Requests;

use App\Models\Business;

class UpdateBusinessRequest extends StoreBusinessRequest
{
    public function authorize(): bool
    {
        $business = $this->route('business');

        return $business instanceof Business
            && $this->user()?->can('update', $business);
    }
}
