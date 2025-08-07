<?php

namespace App\Filament\Admin\Resources\SppPaymentResource\Pages;

use App\Filament\Admin\Resources\SppPaymentResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSppPayment extends EditRecord
{
    protected static string $resource = SppPaymentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
