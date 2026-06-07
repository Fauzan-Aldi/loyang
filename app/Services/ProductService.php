<?php

namespace App\Services;

use App\Enums\Core\SortOrderEnum;
use App\Enums\Product\ProductFieldsEnum;
use App\Enums\Product\ProductFiltersEnum;
use App\Exceptions\DBCommitException;
use App\Exceptions\ProductNotFoundException;
use App\Helpers\ArrayHelper;
use App\Helpers\BaseHelper;
use App\Models\Product;
use App\Repositories\ProductRepository;
use Exception;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class ProductService
{
    public function __construct(
        private readonly ProductRepository  $repository,
        private readonly FileManagerService $fileManagerService
    )
    {
    }

    /**
     * @param array $queryParameters
     * @return LengthAwarePaginator
     */
    public function getAll(array $queryParameters): LengthAwarePaginator
    {
        $page = $queryParameters["page"] ?? 1;
        $perPage = BaseHelper::perPage($queryParameters["per_page"] ?? null);

        return $this->repository->getAll(
            page: $page,
            perPage: $perPage,
            filters: ArrayHelper::getFiltersValues($queryParameters, ProductFiltersEnum::values()),
            fields: $queryParameters["fields"] ?? [],
            expand: $queryParameters["expand"] ?? [],
            sortBy: $queryParameters["sort_by"] ?? ProductFieldsEnum::CREATED_AT->value,
            sortOrder: $queryParameters["sort_order"] ?? SortOrderEnum::DESC->value,
        );
    }

    /**
     * @param int $id
     * @param array $expands
     * @return Product|null
     * @throws ProductNotFoundException
     */
    public function findByIdOrFail(int $id, array $expands = []): ?Product
    {
        $product = $this->repository->find([
            ProductFiltersEnum::ID->value => $id
        ], $expands);

        if (!$product) {
            throw new ProductNotFoundException('Product not found by the given id.');
        }

        return $product;
    }

    /**
     * @param array $payload
     * @return mixed
     * @throws DBCommitException
     */
    public function create(array $payload): mixed
    {
        $photo = $this->fileManagerService->uploadFile(
            file: $payload['photo'],
            uploadPath: Product::PHOTO_PATH
        );

        $processPayload = [
            ProductFieldsEnum::CATEGORY_ID->value    => $payload[ProductFieldsEnum::CATEGORY_ID->value],
            ProductFieldsEnum::SUPPLIER_ID->value    => $payload[ProductFieldsEnum::SUPPLIER_ID->value],
            ProductFieldsEnum::NAME->value           => $payload[ProductFieldsEnum::NAME->value],
            ProductFieldsEnum::DESCRIPTION->value    => $payload[ProductFieldsEnum::DESCRIPTION->value],
            ProductFieldsEnum::PRODUCT_NUMBER->value => 'P-' . Str::random(5),
            ProductFieldsEnum::PRODUCT_CODE->value   => $payload[ProductFieldsEnum::PRODUCT_CODE->value],
            ProductFieldsEnum::ROOT->value           => $payload[ProductFieldsEnum::ROOT->value],
            ProductFieldsEnum::BUYING_PRICE->value   => $payload[ProductFieldsEnum::BUYING_PRICE->value],
            ProductFieldsEnum::SELLING_PRICE->value  => $payload[ProductFieldsEnum::SELLING_PRICE->value],
            ProductFieldsEnum::SELLING_PRICE_HALF->value => $payload[ProductFieldsEnum::SELLING_PRICE_HALF->value] ?? null,
            ProductFieldsEnum::BUYING_DATE->value    => $payload[ProductFieldsEnum::BUYING_DATE->value],
            ProductFieldsEnum::UNIT_TYPE_ID->value   => $payload[ProductFieldsEnum::UNIT_TYPE_ID->value],
            ProductFieldsEnum::QUANTITY->value       => $payload[ProductFieldsEnum::QUANTITY->value],
            ProductFieldsEnum::PHOTO->value          => $photo,
            ProductFieldsEnum::STATUS->value         => $payload[ProductFieldsEnum::STATUS->value],
        ];

        $product = $this->repository->create($processPayload);

        // Initialize branch stock
        $branchId = auth()->user()?->branch_id ?? \App\Models\Branch::first()?->id;
        if ($branchId && isset($payload[ProductFieldsEnum::QUANTITY->value])) {
            $qty = (double)$payload[ProductFieldsEnum::QUANTITY->value];
            \Illuminate\Support\Facades\DB::table('branch_product')->insert([
                'branch_id' => $branchId,
                'product_id' => $product->id,
                'quantity' => $qty,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            \Illuminate\Support\Facades\DB::table('stock_movements')->insert([
                'branch_id' => $branchId,
                'product_id' => $product->id,
                'quantity' => $qty,
                'type' => 'adjustment',
                'notes' => 'Initial stock on creation',
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }

        return $product;
    }

    /**
     * @param int $id
     * @param array $payload
     * @return Product
     * @throws ProductNotFoundException
     * @throws Exception
     */
    public function update(int $id, array $payload): Product
    {
        $product = $this->findByIdOrFail($id);

        $photo = $product->getRawOriginal(ProductFieldsEnum::PHOTO->value);
        if (isset($payload['photo'])) {
            $photo = $this->fileManagerService->uploadFile(
                file: $payload['photo'],
                uploadPath: Product::PHOTO_PATH,
                deleteFileName: $photo
            );
        }

        $processPayload = [
            ProductFieldsEnum::CATEGORY_ID->value   => $payload[ProductFieldsEnum::CATEGORY_ID->value] ?? $product->category_id,
            ProductFieldsEnum::SUPPLIER_ID->value   => $payload[ProductFieldsEnum::SUPPLIER_ID->value] ?? $product->supplier_id,
            ProductFieldsEnum::NAME->value          => $payload[ProductFieldsEnum::NAME->value] ?? $product->name,
            ProductFieldsEnum::DESCRIPTION->value   => $payload[ProductFieldsEnum::DESCRIPTION->value] ?? $product->description,
            ProductFieldsEnum::PRODUCT_CODE->value  => $payload[ProductFieldsEnum::PRODUCT_CODE->value] ?? $product->product_code,
            ProductFieldsEnum::ROOT->value          => $payload[ProductFieldsEnum::ROOT->value] ?? $product->root,
            ProductFieldsEnum::BUYING_PRICE->value  => $payload[ProductFieldsEnum::BUYING_PRICE->value] ?? $product->buying_price,
            ProductFieldsEnum::SELLING_PRICE->value => $payload[ProductFieldsEnum::SELLING_PRICE->value] ?? $product->selling_price,
            ProductFieldsEnum::SELLING_PRICE_HALF->value => $payload[ProductFieldsEnum::SELLING_PRICE_HALF->value] ?? $product->selling_price_half,
            ProductFieldsEnum::BUYING_DATE->value   => $payload[ProductFieldsEnum::BUYING_DATE->value] ?? $product->buying_date,
            ProductFieldsEnum::UNIT_TYPE_ID->value  => $payload[ProductFieldsEnum::UNIT_TYPE_ID->value] ?? $product->unit_type_id,
            ProductFieldsEnum::QUANTITY->value      => $payload[ProductFieldsEnum::QUANTITY->value] ?? $product->quantity,
            ProductFieldsEnum::PHOTO->value         => $photo,
            ProductFieldsEnum::STATUS->value        => $payload[ProductFieldsEnum::STATUS->value] ?? $product->status,
        ];

        // Update branch-specific quantity if branch user
        $branchId = auth()->user()?->branch_id;
        if ($branchId && isset($payload[ProductFieldsEnum::QUANTITY->value])) {
            $newQty = (double)$payload[ProductFieldsEnum::QUANTITY->value];
            $pivot = \Illuminate\Support\Facades\DB::table('branch_product')
                ->where('branch_id', $branchId)
                ->where('product_id', $product->id)
                ->first();
            $oldQty = $pivot ? (double)$pivot->quantity : 0.0;
            $diff = $newQty - $oldQty;

            if ($diff != 0) {
                \Illuminate\Support\Facades\DB::table('branch_product')->updateOrInsert(
                    ['branch_id' => $branchId, 'product_id' => $product->id],
                    ['quantity' => $newQty, 'updated_at' => now()]
                );

                \Illuminate\Support\Facades\DB::table('stock_movements')->insert([
                    'branch_id' => $branchId,
                    'product_id' => $product->id,
                    'quantity' => $diff,
                    'type' => 'adjustment',
                    'notes' => 'Stock updated via edit product',
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }
        }

        // Update branch-specific quantities if pusat user
        if (isset($payload['branch_stocks'])) {
            foreach ($payload['branch_stocks'] as $bs) {
                $bId = $bs['branch_id'];
                $newQty = (double)$bs['quantity'];

                $pivot = \Illuminate\Support\Facades\DB::table('branch_product')
                    ->where('branch_id', $bId)
                    ->where('product_id', $product->id)
                    ->first();
                $oldQty = $pivot ? (double)$pivot->quantity : 0.0;
                $diff = $newQty - $oldQty;

                if ($diff != 0) {
                    \Illuminate\Support\Facades\DB::table('branch_product')->updateOrInsert(
                        ['branch_id' => $bId, 'product_id' => $product->id],
                        ['quantity' => $newQty, 'updated_at' => now()]
                    );

                    \Illuminate\Support\Facades\DB::table('stock_movements')->insert([
                        'branch_id' => $bId,
                        'product_id' => $product->id,
                        'quantity' => $diff,
                        'type' => 'adjustment',
                        'notes' => 'Stock updated per branch via pusat admin',
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                }
            }
        }

        // Sync global quantity to match sum of branches
        $totalQty = \Illuminate\Support\Facades\DB::table('branch_product')
            ->where('product_id', $product->id)
            ->sum('quantity');
        $processPayload[ProductFieldsEnum::QUANTITY->value] = (double)$totalQty;

        return $this->repository->update($product, $processPayload);
    }

    /**
     * @param int $id
     * @return bool|null
     * @throws ProductNotFoundException
     */
    public function delete(int $id): ?bool
    {
        $product = $this->findByIdOrFail($id);
        $photo = $product->getRawOriginal(ProductFieldsEnum::PHOTO->value);
        if ($photo) {
            $this->fileManagerService->delete(
                fileName: $photo,
                path: Product::PHOTO_PATH,
            );
        }

        // Todo: prevent delete for available orders

        return $this->repository->delete($product);
    }
}
