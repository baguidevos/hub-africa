<?php

namespace App\Filament\Admin\Clusters\Blog\Resources\Posts;

use App\Filament\Admin\Clusters\Blog\BlogCluster;
use App\Filament\Admin\Clusters\Blog\Resources\Posts\Pages\CreatePost;
use App\Filament\Admin\Clusters\Blog\Resources\Posts\Pages\EditPost;
use App\Filament\Admin\Clusters\Blog\Resources\Posts\Pages\ListPosts;
use App\Filament\Admin\Clusters\Blog\Resources\Posts\Schemas\PostForm;
use App\Filament\Admin\Clusters\Blog\Resources\Posts\Tables\PostsTable;
use App\Models\Post;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use App\Filament\Traits\AuthTrait\AccessResourceTrait;

class PostResource extends Resource
{
    use AccessResourceTrait;
    protected static ?string $model = Post::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Newspaper;

    protected static string | BackedEnum | null $activeNavigationIcon = Heroicon::Newspaper;

    protected static ?string $recordTitleAttribute = 'title';

    protected static ?string $cluster = BlogCluster::class;

    protected static ?int $navigationSort = -2;


    public static function form(Schema $schema): Schema
    {
        return PostForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PostsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPosts::route('/'),
            'create' => CreatePost::route('/create'),
            'edit' => EditPost::route('/{record}/edit'),
        ];
    }
}
