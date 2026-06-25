<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>إضافة / تعديل منتج</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        body{font-family:Segoe UI, Tahoma, Geneva, Verdana, sans-serif;padding:20px;background:#f6f7fb}
        .box{max-width:760px;margin:20px auto;background:#fff;padding:20px;border-radius:12px}
        input,textarea{width:100%;padding:10px;margin:8px 0;border:1px solid #e6e9ee;border-radius:8px}
        button{background:#27ae60;color:#fff;padding:10px 16px;border-radius:8px;border:none}
        label{display:block;margin-top:8px}
    </style>
</head>
<body>
<div class="box">
    <h2>{{ $cake->id ? 'تعديل' : 'إضافة' }} منتج</h2>

    @if(session('success'))<div style="color:green;margin-bottom:8px">{{ session('success') }}</div>@endif
    @if($errors->any())<div style="color:#c0392b">{{ $errors->first() }}</div>@endif

    <div style="margin-bottom:12px">
        <a class="btn" href="{{ route('admin.cakes') }}">عودة للمنتجات</a>
    </div>

    <form method="post" action="{{ $cake->id ? route('admin.cakes.update', $cake->id) : route('admin.cakes.store') }}">
        @csrf
        @if($cake->id) @method('put') @endif
        <label>الاسم</label>
        <input name="name" value="{{ old('name', $cake->name) }}" required>
        <label>السعر</label>
        <input name="price" value="{{ old('price', $cake->price) }}" required>
        <label>تفاصيل</label>
        <textarea name="description">{{ old('description', $cake->description) }}</textarea>
        <label>رابط الصورة (مسار في public)</label>
        <input name="photo" value="{{ old('photo', $cake->photo) }}" required>
        <div style="margin-top:12px">
            <button type="submit">حفظ</button>
        </div>
    </form>
</div>
</body>
</html>
