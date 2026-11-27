<?php

namespace App\Services\Authors;

use App\Contracts\Authors\AuthorProductServiceInterface;
use App\Contracts\Media\ImageStorageInterface;
use App\Enums\ProductStatus;
use App\Exceptions\Business\ProductAlreadySoldException;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Services\BaseService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class AuthorProductService extends BaseService implements AuthorProductServiceInterface
{
    private const THUMBNAIL_DIR = 'products';

    public function __construct(private readonly ImageStorageInterface $images) {}

    public function paginateFor(User $author, ?string $status = null): LengthAwarePaginator
    {
        return $author->products()->with('category:id,name')
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest()->paginate(10)->withQueryString();
    }

    public function create(User $author, array $data, UploadedFile $thumbnail): Product
    {
        return $author->products()->create($this->attributes($data) + [
            'slug' => Str::slug($data['title']).'-'.Str::lower(Str::random(6)),
            'thumbnail' => $this->images->store($thumbnail, self::THUMBNAIL_DIR),
            'status' => ProductStatus::Pending->value,
        ]);
    }

    public function update(Product $product, array $data, ?UploadedFile $thumbnail = null): Product
    {
        $attributes = $this->attributes($data) + ['status' => ProductStatus::Pending->value]; // edits are re-reviewed

        if ($thumbnail) {
            $this->images->delete($product->thumbnail);
            $attributes['thumbnail'] = $this->images->store($thumbnail, self::THUMBNAIL_DIR);
        }

        $product->update($attributes);

        return $product;
    }

    public function delete(Product $product): void
    {
        if ($product->sales_count > 0 || $product->hasBeenSold()) {
            throw new ProductAlreadySoldException(__('Products that were already sold cannot be deleted.'));
        }

        $this->images->delete($product->thumbnail);
        $product->delete();
    }

    public function categoryTree(): Collection
    {
        return Category::active()->roots()->with(['children' => fn ($q) => $q->active()])->orderBy('sort_order')->get();
    }

    /** Form fields → model attributes (textareas become arrays). */
    private function attributes(array $data): array
    {
        return [
            'title' => $data['title'],
            'category_id' => $data['category_id'],
            'short_description' => $data['short_description'] ?? null,
            'description' => $data['description'],
            'price' => $data['price'],
            'sale_price' => $data['sale_price'] ?? null,
            'preview_url' => $data['preview_url'] ?? null,
            'file_type' => $data['file_type'] ?? null,
            'file_size' => $data['file_size'] ?? null,
            'features' => $this->lines($data['features_text'] ?? null),
            'tags' => array_map('strtolower', $this->lines(str_replace(',', "\n", (string) ($data['tags_text'] ?? '')))),
        ];
    }

    private function lines(?string $text): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r?\n/', (string) $text))));
    }
}
