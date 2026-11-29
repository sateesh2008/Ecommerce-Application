<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Throwable;

class ProductController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        try {
            $products = Product::query()
                ->select([
                    'id',
                    'name',
                    'description',
                    'price',
                    'stock_quantity',
                    'image',
                    'status',
                ])
                ->where('status', 'active')
                ->orderBy('id')
                ->paginate(15);

            $data = $products->getCollection()
                ->map(fn (Product $product): array => (new ProductResource($product))->resolve($request))
                ->values()
                ->all();

            return response()->json([
                'success' => true,
                'message' => 'Active products fetched successfully.',
                'data' => $data,
                'meta' => [
                    'current_page' => $products->currentPage(),
                    'per_page' => $products->perPage(),
                    'total' => $products->total(),
                    'last_page' => $products->lastPage(),
                ],
            ]);
        } catch (Throwable $exception) {
            report($exception);

            return $this->serverError();
        }
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $validator = Validator::make(['id' => $id], [
            'id' => ['required', 'integer', 'min:1'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'The product ID is invalid.',
                'errors' => $validator->errors(),
            ], 400);
        }

        try {
            $product = Product::query()
                ->select([
                    'id',
                    'name',
                    'description',
                    'price',
                    'stock_quantity',
                    'image',
                    'status',
                ])
                ->where('status', 'active')
                ->find($validator->validated()['id']);

            if ($product === null) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product not found.',
                    'errors' => (object) [],
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Product details fetched successfully.',
                'data' => (new ProductResource($product))->resolve($request),
            ]);
        } catch (Throwable $exception) {
            report($exception);

            return $this->serverError();
        }
    }

    private function serverError(): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'An unexpected error occurred.',
            'errors' => (object) [],
        ], 500);
    }
}
