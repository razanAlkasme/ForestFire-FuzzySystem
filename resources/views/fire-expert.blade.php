<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>نظام خبير - تقدير مخاطر الحرائق</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h2 class="text-center mb-4">نظام خبير لتقدير مخاطر الحرائق (Logic Fuzzy)</h2>
        
        <div class="card shadow-sm p-4 mb-4">
            <form action="{{ url('/') }}" method="GET">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label>درجة الحرارة (0-50):</label>
                        <input type="number" name="temp" class="form-control" value="{{ $temp ?? 0 }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>سرعة الرياح (0-100):</label>
                        <input type="number" name="wind" class="form-control" value="{{ $wind ?? 0 }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>جفاف الأعشاب (0-100):</label>
                        <input type="number" name="dry" class="form-control" value="{{ $dry ?? 0 }}">
                    </div>
                </div>
                <button type="submit" class="btn btn-danger w-100">تحليل المخاطر</button>
            </form>
        </div>

        @if(isset($result))
            <div class="alert alert-info text-center">
                <h3>النتيجة: {{ $result['level'] }}</h3>
                <p>درجة اليقين (Confidence): {{ number_format($result['value'] * 100, 2) }}%</p>
            </div>
        @endif
    </div>
</body>
</html>