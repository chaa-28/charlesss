<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 p-6 max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-extrabold">Edit Product</h1>
        <a href="{{ route('products.index') }}" class="text-sm font-bold text-slate-600 hover:underline">
            ← Back to Products
        </a>
    </div>

    @if ($errors->any())
        <div class="p-3 rounded-lg bg-rose-100 text-rose-900 text-sm">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data"
          class="bg-white p-5 rounded-xl border grid sm:grid-cols-2 gap-3">
        @csrf
        @method('PUT')

        <input type="text" name="name" value="{{ old('name', $product->name) }}" placeholder="Product Name" required
               class="border rounded-lg px-3 py-2 text-sm sm:col-span-2">

        @if(isset($categories) && $categories->count())
            <select name="category_id" class="border rounded-lg px-3 py-2 text-sm sm:col-span-2">
                <option value="">-- Select Category --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ (string) old('category_id', $product->category_id) === (string) $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        @endif

        <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" placeholder="Price" required
               class="border rounded-lg px-3 py-2 text-sm">

        <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" placeholder="Stock" required
               class="border rounded-lg px-3 py-2 text-sm">

        <div class="sm:col-span-2 space-y-2">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                     class="w-20 h-20 object-cover rounded-lg border">
            @endif
            <input type="file" name="image" accept="image/*"
                   class="w-full border rounded-lg px-3 py-2 text-sm">
        </div>

        <textarea name="description" placeholder="Product Description" required
                  class="border rounded-lg px-3 py-2 text-sm sm:col-span-2">{{ old('description', $product->description) }}</textarea>

        <button class="bg-indigo-600 hover:bg-indigo-500 text-white py-2 rounded-lg font-bold text-sm sm:col-span-2">
            Save Changes
        </button>
    </form>
</body>
</html>