<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>إدارة المنتجات</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        body{font-family:Segoe UI, Tahoma, Geneva, Verdana, sans-serif;padding:20px;background:#f6f7fb}
        .box{max-width:1100px;margin:20px auto}
        table{width:100%;border-collapse:collapse;background:#fff;border-radius:10px;overflow:hidden}
        th,td{padding:12px;text-align:right;border-bottom:1px solid #f1f3f6}
        th{background:#fafafa}
        a.btn{display:inline-block;padding:8px 12px;border-radius:8px;text-decoration:none;background:#e67e22;color:#fff}
        .actions a{margin-left:6px}
        .top{display:flex;justify-content:space-between;align-items:center;margin-bottom:12px}
    </style>
</head>
<body>
<div class="box">
    <div class="top">
        <h2>المنتجات</h2>
        <a class="btn" href="{{ route('admin.cakes.create') }}">إضافة جديد</a>
    </div>

    @if(session('success'))
        <div style="margin-bottom:12px;color:green">{{ session('success') }}</div>
    @endif

    <div style="margin-bottom:12px">
        <a class="btn" href="{{ route('admin.dashboard') }}">عودة للوحة التحكم</a>
        <a class="btn" href="{{ route('home') }}">الرئيسيه </a>

    </div>

    <table>
        <thead>
        <tr><th>Id</th><th>الاسم</th><th>السعر</th><th>الصورة</th><th>إجراءات</th></tr>
        </thead>
        <tbody>
        @foreach($cakes as $c)
            <tr>
                <td>{{ $c->id }}</td>
                <td>{{ $c->name }}</td>
                <td>{{ $c->price }}</td>
                <td><img src="{{ asset($c->photo) }}" style="height:48px;border-radius:6px" alt=""></td>
                <td class="actions">
                    <a class="btn" href="{{ route('admin.cakes.edit', $c->id) }}">تعديل</a>
                    <form action="{{ route('admin.cakes.destroy', $c->id) }}" method="post" style="display:inline">@csrf @method('delete')<button style="background:#c0392b;border:none;color:#fff;padding:8px 12px;border-radius:8px;cursor:pointer">حذف</button></form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
</body>
</html>
