<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategoriyalar — Kulcha</title>
    <link rel="icon" type="image/png" href="{{ asset('kulcha-favicon.png') }}?v=4">
    <link rel="shortcut icon" href="{{ asset('kulcha-favicon.png') }}?v=4">
    <link rel="apple-touch-icon" href="{{ asset('assets/images/kulcha-logo.png') }}?v=4">
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 30px 16px;
            font-family: Arial, sans-serif;
            background: #fff6e5;
            color: #482512;
        }
        .container { max-width: 1000px; margin: auto; }
        .panel {
            background: white;
            padding: 25px;
            margin-bottom: 22px;
            border: 1px solid #ead9c5;
        }
        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #d9c4ad;
            margin: 8px 0;
        }
        button {
            padding: 10px 16px;
            border: 0;
            background: #f5a31a;
            color: #482512;
            font-weight: bold;
            cursor: pointer;
        }
        .danger { background: #a52a20; color: white; }
        .category {
            display: grid;
            grid-template-columns: 90px 1fr 1fr auto;
            gap: 15px;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #ead9c5;
        }
        .category img {
            width: 80px;
            height: 70px;
            object-fit: cover;
        }
        .category form { margin: 0; }
        .success { background: #e1f5e5; padding: 12px; }
        .errors { color: #b42318; }
        @media(max-width:650px) {
            .category { grid-template-columns: 65px 1fr; }
            .category img { width: 60px; height: 60px; }
            .category form { grid-column: 1 / -1; }
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Kategoriyalar</h1>

    <p>
        <a href="{{ route('admin.products.create') }}">Mahsulot qo‘shish</a>
        |
        <a href="{{ route('mahsulotlar') }}">Katalogni ko‘rish</a>
    </p>

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    @if($errors->any())
        <div class="errors">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="panel">
        <h2>Yangi kategoriya</h2>

        <form action="{{ route('admin.categories.store') }}"
              method="POST" enctype="multipart/form-data">
            @csrf

            <label>Kategoriya nomi</label>
            <input type="text" name="name" placeholder="Masalan: Kofe" required>

            <label>Kategoriya rasmi</label>
            <input type="file" name="image" accept="image/*" required>

            <button type="submit">Kategoriya qo‘shish</button>
        </form>
    </div>

    <div class="panel">
        <h2>Mavjud kategoriyalar</h2>

        @forelse($categories as $category)
            <div class="category">

                @if($category->image)
                    <img src="{{ asset('storage/'.$category->image) }}"
                         alt="{{ $category->name }}">
                @else
                    <div>Rasm yo‘q</div>
                @endif

                <div>
                    <strong>{{ $category->name }}</strong>
                    <p>{{ $category->products_count }} ta mahsulot</p>
                </div>

                <form action="{{ route('admin.categories.update', $category) }}"
                      method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <input type="text" name="name"
                           value="{{ $category->name }}" required>

                    <input type="file" name="image" accept="image/*">

                    <button type="submit">Saqlash</button>
                </form>

                <form action="{{ route('admin.categories.destroy', $category) }}"
                      method="POST"
                      onsubmit="return confirm('Kategoriyani o‘chirmoqchimisiz?')">
                    @csrf
                    @method('DELETE')
                    <button class="danger" type="submit">O‘chirish</button>
                </form>

            </div>
        @empty
            <p>Hozircha kategoriyalar yo‘q.</p>
        @endforelse
    </div>
</div>

</body>
</html>