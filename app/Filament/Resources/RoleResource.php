<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RoleResource\Pages;
use App\Modules\System\Services\PermissionRegistry;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleResource extends Resource
{
    protected static ?string $model = Role::class;

    protected static ?string $navigationIcon = 'heroicon-o-shield-check';

    protected static ?string $navigationGroup = 'Administration';

    protected static ?string $navigationLabel = 'Roles & Permissions';

    protected static ?int $navigationSort = 11;

    public static function form(Form $form): Form
    {
        $moduleSections = [];
        $allPermissionsByName = Permission::query()->pluck('id', 'name')->all();

        foreach (PermissionRegistry::modules() as $module => $actions) {
            $options = [];
            foreach ($actions as $action) {
                $permName = "{$module}.{$action}";
                if (isset($allPermissionsByName[$permName])) {
                    $options[$permName] = Str::headline($action);
                }
            }

            if ($options === []) {
                continue;
            }

            $moduleSections[] = Forms\Components\Section::make(Str::headline($module))
                ->compact()
                ->schema([
                    Forms\Components\CheckboxList::make("matrix.{$module}")
                        ->hiddenLabel()
                        ->options($options)
                        ->columns(count($options) > 4 ? 4 : count($options))
                        ->bulkToggleable(),
                ]);
        }

        return $form->schema([
            Forms\Components\Section::make('Role Identity')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('name')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->maxLength(100),
                    Forms\Components\TextInput::make('guard_name')
                        ->default('web')
                        ->required()
                        ->maxLength(50),
                ]),
            Forms\Components\Section::make('Permission Matrix')
                ->description('Select granular module permissions (View, Create, Edit, Delete, Approve, Export).')
                ->schema($moduleSections),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->formatStateUsing(fn (string $state): string => Str::headline($state))
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('guard_name')->badge(),
                Tables\Columns\TextColumn::make('permissions_count')
                    ->counts('permissions')
                    ->label('Permissions')
                    ->badge()
                    ->color('success'),
                Tables\Columns\TextColumn::make('users_count')
                    ->counts('users')
                    ->label('Users')
                    ->badge()
                    ->color('info'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRoles::route('/'),
            'create' => Pages\CreateRole::route('/create'),
            'edit' => Pages\EditRole::route('/{record}/edit'),
        ];
    }
}
