
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mahsulot qo‘shish — Kulcha</title>
    <link rel="icon" type="image/png" href="{{ asset('kulcha-favicon.png') }}?v=4">
    <link rel="shortcut icon" href="{{ asset('kulcha-favicon.png') }}?v=4">
    <link rel="apple-touch-icon" href="{{ asset('assets/images/kulcha-logo.png') }}?v=4">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 35px 16px;
            font-family: Arial, sans-serif;
            background: #fff6e5;
            color: #482512;
        }

        .container {
            max-width: 650px;
            margin: auto;
            padding: 30px;
            background: white;
            border: 1px solid #ead9c5;
        }

        h1 { margin-top: 0; }

        label {
            display: block;
            margin: 18px 0 7px;
            font-weight: bold;
        }

        input, textarea, select {
            width: 100%;
            padding: 13px;
            border: 1px solid #d9c4ad;
            font: inherit;
            background: white;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        button {
            margin-top: 22px;
            padding: 14px 22px;
            border: 0;
            background: #f5a31a;
            color: #482512;
            font-weight: bold;
            cursor: pointer;
        }

        .success {
            padding: 12px;
            background: #e1f5e5;
            color: #17652a;
        }

        .errors {
            padding: 12px;
            background: #ffe8e8;
            color: #b42318;
        }

        a { color: #8e1b12; }
    </style>
</head>

<body>
<div class="container">

    <h1>Yangi mahsulot</h1>

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    @if($errors->any())
        <div class="errors">
            <strong>Xatoliklar:</strong>
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.products.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <label>Mahsulot nomi</label>
        <input type="text" name="name"
               value="{{ old('name') }}" required>

        <label>Kategoriya</label>
        <select name="category_id" required>
            <option value="">Kategoriyani tanlang</option>

            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    @selected(old('category_id') == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <p>
            <a href="{{ route('admin.categories.index') }}">
                + Yangi kategoriya yaratish
            </a>
        </p>

        <label>Mahsulot rasmi</label>
        <input type="file" name="image"
               accept=".jpg,.jpeg,.png,.webp" required>

        <label>Narxi (so‘m)</label>
        <input type="number" name="price"
               min="0" step="0.01"
               value="{{ old('price') }}" required>

        <label>Tavsifi</label>
        <textarea name="description">{{ old('description') }}</textarea>

        <button type="submit">Mahsulotni saqlash</button>
    </form>

    <p>
        <a href="{{ route('admin.categories.index') }}">
            Kategoriyalarni boshqarish
        </a>
    </p>

    <p>
        <a href="{{ url('/mahsulotlar') }}">Katalogni ko‘rish</a>
    </p>

</div>
</body>
</html>
