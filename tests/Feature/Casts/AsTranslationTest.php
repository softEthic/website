<?php

use App\Casts\AsTranslation;
use App\Support\Translation;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Schema;

/**
 * A minimal model using the cast, backed by a table created for these tests.
 */
class TranslatableRecord extends Model
{
    public $timestamps = false;

    protected $guarded = [];

    protected function casts(): array
    {
        return ['name' => AsTranslation::class];
    }
}

beforeEach(function () {
    Schema::create('translatable_records', function (Blueprint $table) {
        $table->id();
        $table->json('name')->nullable();
    });
});

it('stores every language in one JSON column', function () {
    TranslatableRecord::create(['name' => ['en' => 'Open data', 'fr' => 'Données ouvertes']]);

    $this->assertDatabaseHas('translatable_records', [
        'name' => '{"en":"Open data","fr":"Données ouvertes"}',
    ]);
});

it('reads the text in the current language after loading from the database', function () {
    $record = TranslatableRecord::create(['name' => ['en' => 'Open data', 'fr' => 'Données ouvertes']]);
    App::setLocale('fr');

    $name = $record->fresh()->name;

    expect($name)->toBeInstanceOf(Translation::class)
        ->and((string) $name)->toBe('Données ouvertes');
});

it('falls back to English when the French text is missing', function () {
    $record = TranslatableRecord::create(['name' => ['en' => 'Open data']]);
    App::setLocale('fr');

    expect((string) $record->fresh()->name)->toBe('Open data');
});

it('updates only the current language when given a string', function () {
    $record = TranslatableRecord::create(['name' => ['en' => 'Open data', 'fr' => 'Données ouvertes']]);
    App::setLocale('fr');

    $record->update(['name' => 'Données libres']);

    expect($record->fresh()->name->all())->toBe(['en' => 'Open data', 'fr' => 'Données libres']);
});

it('serializes to the current language for page props', function () {
    $record = TranslatableRecord::create(['name' => ['en' => 'Open data', 'fr' => 'Données ouvertes']]);
    App::setLocale('fr');

    expect($record->fresh()->toArray()['name'])->toBe('Données ouvertes');
});

it('keeps an empty column as null', function () {
    $record = TranslatableRecord::create(['name' => null]);

    expect($record->fresh()->name)->toBeNull();
});

it('can be queried by language', function () {
    $openData = TranslatableRecord::create(['name' => ['en' => 'Open data', 'fr' => 'Données ouvertes']]);
    TranslatableRecord::create(['name' => ['en' => 'Transit map', 'fr' => 'Carte du transport']]);

    $found = TranslatableRecord::query()->where('name->fr', 'Données ouvertes')->get();

    expect($found->modelKeys())->toBe([$openData->id]);
});
