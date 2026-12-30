<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your CalMathics order</title>
</head>
<body style="margin:0;padding:0;background:#F4F6FB;font-family:Arial,Helvetica,sans-serif;color:#0B1533;">
    <div style="max-width:600px;margin:0 auto;padding:28px 16px;">
        <div style="background:#060D20;border-radius:16px 16px 0 0;padding:24px 26px;color:#fff;">
            <div style="font-size:21px;font-weight:700;">Cal<span style="color:#F2CA62;">Mathics</span></div>
            <div style="margin-top:4px;color:#A9B6D2;font-size:11px;letter-spacing:0.1em;text-transform:uppercase;">Toolkit order</div>
        </div>

        <div style="background:#fff;border:1px solid #E3E8F1;border-top:0;border-radius:0 0 16px 16px;padding:26px;">
            <h1 style="margin:0 0 10px;font-size:22px;">Thank you, {{ $order->customer_name }}.</h1>
            <p style="margin:0;color:#5D6B8A;font-size:14px;line-height:1.7;">
                We received your CalMathics Toolkit order. Use the secure link below to view the order and continue to payment.
            </p>

            <div style="margin:20px 0;padding:16px;border:1px solid #DCE6FB;border-radius:12px;background:#F8FAFF;">
                <div style="font-size:11px;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;color:#5D6B8A;">Order number</div>
                <div style="margin-top:4px;font-size:18px;font-weight:700;color:#34549E;">{{ $order->order_number }}</div>

                <table style="width:100%;border-collapse:collapse;margin-top:14px;font-size:13px;">
                    <tr>
                        <td style="padding:6px 0;color:#5D6B8A;">Product</td>
                        <td style="padding:6px 0;text-align:right;font-weight:700;">{{ $order->product }}</td>
                    </tr>
                    <tr>
                        <td style="padding:6px 0;color:#5D6B8A;">Quantity</td>
                        <td style="padding:6px 0;text-align:right;font-weight:700;">{{ $order->quantity }}</td>
                    </tr>
                    <tr>
                        <td style="padding:6px 0;color:#5D6B8A;">Total</td>
                        <td style="padding:6px 0;text-align:right;font-weight:700;color:#34549E;">GHS {{ number_format($order->amount, 2) }}</td>
                    </tr>
                </table>
            </div>

            <a href="{{ $orderUrl }}" style="display:block;padding:14px 18px;border-radius:10px;background:#4567B7;color:#fff;text-align:center;font-size:14px;font-weight:700;text-decoration:none;">
                View order and pay
            </a>

            <p style="margin:16px 0 0;color:#7B88A3;font-size:11.5px;line-height:1.6;">
                This secure link expires in 7 days. If it has expired, start a new order from the CalMathics checkout page.
            </p>
        </div>

        <p style="margin:14px 0 0;color:#8C9AB8;font-size:11px;text-align:center;">
            CalMathics EdTech Solutions · Tamale, Ghana
        </p>
    </div>
</body>
</html>
