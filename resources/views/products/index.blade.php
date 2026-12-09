<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My E-Commerce CRUD</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 p-6 max-w-6xl mx-auto space-y-8">
    <h1 class="text-2xl font-extrabold">My E-Commerce Product Manager</h1>

    @if(session('success'))
        <div class="p-3 rounded-lg bg-emerald-100 text-emerald-900 text-sm font-bold">
            {{ session('success') }}
        </div>
    @endif

    {{-- CREATE: Upload Product + Image Form --}}
    <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data"
          class="bg-white p-5 rounded-xl border grid sm:grid-cols-2 gap-3">
        @csrf
        <input type="text" name="name" placeholder="Product Name" required class="border rounded-lg px-3 py-2 text-sm">
        <select name="category_id" required class="border rounded-lg px-3 py-2 text-sm">
            @foreach($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>
        <input type="number" step="0.01" name="price" placeholder="Price" required class="border rounded-lg px-3 py-2 text-sm">
        <input type="number" name="stock" placeholder="Stock" required class="border rounded-lg px-3 py-2 text-sm">
        <input type="file" name="image" accept="image/*" required class="border rounded-lg px-3 py-2 text-sm sm:col-span-2">
        <textarea name="description" placeholder="Product Description" required class="border rounded-lg px-3 py-2 text-sm sm:col-span-2"></textarea>
        <button class="bg-rose-600 hover:bg-rose-500 text-white py-2 rounded-lg font-bold text-sm sm:col-span-2">
            + Upload Product
        </button>
    </form>

    {{-- READ: Search & Category Filter --}}
    <form method="GET" action="{{ route('products.index') }}"
          class="bg-white p-4 rounded-xl border flex flex-wrap items-center gap-3">
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Search product name or description..."
               class="border rounded-lg px-3 py-2 text-sm flex-1 min-w-[200px]">

        <select name="category_id" class="border rounded-lg px-3 py-2 text-sm bg-white">
            <option value="">All Categories</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ (string) request('category_id') === (string) $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="bg-slate-800 hover:bg-slate-700 text-white px-4 py-2 rounded-lg font-bold text-sm">
            Filter
        </button>

        @if(request('search') || request('category_id'))
            <a href="{{ route('products.index') }}" class="text-sm text-slate-600 hover:underline px-2 py-2">
                Reset
            </a>
        @endif
    </form>

    {{-- READ / UPDATE / DELETE: Products Table --}}
    <div class="bg-white rounded-xl border overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-slate-100 font-bold uppercase text-slate-600">
                <tr>
                    <th class="p-3">Image</th>
                    <th class="p-3">Product Name</th>
                    <th class="p-3">Category</th>
                    <th class="p-3">Price</th>
                    <th class="p-3">Stock</th>
                    <th class="p-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($products as $product)
                    <tr>
                        <td class="p-3">
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                 class="w-14 h-14 object-cover rounded-lg border">
                        </td>
                        <td class="p-3 font-bold">{{ $product->name }}</td>
                        <td class="p-3">{{ $product->category->name }}</td>
                        <td class="p-3 font-mono">₱{{ number_format($product->price, 2) }}</td>
                        <td class="p-3">{{ $product->stock }}</td>
                        <td class="p-3 text-right space-x-2">
                            <a href="{{ route('products.edit', $product) }}" class="text-indigo-600 font-bold hover:underline">Edit</a>
                            <form method="POST" action="{{ route('products.destroy', $product) }}" class="inline">
                                @csrf @method('DELETE')
                                <button class="text-rose-600 font-bold hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-6 text-center text-slate-400">No products uploaded yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>{{ $products->links() }}</div>
</body>
</html>