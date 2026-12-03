<?php

namespace App\Filament\Books\BusinessControlRecordResource\Pages;

use App\Filament\Books\BusinessControlRecordResource;
use Filament\Resources\Pages\ListRecords as BasePage;

class ListRecords extends BasePage
{
    protected static string $resource = BusinessControlRecordResource::class;
}
