<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Product Published</title>
</head>
<body style="font-family: Arial, sans-serif; background:#f9fafb; padding:20px;">
    <div style="max-width:600px; margin:auto; background:#ffffff; padding:20px; border-radius:8px;">
        <h2>Hello {{ $product->user->name }}, 👋</h2>

        <p>Your product has been successfully published.</p>

        <hr>

        <p><strong>Product:</strong> {{ $product->brand }} {{ $product->model }}</p>
        <p><strong>Original price:</strong> ${{ $product->original_price }}</p>
        <p><strong>Discount price:</strong> ${{ $product->discount_price }}</p>
        <p><strong>Discount ends:</strong>
            {{ \Carbon\Carbon::parse($product->discount_end)->format('d M Y') }}
        </p>

        <hr>

        <p>You can edit or remove this product anytime from your dashboard.</p>

        <p style="margin-top:20px;">
            Thanks,<br>
            <strong>{{ config('app.name') }}</strong>
        </p>
    </div>
</body>
</html>
