<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class ProductController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $validator = Validator::make($request->query(), [
            'search' => ['nullable', 'string', 'max:191'],
            'status' => ['nullable', 'in:active,inactive'],
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('admin.products.index')
                ->withErrors($validator);
        }

        $filters = $validator->validated();
        $search = $filters['search'] ?? '';
        $status = $filters['status'] ?? '';

        $query = Product::query()->select([
            'id',
            'image',
            'name',
            'description',
            'price',
            'stock_quantity',
            'status',
        ]);

        if ($search !== '') {
            $query->where('name', 'like', '%'.$search.'%');
        }

        if ($status !== '') {
            $query->where('status', $status);
        }

        $products = $query->latest('id')->paginate(12)->withQueryString();

        return view('admin.products.index', compact('products', 'search', 'status'));
    }

    public function create(): View
    {
        return view('admin.products.create', ['product' => new Product]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());
        $image = $data['image'] ?? null;
        unset($data['image']);

        $storedImage = $image instanceof UploadedFile ? $this->storeImage($image) : null;

        if ($storedImage !== null) {
            $data['image'] = $storedImage;
        }

        try {
            Product::query()->create($data);
        } catch (Throwable $exception) {
            if ($storedImage !== null) {
                $this->deleteStoredImage($storedImage);
            }

            throw $exception;
        }

        return redirect()
            ->route('admin.products.index')
            ->with('status', 'Product created successfully.');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate($this->rules());
        $image = $data['image'] ?? null;
        unset($data['image']);
        $previousImage = $product->image;

        $storedImage = $image instanceof UploadedFile ? $this->storeImage($image) : null;

        if ($storedImage !== null) {
            $data['image'] = $storedImage;
        }

        try {
            $product->update($data);
        } catch (Throwable $exception) {
            if ($storedImage !== null) {
                $this->deleteStoredImage($storedImage);
            }

            throw $exception;
        }

        if ($storedImage !== null) {
            $this->deleteStoredImage($previousImage);
        }

        return redirect()
            ->route('admin.products.index')
            ->with('status', 'Product updated successfully.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $image = $product->image;
        $product->delete();
        $this->deleteStoredImage($image);

        return redirect()
            ->route('admin.products.index')
            ->with('status', 'Product deleted successfully.');
    }

    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:191'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0', 'decimal:0,2', 'max:99999999.99'],
            'stock_quantity' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'status' => ['required', 'in:active,inactive'],
        ];
    }

    private function storeImage(UploadedFile $image): string
    {
        $path = $image->store('products', 'public');

        if (! is_string($path) || $path === '') {
            throw new RuntimeException('The product image could not be stored.');
        }

        return $path;
    }

    private function deleteStoredImage(?string $path): void
    {
        if (
            $path === null
            || ! str_starts_with($path, 'products/')
            || str_contains($path, '..')
        ) {
            return;
        }

        $filename = substr($path, strlen('products/'));

        if ($filename === '' || basename($filename) !== $filename) {
            return;
        }

        $disk = Storage::disk('public');

        if ($disk->exists($path) && ! $disk->delete($path)) {
            throw new RuntimeException('The product image could not be deleted.');
        }
    }
}
